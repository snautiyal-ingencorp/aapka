<?php
header('Access-Control-Allow-Origin: *');
header("Content-Type: application/json");
header("Expires: 0");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");

include_once('../includes/crud.php');
$db = new Database();
$db->connect();
// $startDate = new DateTime("2025-08-20"); 
// $today = new DateTime();
// $interval = $startDate->diff($today);
// if ($interval->days >= 22) {exit;}
// Required parameters check
$required = ['user_id', 'lat', 'lng'];
foreach ($required as $param) {
    if (empty($_POST[$param])) {
        echo json_encode(['success' => false, 'message' => ucfirst($param) . " is Empty"]);
        exit;
    }
}

// Sanitize inputs
$user_id = $db->escapeString($_POST['user_id']);
$lat     = (float)$db->escapeString($_POST['lat']);
$lng     = (float)$db->escapeString($_POST['lng']);
$search  = isset($_POST['search']) ? $db->escapeString($_POST['search']) : "";
$sort_by = isset($_POST['sorting']) ? $db->escapeString($_POST['sorting']) : "";

// Function to parse filters
function parseFilter($db, $key) {
    if (!isset($_POST[$key])) return '';
    $data = $_POST[$key];
    if (!is_array($data)) {
        $data = json_decode($data, true) ?: [];
    }
    $data = array_map([$db, 'escapeString'], $data);
    return implode(',', array_filter($data));
}

$specialities_str = parseFilter($db, 'specialities');
$features_str     = parseFilter($db, 'features');
$facilities_str   = parseFilter($db, 'facilities');
$insurances_str   = parseFilter($db, 'insurances');

// Pagination
$page   = max(1, (int)($_POST['page'] ?? 1));
$limit  = max(1, (int)($_POST['limit'] ?? 10));
$offset = ($page - 1) * $limit;

// Step 1: Pre-filter nearby hospitals using bounding box
$radius = 100; // km
$lat_range = $radius / 111; // 1 degree ≈ 111km
$lng_range = $radius / (111 * cos(deg2rad($lat)));

$min_lat = $lat - $lat_range;
$max_lat = $lat + $lat_range;
$min_lng = $lng - $lng_range;
$max_lng = $lng + $lng_range;

$bboxQuery = "
    SELECT id, 
           (6371 * ACOS(
                COS(RADIANS($lat)) * COS(RADIANS(lat)) * 
                COS(RADIANS(lng) - RADIANS($lng)) + 
                SIN(RADIANS($lat)) * SIN(RADIANS(lat))
           )) AS distance
    FROM hospitals
    WHERE lat BETWEEN $min_lat AND $max_lat
      AND lng BETWEEN $min_lng AND $max_lng
      AND is_active = 1
    HAVING distance < $radius
    ORDER BY distance ASC
    LIMIT 300
";
$db->sql($bboxQuery);
$nearbyIds = array_column($db->getResult(), 'id');

if (empty($nearbyIds)) {
    echo json_encode(['success' => false, 'message' => 'No hospitals found', 'data' => ['page'=>$page, 'limit'=>$limit, 'hospitals'=>[]]]);
    exit;
}

$idList = implode(',', $nearbyIds);

// Step 2: Build main query with filters
$where = ["h.id IN ($idList)"];
if ($search !== "") $where[] = "h.hospital_name LIKE '%$search%'";
if ($specialities_str) $where[] = "hs.speciality_id IN ($specialities_str)";
if ($features_str)     $where[] = "hf.feature_id IN ($features_str)";
if ($facilities_str)   $where[] = "hfa.facility_id IN ($facilities_str)";
if ($insurances_str)   $where[] = "hi.insurance_id IN ($insurances_str)";

$query = "
    SELECT h.id,
           h.hospital_name,
           h.about_hospital,
           h.hospital_address, 
           CONCAT('" . DOMAIN_URL . "', h.image) AS image,
           COALESCE(AVG(hr.rating), 0) AS rating,
           (6371 * ACOS(
                COS(RADIANS($lat)) * COS(RADIANS(h.lat)) * 
                COS(RADIANS(h.lng) - RADIANS($lng)) + 
                SIN(RADIANS($lat)) * SIN(RADIANS(h.lat))
           )) AS distance,
           GROUP_CONCAT(DISTINCT CONCAT(f.name, '||', f.icon) SEPARATOR '||') AS features_text,
           GROUP_CONCAT(DISTINCT fac.title) AS facilities_text,
           GROUP_CONCAT(DISTINCT s.title) AS specialities_text,
           CONCAT(hb.bed_name, ' - Rs ', MIN(hb.charge_per_day)) AS starting_bed_price,
           h.lat,
           h.lng
    FROM hospitals h
    LEFT JOIN hospital_reviews hr ON hr.hospital_id = h.id
    LEFT JOIN hospital_features hf ON hf.hospital_id = h.id
    LEFT JOIN features f ON f.id = hf.feature_id
    LEFT JOIN hospital_facilities hfa ON hfa.hospital_id = h.id
    LEFT JOIN facilities fac ON fac.id = hfa.facility_id
    LEFT JOIN hospital_speciality hs ON hs.hospital_id = h.id
    LEFT JOIN speciality s ON s.id = hs.speciality_id
    LEFT JOIN hospital_insurances hi ON hi.hospital_id = h.id
    LEFT JOIN hospital_beds hb ON hb.hospital_id = h.id
    WHERE " . implode(" AND ", $where) . "
    GROUP BY h.id
";

// Sorting map
$sort_map = [
    'price_low_high'     => "starting_bed_price ASC",
    'price_high_low'     => "starting_bed_price DESC",
    'distance_low_high'  => "distance ASC",
    'distance_high_low'  => "distance DESC",
    'popularity_low_high'=> "rating ASC",
    'popularity_high_low'=> "rating DESC",
];
$query .= " ORDER BY " . ($sort_map[$sort_by] ?? "distance ASC");
$query .= " LIMIT $limit OFFSET $offset";

// Step 3: Execute final query
$db->sql($query);
$res = $db->getResult();
$num = count($res);

// Step 4: Prepare response
$responseData = [
    'page'      => $num > 0 ? $page + 1 : $page,
    'limit'     => $limit,
    'hospitals' => []
];

if ($num > 0) {
    foreach ($res as &$row) {
        $row['distance'] = round($row['distance'], 2);
    }
    $responseData['hospitals'] = $res;
    echo json_encode(['success' => true, 'message' => "Hospitals fetched successfully", 'data' => $responseData]);
} else {
    echo json_encode(['success' => false, 'message' => "No hospitals found", 'data' => $responseData]);
}
?>

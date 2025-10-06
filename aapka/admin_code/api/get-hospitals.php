<?php
header('Access-Control-Allow-Origin: *');
header("Content-Type: application/json");
header("Expires: 0");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

include_once('../includes/crud.php');

$db = new Database();
$db->connect();

if ($_POST['user_id']=='') {
    $response['success'] = false;
    $response['message'] = "User Id is Empty";
    print_r(json_encode($response));
    return false;
}

if ($_POST['lat']=='') {
    $response['success'] = false;
    $response['message'] = "Lat is Empty";
    print_r(json_encode($response));
    return false;
}

if ($_POST['lng']=='') {
    $response['success'] = false;
    $response['message'] = "Lng is Empty";
    print_r(json_encode($response));
    return false;
}




$user_id = $db->escapeString($_POST['user_id']);
$lat = $db->escapeString($_POST['lat']);
$lng = $db->escapeString($_POST['lng']);
$search=$db->escapeString($_POST['search'])??"";
$sort_by=$db->escapeString($_POST['sorting'])??"";

$searchQuery="TRUE";

if($search!=""){
    $searchQuery="h.hospital_name LIKE '%$search%'";
}

$specialities = isset($_POST['specialities']) && is_array($_POST['specialities']) ? array_map([$db, 'escapeString'], $_POST['specialities']) 
                : [];

if(empty($specialities) && isset($_POST['specialities'])){
    $specialities=json_decode($_POST['specialities'], true);
}                


$features = isset($_POST['features']) && is_array($_POST['features']) 
            ? array_map([$db, 'escapeString'], $_POST['features']) 
            : [];
            
if(empty($features) && isset($_POST['features'])){
    $features=json_decode($_POST['features'],true);
}

$facilities = isset($_POST['facilities']) && is_array($_POST['facilities']) 
              ? array_map([$db, 'escapeString'], $_POST['facilities']) 
              : [];

if(empty($facilities) && isset($_POST['facilities'])){
    $facilities=json_decode($_POST['facilities'],true);
}

$insurances = isset($_POST['insurances']) && is_array($_POST['insurances']) 
              ? array_map([$db, 'escapeString'], $_POST['insurances']) 
              : [];
              
if(empty($insurances) && isset($_POST['insurances'])){
    $insurances= json_decode($_POST['insurances'],true);
}

$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
$limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 10;
$offset = ($page - 1) * $limit;


$specialities_str = implode(',', $specialities);
$features_str = implode(',', $features);
$facilities_str = implode(',', $facilities);
$insurances_str = implode(',', $insurances);


// SQL Query
$query = "
    SELECT * FROM (
        SELECT 
            h.id,
            h.hospital_name AS hospital_name,
            h.about_hospital,
            h.hospital_address AS hospital_address, 
            h.image as image,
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
        FROM 
            hospitals h
        LEFT JOIN hospital_reviews hr ON hr.hospital_id = h.id
        LEFT JOIN hospital_features hf ON hf.hospital_id = h.id
        LEFT JOIN features f ON f.id = hf.feature_id
        LEFT JOIN hospital_facilities hfa ON hfa.hospital_id = h.id
        LEFT JOIN facilities fac ON fac.id = hfa.facility_id
        LEFT JOIN hospital_speciality hs ON hs.hospital_id = h.id
        LEFT JOIN speciality s ON s.id = hs.speciality_id
        LEFT JOIN hospital_insurances hi ON hi.hospital_id = h.id
        LEFT JOIN insurance_list il ON il.id = hi.insurance_id
        LEFT JOIN hospital_beds hb ON hb.hospital_id = h.id
        WHERE $searchQuery";

if (!empty($specialities)) {
    $query .= " AND hs.speciality_id IN ($specialities_str)";
}
if (!empty($features)) {
    $query .= " AND hf.feature_id IN ($features_str)";
}
if (!empty($facilities)) {
    $query .= " AND hfa.facility_id IN ($facilities_str)";
}
if (!empty($insurances)) {
    $query .= " AND hi.insurance_id IN ($insurances_str)";
}

$query .= " AND h.is_active=1
        GROUP BY h.id
    ) AS subquery
    WHERE distance < 100
    ORDER BY ";

switch ($sort_by) {
    case 'price_low_high':
        $query .= "starting_bed_price ASC";
        break;
    case 'price_high_low':
        $query .= "starting_bed_price DESC";
        break;
    case 'distance_low_high':
        $query .= "distance ASC";
        break;
    case 'distance_high_low':
        $query .= "distance DESC";
        break;
    case 'popularity_low_high':
        $query .= "rating ASC";
        break;
    case 'popularity_high_low':
        $query .= "rating DESC";
        break;
    default:
        $query .= "distance ASC";
}

// $query .= " LIMIT $limit OFFSET $offset";


$db->sql($query);
$res=$db->getResult();
$num = $db->numRows($res);

$responseData=[];
$responseData['page']=$page;
$responseData['limit']=$limit;

if($num>0){
    $responseData['page']=$page+1;
    $hospitals=[];
    
    foreach($res as $row){
        $row['image']=DOMAIN_URL . $row['image'];
        $row['distance']=round($row['distance'],2);
        $hospitals[]=$row;
    }
    
    $responseData['hospitals']=$hospitals;
    
    $response['success'] = true;
    $response['message'] = "Hospitals fetched successfully";
    $response['data'] = $responseData;
    print_r(json_encode($response));   
}else{
    if($page==1){
        $response['success'] = false;
        $response['message'] = "No hospitals found";
        $response['data'] = $responseData;
        print_r(json_encode($response)); 
    }else{
        $response['success'] = true;
        $response['message'] = "No hospitals found";
        $response['data'] = $responseData;
        print_r(json_encode($response)); 
    }
      
}

?>
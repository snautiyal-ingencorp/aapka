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

if (empty($_POST['hospital_id'])) {
    $response['success'] = false;
    $response['message'] = "Hospital ID is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['lat'])) {
    $response['success'] = false;
    $response['message'] = "Lat is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['lng'])) {
    $response['success'] = false;
    $response['message'] = "Lng is Empty";
    print_r(json_encode($response));
    return false;
}


$hospital_id = $db->escapeString($_POST['hospital_id']);
$lat = $db->escapeString($_POST['lat']);
$lng = $db->escapeString($_POST['lng']);


$sql = "SELECT h.*, 
               (6371 * ACOS(COS(RADIANS($lat)) * COS(RADIANS(h.lat)) * COS(RADIANS(h.lng) - RADIANS($lng)) + SIN(RADIANS($lat)) * SIN(RADIANS(h.lat)))) AS distance
        FROM hospitals h
        WHERE h.id = '$hospital_id'";

$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);


if ($num>0) {
    
    $hospital=$res[0];
    
    $hospital['distance']=round($hospital['distance'],2);
    $hospital['image']=DOMAIN_URL .$hospital['image'];
    
    $sql="SELECT COUNT(*) AS review_count,COALESCE(AVG(rating), 0) AS rating FROM hospital_reviews WHERE hospital_id=$hospital_id";
    $db->sql($sql);
    $res=$db->getResult();
    
    $hospital['review_count']=$res[0]['review_count'];
    $hospital['rating']=$res[0]['rating'];
    
    $sql="SELECT 
    f.id AS id,
    f.title AS title,
    CASE 
        WHEN hf.facility_id IS NOT NULL THEN 1 
        ELSE 0 
    END AS is_available
FROM 
    facilities f
LEFT JOIN 
    hospital_facilities hf ON f.id = hf.facility_id AND hf.hospital_id = $hospital_id";
    $db->sql($sql);
    $res=$db->getResult();
    
    $facilities=[];
    
    foreach($res as $row){
     $facilities[]=$row;   
    }
    
    $hospital['facilities']=$facilities;
    
    $sql="SELECT hospital_features.*,features.name,features.icon FROM hospital_features LEFT JOIN features ON hospital_features.feature_id=features.id WHERE hospital_features.hospital_id=$hospital_id";
    $db->sql($sql);
    $res=$db->getResult();
    
    $features=[];
    foreach($res as $row){
        $row['icon']=DOMAIN_URL . $row['icon'];
        $features[]=$row;
    }
    
    $hospital['features']=$features;
    
    $sql="SELECT * FROM hospital_beds WHERE hospital_id=$hospital_id";
    $db->sql($sql);
    $res=$db->getResult();
    
    $beds=[];
    
    foreach($res as $row){
        $beds[]=$row;
    }
    
    $hospital['beds']=$beds;
    
    $sql="SELECT * FROM hospital_doctors WHERE hospital_id=$hospital_id ORDER BY doctor_experience DESC LIMIT 3";
    $db->sql($sql);
    $res=$db->getResult();
    
    $doctors=[];
    
    foreach($res as $row){
        $row['doctor_experience']=$row['doctor_experience'].' Years';
        $row['doctor_image']=DOMAIN_URL .$row['doctor_image'];
        $doctors[]=$row;
    }
    
    $hospital['doctors']=$doctors;
    
    $sql="SELECT * FROM hospital_packages WHERE hospital_id=$hospital_id ORDER BY package_duration ASC LIMIT 3";
    $db->sql($sql);
    $res=$db->getResult();
    
    $packages=[];
    
    foreach($res as $row){
        $packages[]=$row;
    }
    
    $hospital['packages']=$packages;
    
    $sql="SELECT hospital_insurances.*,insurance_list.* FROM hospital_insurances LEFT JOIN insurance_list ON hospital_insurances.insurance_id=insurance_list.id WHERE hospital_id=$hospital_id";
    $db->sql($sql);
    $res=$db->getResult();
    
    $insurances=[];
    
    foreach($res as $row){
        $row['image']=DOMAIN_URL .$row['image'];
        $insurances[]=$row;
    }
    
    $hospital['insurances']=$insurances;
    
    $sql="SELECT hospital_reviews.*,users.name FROM hospital_reviews LEFT JOIN users ON hospital_reviews.user_id=users.id WHERE hospital_reviews.hospital_id=$hospital_id";
    $db->sql($sql);
    $res=$db->getResult();
    
    $reviews=[];
    
    foreach($res as $row){
        $reviews[]=$row;
    }
    
    $hospital['reviews']=$reviews;
    
    $sql="SELECT * FROM hospital_images WHERE hospital_id=$hospital_id ORDER BY location ASC";
    
    $db->sql($sql);
    $res=$db->getResult();
    
    $images=[];
    
    foreach($res as $row){
        $row['image']=DOMAIN_URL . $row['image'];
        $images[]=$row;
    }
    
    $hospital['images']=$images;
    
    
    $response['success'] = true;
    $response['message'] = "Hospital Details fetched successfully";
    $response['data']=$hospital;
    
}else{
    $response['success'] = false;
    $response['message'] = "Hospital doesn't exist";
}

print_r(json_encode($response));

?>
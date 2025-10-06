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

$hospital_id = $db->escapeString($_POST['hospital_id']);
$fromId=$db->escapeString($_POST['from_id']);
$search=$db->escapeString($_POST['search'])??"";

$searchQuery="TRUE";

if($search!=""){
    $searchQuery="hospital_doctors.doctor_name LIKE '%$search%'";
}

if($fromId==0){
    $sql = "SELECT hospital_doctors.* FROM hospital_doctors WHERE hospital_doctors.hospital_id=$hospital_id AND $searchQuery ORDER BY hospital_doctors.id DESC LIMIT 10";
}else{
    $sql = "SELECT hospital_doctors.* FROM hospital_doctors WHERE hospital_doctors.hospital_id=$hospital_id AND $searchQuery AND hospital_doctors.id<$fromId ORDER BY hospital_doctors.id DESC LIMIT 10";
}


$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);


if ($num>0) {
    $doctors=[];
    
    foreach($res as $row){
        $row['doctor_image']=DOMAIN_URL .$row['doctor_image'];
        $row['doctor_experience']=$row['doctor_experience'].' Years';
        $doctors[]=$row;
    }
    
    $response['success'] = true;
    $response['message'] = "Hospital Doctors fetched successfully";
    $response['data']=$doctors;
    
}else{
    $response['success'] = false;
    $response['message'] = "Hospital doctors doesn't exist";
}

print_r(json_encode($response));

?>
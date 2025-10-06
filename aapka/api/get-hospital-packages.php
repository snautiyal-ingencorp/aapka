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
$search=$db->escapeString($_POST['search'])??"";
$fromId=$db->escapeString($_POST['from_id']);

$searchQuery="TRUE";

if($search!=""){
    $searchQuery="hospital_packages.package_name LIKE '%$search%'";
}


if($fromId==0){
    $sql = "SELECT hospital_packages.* FROM hospital_packages WHERE hospital_packages.hospital_id=$hospital_id AND $searchQuery ORDER BY hospital_packages.id DESC LIMIT 10";
}else{
    $sql = "SELECT hospital_packages.* FROM hospital_packages WHERE hospital_packages.hospital_id=$hospital_id AND $searchQuery AND hospital_packages.id<$fromId ORDER BY hospital_packages.id DESC LIMIT 10";
}



$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);


if ($num>0) {
    $packages=[];
    
    foreach($res as $row){
        $packages[]=$row;
    }
    
    $response['success'] = true;
    $response['message'] = "Hospital Packages fetched successfully";
    $response['data']=$packages;
    
}else{
    $response['success'] = false;
    $response['message'] = "Hospital packages doesn't exist";
}

print_r(json_encode($response));

?>
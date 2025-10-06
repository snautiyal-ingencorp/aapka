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


$sql = "SELECT * FROM facilities";
$db->sql($sql);
$res = $db->getResult();


$responseData=[];

$facilities=[];

foreach($res as $row){
    $facilities[]=$row;
}

$responseData['facilities']=$facilities;

$sql = "SELECT * FROM features";
$db->sql($sql);
$res = $db->getResult();

$features=[];

foreach($res as $row){
    $features[]=$row;
}

$responseData['features']=$features;


$sql = "SELECT * FROM speciality";
$db->sql($sql);
$res = $db->getResult();

$speciality=[];

foreach($res as $row){
    $row['description']='-';
    $speciality[]=$row;
}

$responseData['speciality']=$speciality;

$sql = "SELECT * FROM insurance_list";
$db->sql($sql);
$res = $db->getResult();

$insurances=[];

foreach($res as $row){
    $insurances[]=$row;
}

$responseData['insurances']=$insurances;


$response['success'] = true;
$response['message'] = "Data fetched Successfully";
$response['data'] = $responseData;
print_r(json_encode($response));

?>
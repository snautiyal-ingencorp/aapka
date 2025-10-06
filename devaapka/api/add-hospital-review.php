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
if ($_POST['hospital_id']=='') {
    $response['success'] = false;
    $response['message'] = "Hospital Id is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['type_id']=='') {
    $response['success'] = false;
    $response['message'] = "Type Id is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['review_type']=='') {
    $response['success'] = false;
    $response['message'] = "Type is Empty";
    print_r(json_encode($response));
    return false;
}

if ($_POST['rating']=='') {
    $response['success'] = false;
    $response['message'] = "Rating is Empty";
    print_r(json_encode($response));
    return false;
}

$user_id = $db->escapeString($_POST['user_id']);
$hospital_id = $db->escapeString($_POST['hospital_id']);
$type_id = $db->escapeString($_POST['type_id']);
$type = $db->escapeString($_POST['review_type']);
$rating = $db->escapeString($_POST['rating']);
$review = $db->escapeString($_POST['review'])??"";

$sql = "SELECT * FROM hospital_reviews WHERE review_type='$type' AND type_id=$type_id";
$db->sql($sql);
$res = $db->getResult();
$num=$db->numRows($res);


$date = date('Y-m-d');

if($num==0){
    $sql="INSERT INTO hospital_reviews(`user_id`,`hospital_id`,`rating`,`review`,`review_type`,`type_id`) VALUES ('$user_id','$hospital_id','$rating','$review','$type','$type_id')";
    $db->sql($sql);
    $res=$db->getResult();
    
    $response['success'] = true;
    $response['message'] = "Review submitted Successfully";
    $response['data']=$res[0];
    print_r(json_encode($response));
}else{
    $response['success'] = false;
    $response['message'] = "Review already submitted";
    print_r(json_encode($response));
}


?>
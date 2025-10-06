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
if ($_POST['name']=='') {
    $response['success'] = false;
    $response['message'] = "Name is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['address']=='') {
    $response['success'] = false;
    $response['message'] = "Address is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['mobile']=='') {
    $response['success'] = false;
    $response['message'] = "Mobile is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['medicine']=='') {
    $response['success'] = false;
    $response['message'] = "Medicine is Empty";
    print_r(json_encode($response));
    return false;
}


$user_id = $db->escapeString($_POST['user_id']);
$name = $db->escapeString($_POST['name']);
$address = $db->escapeString($_POST['address']);
$mobile = $db->escapeString($_POST['mobile']);
$medicine = $db->escapeString($_POST['medicine']);

$fileLink="";
if($_FILES['medicine_file']['name']!=''){
    $url = "upload/medicines/";
    $target_dir = dirname(dirname(__FILE__)) . "/upload/medicines/";
    $temp = explode(".", $_FILES["medicine_file"]["name"]);
    $newfilename = 'medicine_'.round(microtime(true)) . "." . end($temp);
    $target_file = $target_dir . basename($newfilename);
    $fileLink = $url . basename($newfilename);
    move_uploaded_file($_FILES["medicine_file"]["tmp_name"], $target_file);
}

$date=date('Y-m-d H:i:s');

$sql = "INSERT INTO medicine_orders(`user_id`,`name`,`address`,`mobile`,`medicine`,`file_link`,`status`,`created_at`,`updated_at`)VALUES('$user_id','$name','$address','$mobile','$medicine','$fileLink','Ordered','$date','$date')";
$db->sql($sql);
$res = $db->getResult();
$response['success'] = true;
$response['message'] = "Medicine Order Submitted Successfully";
print_r(json_encode($response));

?>
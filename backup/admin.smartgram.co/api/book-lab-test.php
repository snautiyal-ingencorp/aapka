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


if ($_POST['lab_id']=='') {
    $response['success'] = false;
    $response['message'] = "Lab Id is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['test_id']=='') {
    $response['success'] = false;
    $response['message'] = "Test Id is Empty";
    print_r(json_encode($response));
    return false;
}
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
if ($_POST['age']=='') {
    $response['success'] = false;
    $response['message'] = "Age is Empty";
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
if ($_POST['date']=='') {
    $response['success'] = false;
    $response['message'] = "Date is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['time']=='') {
    $response['success'] = false;
    $response['message'] = "Time is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['total_price']=='') {
    $response['success'] = false;
    $response['message'] = "Total Price is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['discount']=='') {
    $response['success'] = false;
    $response['message'] = "Discount is Empty";
    print_r(json_encode($response));
    return false;
}

$lab_id = $db->escapeString($_POST['lab_id']);
$test_id = $db->escapeString($_POST['test_id']);
$user_id = $db->escapeString($_POST['user_id']);
$name = $db->escapeString($_POST['name']);
$age = $db->escapeString($_POST['age']);
$address = $db->escapeString($_POST['address']);
$mobile = $db->escapeString($_POST['mobile']);
$date = $db->escapeString($_POST['date']);
$time = $db->escapeString($_POST['time']);
$total_price = $db->escapeString($_POST['total_price']);
$discount = $db->escapeString($_POST['discount']);

$now=date('Y-m-d H:i:s');

$sql = "INSERT INTO test_bookings(`lab_id`,`test_id`,`user_id`,`name`,`age`,`address`,`mobile`,`date`,`time`,`total_price`,`discount`,`status`,`created_at`,`updated_at`)VALUES('$lab_id','$test_id','$user_id','$name','$age','$address','$mobile','$date','$time','$total_price','$discount','Booked','$now','$now')";
$db->sql($sql);
$res = $db->getResult();
$response['success'] = true;
$response['message'] = "Lab Test Booked Successfully";
print_r(json_encode($response));

?>
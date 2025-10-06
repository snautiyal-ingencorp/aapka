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

if (empty($_POST['user_id'])) {
    $response['success'] = false;
    $response['message'] = "User Id is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['name'])) {
    $response['success'] = false;
    $response['message'] = "Name is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['phone'])) {
    $response['success'] = false;
    $response['message'] = "Phone is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['siId'])) {
    $response['success'] = false;
    $response['message'] = "siId is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['productName'])) {
    $response['success'] = false;
    $response['message'] = "Product Name is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['leadProviderId'])) {
    $response['success'] = false;
    $response['message'] = "Lead Provider Id is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['quotationUrl'])) {
    $response['success'] = false;
    $response['message'] = "Quotation Url is Empty";
    print_r(json_encode($response));
    return false;
}
$user_id = $db->escapeString($_POST['user_id']);
$name = $db->escapeString($_POST['name']);
$phone = $db->escapeString($_POST['phone']);
$siId = $db->escapeString($_POST['siId']);
$productName = $db->escapeString($_POST['productName']);
$leadProviderId = $db->escapeString($_POST['leadProviderId']);
$quotationUrl = $db->escapeString($_POST['quotationUrl']);

$date = date('Y-m-d H:i:s');

$sql = "INSERT INTO insurance(`user_id`,`name`,`phone`,`siId`,`productName`,`leadProviderId`,`quotationUrl`,`lead_status`,`created_at`,`updated_at`)VALUES('$user_id','$name','$phone','$siId','$productName','$leadProviderId','$quotationUrl','Active','$date','$date')";
$db->sql($sql);
$res = $db->getResult();
$response['success'] = true;
$response['message'] = "Lead created successfully";

print_r(json_encode($response));

?>
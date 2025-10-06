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
if (empty($_POST['productProviderName'])) {
    $response['success'] = false;
    $response['message'] = "Product Provider Name is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['vleMargin'])) {
    $response['success'] = false;
    $response['message'] = "vleMargin is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['amount'])) {
    $response['success'] = false;
    $response['message'] = "Amount is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['status'])) {
    $response['success'] = false;
    $response['message'] = "Status is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['siId'])) {
    $response['success'] = false;
    $response['message'] = "siId is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['leadProviderId'])) {
    $response['success'] = false;
    $response['message'] = "Lead Provider Id is Empty";
    print_r(json_encode($response));
    return false;
}
$user_id = $db->escapeString($_POST['user_id']);
$productProviderName = $db->escapeString($_POST['productProviderName']);
$vleMargin = $db->escapeString($_POST['vleMargin']);
$amount = $db->escapeString($_POST['amount']);
$status = $db->escapeString($_POST['status']);
$siId = $db->escapeString($_POST['siId']);
$leadProviderId = $db->escapeString($_POST['leadProviderId']);

$date = date('Y-m-d H:i:s');

$sql = "UPDATE insurance SET `productProviderName` = '$productProviderName', `vleMargin`='$vleMargin', `amount`='$amount', `status`='$status', `leadProviderId`='$leadProviderId', `lead_status`='Completed', `updated_at`='$date'";
$db->sql($sql);
$res = $db->getResult();
$response['success'] = true;
$response['message'] = "Lead updated successfully";

print_r(json_encode($response));

?>
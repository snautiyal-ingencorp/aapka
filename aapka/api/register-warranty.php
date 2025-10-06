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
if (empty($_POST['order_id'])) {
    $response['success'] = false;
    $response['message'] = "Order Id is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['product_id'])) {
    $response['success'] = false;
    $response['message'] = "Product ID is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['product_name'])) {
    $response['success'] = false;
    $response['message'] = "Product Name is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['health_card_number'])) {
    $response['success'] = false;
    $response['message'] = "Health Card Number is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['customer_name'])) {
    $response['success'] = false;
    $response['message'] = "Customer Name is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['customer_phone'])) {
    $response['success'] = false;
    $response['message'] = "Customer Phone is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['date_of_purchase'])) {
    $response['success'] = false;
    $response['message'] = "Date of purchase is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['address'])) {
    $response['success'] = false;
    $response['message'] = "Address is Empty";
    print_r(json_encode($response));
    return false;
}



$user_id = $db->escapeString($_POST['user_id']);
$order_id=$db->escapeString($_POST['order_id']);
$product_id = $db->escapeString($_POST['product_id']);
$product_name = $db->escapeString($_POST['product_name']);
$health_card_number = $db->escapeString($_POST['health_card_number']);
$customer_name = $db->escapeString($_POST['customer_name']);
$customer_phone = $db->escapeString($_POST['customer_phone']);
$date_of_purchase = $db->escapeString($_POST['date_of_purchase']);
$address = $db->escapeString($_POST['address']);


$date = date('Y-m-d H:i:s');


$sql="INSERT INTO warranties(`user_id`,`order_id`,`product_id`,`product_name`,`health_card_number`,`customer_name`,`customer_phone`,`date_of_purchase`,`address`,`status`,`created_at`,`updated_at`) VALUES ('$user_id','$order_id','$product_id','$product_name','$health_card_number','$customer_name','$customer_phone','$date_of_purchase','$address','Applied','$date','$date')";
$db->sql($sql);

$response['success'] = true;
$response['message'] = "Warranty registered successfully";
print_r(json_encode($response));
?>
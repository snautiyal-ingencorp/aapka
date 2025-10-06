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
if ($_POST['parent_id']=='') {
    $response['success'] = false;
    $response['message'] = "Parent Id is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['card_no']=='') {
    $response['success'] = false;
    $response['message'] = "Card No is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['name']=='') {
    $response['success'] = false;
    $response['message'] = "Name is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['total_charge']=='') {
    $response['success'] = false;
    $response['message'] = "Total Charge is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['paid_total']=='') {
    $response['success'] = false;
    $response['message'] = "Paid Total is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['age']=='') {
    $response['success'] = false;
    $response['message'] = "Age is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['diabetic']=='') {
    $response['success'] = false;
    $response['message'] = "Diabetic is Empty";
    print_r(json_encode($response));
    return false;
}

$user_id = $db->escapeString($_POST['user_id']);
$parent_id=$db->escapeString($_POST['parent_id']);
$card_no = $db->escapeString($_POST['card_no']);
$name = $db->escapeString($_POST['name']);
$coupon_code = $db->escapeString($_POST['coupon_code']);
$total_charge = $db->escapeString($_POST['total_charge']);
$paid_total = $db->escapeString($_POST['paid_total']);
$relation = $db->escapeString($_POST['relation']);
$age = $db->escapeString($_POST['age']);
$diabetic = $db->escapeString($_POST['diabetic']);
$disease = $db->escapeString($_POST['disease']);

$date = date('Y-m-d H:i:s');

$sql = "SELECT * FROM health_cards WHERE parent_id = '$parent_id' AND relation='$relation'";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);

if ($num == 0||$relation=='Brother'||$relation=='Sister'||$relation=='Children') {
    $sql="INSERT INTO health_cards(`user_id`,`card_no`,`name`,`parent_id`,`coupon_code`,`total_charge`,`paid_total`,`status`,`relation`,`age`,`diabetic`,`disease`,`created_at`,`updated_at`)VALUES('$user_id','$card_no','$name','$parent_id','$coupon_code','$total_charge','$paid_total','VERIFIED','$relation','$age','$diabetic','$disease','$date','$date')";
    $db->sql($sql);
    $response['success'] = true;
    $response['message'] = "Health card member added successfully";
    print_r(json_encode($response));
}else{
    $response['success'] = false;
    $response['message'] = "Selected relation already exist";
    print_r(json_encode($response));
}
?>
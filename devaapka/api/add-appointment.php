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
if ($_POST['doctor_id']=='') {
    $response['success'] = false;
    $response['message'] = "Doctor Id is Empty";
    print_r(json_encode($response));
    return false;
}
// if (empty($_POST['timeslot_id'])) {
//     $response['success'] = false;
//     $response['message'] = "Timeslot Id is Empty";
//     print_r(json_encode($response));
//     return false;
// }
if ($_POST['name']=='') {
    $response['success'] = false;
    $response['message'] = "Name is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['mobile']=='') {
    $response['success'] = false;
    $response['message'] = "Mobile is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['age']=='') {
    $response['success'] = false;
    $response['message'] = "Age is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['disease']=='') {
    $response['success'] = false;
    $response['message'] = "Disease is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['place']=='') {
    $response['success'] = false;
    $response['message'] = "Place is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['history']=='') {
    $response['success'] = false;
    $response['message'] = "History is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['description']=='') {
    $response['success'] = false;
    $response['message'] = "Description is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['fee']=='') {
    $response['success'] = false;
    $response['message'] = "Fee is Empty";
    print_r(json_encode($response));
    return false;
}

if ($_POST['total_amount']=='') {
    $response['success'] = false;
    $response['message'] = "Total Amount is Empty";
    print_r(json_encode($response));
    return false;
}

$user_id = $db->escapeString($_POST['user_id']);
$doctor_id = $db->escapeString($_POST['doctor_id']);
// $timeslot_id = $db->escapeString($_POST['timeslot_id']);
$name = $db->escapeString($_POST['name']);
$age = $db->escapeString($_POST['age']);
$disease = $db->escapeString($_POST['disease']);
$mobile = $db->escapeString($_POST['mobile']);
$place = $db->escapeString($_POST['place']);
$history = $db->escapeString($_POST['history']);
$description = $db->escapeString($_POST['description']);
$appointment_date = $db->escapeString($_POST['appointment_date']);
$appointment_time = $db->escapeString($_POST['appointment_time']);
$fee = $db->escapeString($_POST['fee']);
$coupon_amount = $db->escapeString($_POST['coupon_amount']);
$total_amount = $db->escapeString($_POST['total_amount']);
$method=$db->escapeString($_POST['method'])??"UPI";

$sql = "SELECT * FROM users WHERE id='$user_id'";
$db->sql($sql);
$res = $db->getResult();

$walletBalance=$res[0]['balance'];
$discount_balance=$res[0]['discount_balance'];

if($method=="Wallet"){
    if($walletBalance<$total_amount){
        $response['success'] = false;
        $response['message'] = "Insufficient wallet balance";
        print_r(json_encode($response));
        return false;
    }
}

$date = date('Y-m-d');
$timeslot_id=-1;

$fileLink="";
if($_POST['appointment_file']['name']!=''){
    $url = "upload/appointments/";
    $target_dir = dirname(dirname(__FILE__)) . "/upload/appointments/";
    $temp = explode(".", $_FILES["appointment_file"]["name"]);
    $newfilename = 'appointment_'.round(microtime(true)) . "." . end($temp);
    $target_file = $target_dir . basename($newfilename);
    $fileLink = $url . basename($newfilename);
    move_uploaded_file($_FILES["appointment_file"]["tmp_name"], $target_file);
}

$sql = "INSERT INTO appointments(`user_id`,`doctor_id`,`timeslot_id`,`name`,`age`,`disease`,`place`,`history`,`description`,`appointment_date`,`appointment_time`,`mobile`,`fee`,`coupon_amount`,`total`,`file_link`,`method`,`status`,`txn_id`)VALUES('$user_id','$doctor_id','$timeslot_id','$name','$age','$disease','$place','$history','$description','$appointment_date','$appointment_time','$mobile','$fee','$coupon_amount','$total_amount','$fileLink','$method','SUCCESS','-1')";
$db->sql($sql);
$res = $db->getResult();

if($method == 'Wallet'){
    $type = 'debit';
    $sql = "INSERT INTO wallet_transactions(`user_id`,`date`,`amount`,`type`)VALUES('$user_id','$date','$total_amount','$type')";
    $db->sql($sql);
    $sql = "UPDATE users SET balance= balance - $total_amount WHERE id=" . $user_id;
    $db->sql($sql);
    
    if($discount_balance >= $total_amount){
            $sql = "UPDATE users SET discount_balance= discount_balance - $total_amount WHERE id=" . $user_id;
            $db->sql($sql);
    } else {
            $discount_balance = 0;
            $sql = "UPDATE users SET discount_balance= $discount_balance WHERE id=" . $user_id;
            $db->sql($sql);
    }
        
}

$response['success'] = true;
$response['message'] = "Appointment Requested Successfully";
print_r(json_encode($response));

?>
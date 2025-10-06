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

if (empty($_POST['name'])) {
    $response['success'] = false;
    $response['message'] = "Name is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['mobile'])) {
    $response['success'] = false;
    $response['message'] = "Mobilenumber is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['password'])) {
    $response['success'] = false;
    $response['message'] = "Password is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['occupation'])) {
    $response['success'] = false;
    $response['message'] = "Occupation is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['gender'])) {
    $response['success'] = false;
    $response['message'] = "Gender is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['email'])) {
    $response['success'] = false;
    $response['message'] = "Email is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['address'])) {
    $response['success'] = false;
    $response['message'] = "Address is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['village'])) {
    $response['success'] = false;
    $response['message'] = "Village is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['pincode'])) {
    $response['success'] = false;
    $response['message'] = "Pincode is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['district'])) {
    $response['success'] = false;
    $response['message'] = "District is Empty";
    print_r(json_encode($response));
    return false;
}

if (empty($_POST['type'])) {
    $response['success'] = false;
    $response['message'] = "Type is Empty";
    print_r(json_encode($response));
    return false;
}

$name = $db->escapeString($_POST['name']);
$mobile = $db->escapeString($_POST['mobile']);
$password = $db->escapeString($_POST['password']);
$occupation = $db->escapeString($_POST['occupation']);
$gender = $db->escapeString($_POST['gender']);
$email = $db->escapeString($_POST['email']);
$address = $db->escapeString($_POST['address']);
$village = $db->escapeString($_POST['village']);
$pincode = $db->escapeString($_POST['pincode']);
$district = $db->escapeString($_POST['district']);
$type = $db->escapeString($_POST['type']);
$gst=$db->escapeString($_POST['gst'])??'';


$sql = "SELECT * FROM users WHERE mobile = '$mobile' AND password='$password'";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
if ($num == 1) {
    $response['success'] = false;
    $response['message'] ="Mobile Number Already Exists";
    print_r(json_encode($response));
    return false;
}
else{
    
    $date=date('Y-m-d H:i:s');
    
    $sql = "INSERT INTO users (`name`,`mobile`,`password`,`occupation`,`gender`,`email`,`address`,`village`,`pincode`,`district`,`gst`,`balance`,`type`,`created_at`)VALUES('$name','$mobile','$password','$occupation','$gender','$email','$address','$village','$pincode','$district','$gst',0,'$type','$date')";
    $db->sql($sql);

    $sql = "SELECT * FROM users WHERE mobile = '$mobile' AND password='$password'";
    $db->sql($sql);
    $res = $db->getResult();
    
    $userId=$res[0]['id'];
    
    
    // $sql="SELECT * FROM health_cards WHERE mobile='$mobile'";
    // $db->sql($sql);
    // $res = $db->getResult();
    // $num = $db->numRows($res);
    
    // if($type!='RURAL-MITRA'&&$num==0){
    //   $sql = "INSERT INTO health_cards (`user_id`,`card_no`,`name`,`mobile`,`otp`,`email`,`address`,`parent_id`,`coupon_code`,`total_charge`,`paid_total`,`status`,`relation`,`age`,`diabetic`,`disease`,`created_at`,`updated_at`)VALUES('$userId','$mobile','$name','$mobile','0000','$email','$address','-1','','0','0','VERIFIED','','0','0','','$date','$date')";
    //     $db->sql($sql);  
    // }
    
    
    $response['success'] = true;
    $response['message'] = "Registered Successfully";
    $response['data'] = $res;

    print_r(json_encode($response));

}

?>
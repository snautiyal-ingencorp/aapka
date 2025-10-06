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

if (empty($_POST['mobile'])) {
    $response['success'] = false;
    $response['message'] = "Mobilenumber is Empty";
    print_r(json_encode($response));
    return false;
}


$mobile = $db->escapeString($_POST['mobile']);

$sql="SELECT * FROM users WHERE mobile='$mobile'";
$db->sql($sql);
$res=$db->getResult();
$num=$db->numRows($res);


if($num>0){
    $response['success'] = false;
    $response['message'] = "User account already exist";
    $response['data'] = null;
    print_r(json_encode($response));
    
    return;
}


$sql = "SELECT * FROM user_otp WHERE mobile = '$mobile'";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);


$apiKey="OnhD3PoR0UCJmT9yKSiN1eWwaVul2z5bdA4kprQvBIE7q8xYjZB1Zqhprd5IGKlEAD9kWtyxTYcuS2fw";
$dltSenderId="SPRISP";
$messageId="164689";

$otp=$db->getOtp(6);
// $otp="123456";

if ($num == 1) {
    $sql="UPDATE user_otp SET otp=$otp WHERE mobile=$mobile";
    $db->sql($sql);
}else{
    $sql = "INSERT INTO user_otp (`mobile`,`otp`)VALUES('$mobile','$otp')";
    $db->sql($sql);
}

$url="https://www.fast2sms.com/dev/bulkV2?authorization=$apiKey&sender_id=$dltSenderId&message=$messageId&variables_values=$otp&route=dlt&numbers=$mobile";

$curl = curl_init();
        
curl_setopt_array($curl, array(
  CURLOPT_URL => $url,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
));

$ress = curl_exec($curl);
curl_close($curl);


$response['success'] = true;
$response['message'] = "Otp sent Successfully";
$response['data'] = null;

print_r(json_encode($response));

?>
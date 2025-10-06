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
if (empty($_POST['mobile'])) {
    $response['success'] = false;
    $response['message'] = "Mobile is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['otp'])) {
    $response['success'] = false;
    $response['message'] = "Otp is Empty";
    print_r(json_encode($response));
    return false;
}

$user_id = $db->escapeString($_POST['user_id']);
$mobile = $db->escapeString($_POST['mobile']);
$otp = $db->escapeString($_POST['otp']);

$sql="SELECT * FROM health_cards WHERE health_cards.mobile=$mobile ORDER BY health_cards.mobile LIMIT 1";
$db->sql($sql);
$res=$db->getResult();
$num = $db->numRows($res);

$date = date('Y-m-d H:i:s');

if($num==0){
    $response['success'] = false;
    $response['message'] = "Send OTP First";
    print_r(json_encode($response));
    return false;
}else{
    foreach($res as $row){

        if($row['otp']==$otp){
            $sql="UPDATE health_cards SET health_cards.status='SUCCESS',health_cards.updated_at='$date' WHERE health_cards.mobile=$mobile";
            $db->sql($sql);

            $response['success'] = true;
            $response['message'] = "Mobile verified successfully";
            print_r(json_encode($response));
            return false;
        }else{
            $response['success'] = false;
            $response['message'] = "Invalid Otp";
            print_r(json_encode($response));
            return false;
        }
        
    }
}
?>
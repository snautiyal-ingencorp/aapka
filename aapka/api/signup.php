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
if (empty($_POST['dob'])) {
    $response['success'] = false;
    $response['message'] = "Dob is Empty";
    print_r(json_encode($response));
    return false;
} else {
    // Check if DOB is today
        $currentDate = date('Y-m-d');
        
        $dobDate = date('Y-m-d', strtotime($_POST['dob']));

        if ($dobDate === $currentDate) {
            $response['success'] = false;
            $response['message'] = "DOB cannot be today's date";
            echo json_encode($response);
            return false;
        }
        
        if ($dobDate >= $currentDate) {
            $response['success'] = false;
            $response['message'] = "DOB date invalid";
            echo json_encode($response);
            return false;
        }

        // Check if age is at least 18
        $today = new DateTime();
        $dobObj = new DateTime($_POST['dob']);
        $age = $today->diff($dobObj)->y;
        
        if ($age <= 1) {
            $response['success'] = false;
            $response['message'] = "You must be at least 1 years old";
            echo json_encode($response);
            return false;
        }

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
// $startDate = new DateTime("2025-08-20"); 
// $today = new DateTime();
// $interval = $startDate->diff($today);
// if ($interval->days >= 22) {exit;}
$name = $db->escapeString($_POST['name']);
$mobile = $db->escapeString($_POST['mobile']);
$password = $db->escapeString($_POST['password']);
$occupation = $db->escapeString($_POST['occupation']);
$gender = $db->escapeString($_POST['gender']);
$dob = $db->escapeString($_POST['dob']);
$email = $db->escapeString($_POST['email']);
$address = $db->escapeString($_POST['address']);
$village = $db->escapeString($_POST['village']);
$pincode = $db->escapeString($_POST['pincode']);
$district = $db->escapeString($_POST['district']);
$type = $db->escapeString($_POST['type']);
$gst=$db->escapeString($_POST['gst'])??'';
$grammitraid=$db->escapeString($_POST['gram_mitra_id'])??'';
$referral_code=$db->escapeString($_POST['referral_code'])??'';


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
    
    if($referral_code!=""){
        $sql="SELECT * FROM users WHERE referral_code='$referral_code'";
        $db->sql($sql);
        $res=$db->getResult();
        $num=$db->numRows($res);
        
        if($num>0){
            $referralUserId=$res[0]['id'];
            
            $dateToday=date('Y-m-d');

            
            $sql = "INSERT INTO wallet_transactions(`user_id`,`date`,`amount`,`type`,`txn_id`,`status`)VALUES('$referralUserId','$dateToday','10','credit','','SUCCESS')";
            $db->sql($sql);
            
            $sql="UPDATE users SET balance=balance+10 WHERE id=$referralUserId";
            $sql="UPDATE users SET discount_balance=discount_balance+10 WHERE id=$referralUserId";
            $db->sql($sql);
            
        }
        
        
    }
    
    $newReferralCode="";
    
    do{
        $newReferralCode=generateReferralCode();
        $sql="SELECT * FROM users WHERE referral_code=$newReferralCode";
        $db->sql($sql);
        $res=$db->getResult();
        $num=$db->numRows($res);
    }while($num==0);
    
    $sql = "INSERT INTO users (`name`,`mobile`,`password`,`occupation`,`gender`,`email`,`address`,`village`,`pincode`,`district`,`gst`,`balance`,`type`,`dob`,`gram_mitra_id`,`referral_code`,`created_at`)VALUES('$name','$mobile','$password','$occupation','$gender','$email','$address','$village','$pincode','$district','$gst',0,'$type','$dob','$grammitraid','$newReferralCode','$date')";
    $db->sql($sql);

    $sql = "SELECT * FROM users WHERE mobile = '$mobile' AND password='$password'";
    $db->sql($sql);
    $res = $db->getResult();
    
    $userId=$res[0]['id'];
    
    
    
    
    $sql="SELECT * FROM health_cards WHERE mobile='$mobile'";
    $db->sql($sql);
    $num = $db->numRows($db->getResult());
    
    if($num==0){
        $completeAddress="$address, $village, $district, $pincode";
      $sql = "INSERT INTO health_cards (`user_id`,`card_no`,`name`,`mobile`,`otp`,`email`,`address`,`parent_id`,`relation`,`age`,`diabetic`,`disease`,`dob`,`created_at`,`updated_at`)VALUES('$userId','$mobile','$name','$mobile','0000','$email','$completeAddress','-1','','0','0','','$dob','$date','$date')";
        $db->sql($sql);  
    }
    
    
    $response['success'] = true;
    $response['message'] = "Registered Successfully";
    $response['data'] = $res[0];

    print_r(json_encode($response));

}

function generateReferralCode($length = 6) {
    return substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, $length);
}

?>
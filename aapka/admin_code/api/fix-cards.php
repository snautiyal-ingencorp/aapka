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

$sql = "SELECT * FROM users";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);

foreach($res as $row){
    $userId=$row['id'];
    $mobile=$row['mobile'];
    $name=$row['name'];
    $email=$row['email'];
    $otp="0000";
    $parts = [];

    if (!empty($row['address']))  $parts[] = $row['address'];
    if (!empty($row['village']))  $parts[] = $row['village'];
    if (!empty($row['district'])) $parts[] = $row['district'];
    if (!empty($row['pincode']))  $parts[] = $row['pincode'];
    
    $address = implode(', ', $parts);
    $parentId=-1;
    $age=0;
    $diabetic=0;
    $disease="";
    $dob=$row['dob'];
    
    $cquery="SELECT * FROM health_cards WHERE card_no='$mobile'";
    $db->sql($cquery);
    $cres=$db->getResult();
    $cnum=$db->numRows($cres);
    
    if($cnum==0){
        $hsql = "INSERT INTO health_cards (`user_id`,`card_no`,`name`,`mobile`,`otp`,`email`,`address`,`parent_id`,`age`,`diabetic`,`disease`,`dob`)VALUES('$userId','$mobile','$name','$mobile','$otp','$email','$address','$parentId','$age','$diabetic','$disease','$dob')";
        $db->sql($hsql);
    }
}

echo 'success';

?>
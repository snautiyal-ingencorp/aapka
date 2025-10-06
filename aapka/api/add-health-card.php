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
if ($_POST['mobile']=='') {
    $response['success'] = false;
    $response['message'] = "Mobile is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['email']=='') {
    $response['success'] = false;
    $response['message'] = "Email is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['address']=='') {
    $response['success'] = false;
    $response['message'] = "Address is Empty";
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
$card_no = $db->escapeString($_POST['card_no']);
$name = $db->escapeString($_POST['name']);
$mobile = $db->escapeString($_POST['mobile']);
$email = $db->escapeString($_POST['email']);
$address = $db->escapeString($_POST['address']);
$coupon_code = $db->escapeString($_POST['coupon_code']);
$total_charge = $db->escapeString($_POST['total_charge']);
$paid_total = $db->escapeString($_POST['paid_total']);
$age = $db->escapeString($_POST['age']);
$diabetic = $db->escapeString($_POST['diabetic']);
$disease = $db->escapeString($_POST['disease']);
$type=$db->escapeString($_POST['type'])??'';
$method=$db->escapeString($_POST['method'])??"UPI";


$sql = "SELECT * FROM users WHERE id='$user_id'";
$db->sql($sql);
$res = $db->getResult();

$walletBalance=$res[0]['balance'];
$discount_balance=$res[0]['discount_balance'];

if($method=="Wallet"){
    if($walletBalance<$paid_total){
        $response['success'] = false;
        $response['message'] = "Insufficient wallet balance";
        print_r(json_encode($response));
        return false;
    }
}


$sql="SELECT * FROM health_cards WHERE health_cards.mobile=$mobile ORDER BY health_cards.mobile LIMIT 1";
$db->sql($sql);
$res=$db->getResult();
$num = $db->numRows($res);

$date = date('Y-m-d H:i:s');
$ddate = date('Y-m-d');

if($type==''){
    if($num==0){
        $response['success'] = false;
        $response['message'] = "Mobile not verified";
        print_r(json_encode($response));
        return false;
    }else{
        foreach($res as $row){
            if($row['status']=='VERIFIED'){
                $response['success'] = false;
                $response['message'] = "Customer mobile already in use.";
                print_r(json_encode($response));
                return false;
            }else{
                $sql="UPDATE health_cards SET health_cards.user_id='$user_id',health_cards.card_no='$card_no',health_cards.name='$name',health_cards.mobile='$mobile',health_cards.email='$email',health_cards.address='$address',health_cards.coupon_code='$coupon_code',health_cards.total_charge='$total_charge',health_cards.paid_total='$paid_total',health_cards.age='$age',health_cards.diabetic='$diabetic',health_cards.disease='$disease',health_cards.method='$method',health_cards.txn_id='-1',health_cards.updated_at='$date',health_cards.status='VERIFIED' WHERE health_cards.mobile=$mobile";
                $db->sql($sql);
                
                $response['success'] = true;
                $response['message'] = "Health card added successfully";
                
                if($method == 'Wallet'){
                    $type = 'debit';
                    $sql = "INSERT INTO wallet_transactions(`user_id`,`date`,`amount`,`type`)VALUES('$user_id','$ddate','$paid_total','$type')";
                    $db->sql($sql);
                    $sql = "UPDATE users SET balance= balance - $paid_total WHERE id=" . $user_id;
                    $db->sql($sql);
                }
                
                $sql="SELECT * FROM health_cards WHERE health_cards.mobile=$mobile ORDER BY health_cards.mobile LIMIT 1";
                $db->sql($sql);
                $res=$db->getResult();
                
                $response['data']=$res[0];
                print_r(json_encode($response));
                return false;
            }
        }
    }
}else{
    if($num!=0){
        $response['success'] = false;
        $response['message'] = "Health card already exist";
        print_r(json_encode($response));
        return false;
    }else{
        $sql = "INSERT INTO health_cards (`user_id`,`card_no`,`name`,`mobile`,`otp`,`email`,`address`,`parent_id`,`coupon_code`,`total_charge`,`paid_total`,`status`,`relation`,`age`,`diabetic`,`disease`,`method`,`txn_id`,`created_at`,`updated_at`)VALUES('$user_id','$mobile','$name','$mobile','0000','$email','$address','-1','','0','0','VERIFIED','','0','0','','$method','-1','$date','$date')";
        $db->sql($sql);  
        $response['success'] = true;
        $response['message'] = "Health card added successfully";
        
        if($method == 'Wallet'){
            $type = 'debit';
            $sql = "INSERT INTO wallet_transactions(`user_id`,`date`,`amount`,`type`)VALUES('$user_id','$ddate','$paid_total','$type')";
            $db->sql($sql);
            $sql = "UPDATE users SET balance= balance - $paid_total WHERE id=" . $user_id;
            $db->sql($sql);
            
            if($discount_balance >= $paid_total){
                        $sql = "UPDATE users SET discount_balance= discount_balance - $paid_total WHERE id=" . $user_id;
                        $db->sql($sql);
                    } else {
                        $discount_balance = 0;
                        $sql = "UPDATE users SET discount_balance= $discount_balance WHERE id=" . $user_id;
                        $db->sql($sql);
                    }
                    
        }
        
        $sql="SELECT * FROM health_cards WHERE health_cards.mobile=$mobile ORDER BY health_cards.mobile LIMIT 1";
        $db->sql($sql);
        $res=$db->getResult();
        
        $response['data']=$res[0];
        
        print_r(json_encode($response));
        return false;
    }
}

?>
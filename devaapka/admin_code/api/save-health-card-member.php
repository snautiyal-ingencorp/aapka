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

if ($_POST['dob']=='') {
    $response['success'] = false;
    $response['message'] = "Dob is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['diabetic']=='') {
    $response['success'] = false;
    $response['message'] = "Diabetic is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['relation']=='') {
    $response['success'] = false;
    $response['message'] = "Relation is Empty";
    print_r(json_encode($response));
    return false;
}


$user_id = $db->escapeString($_POST['user_id']);
$parent_id = $db->escapeString($_POST['parent_id']);
$card_no = $db->escapeString($_POST['card_no']);
$name = $db->escapeString($_POST['name']);
$mobile = $db->escapeString($_POST['mobile']);
$email = $db->escapeString($_POST['email']);
$address = $db->escapeString($_POST['address']);
$dob = $db->escapeString($_POST['dob']);
$diabetic = $db->escapeString($_POST['diabetic']);
$disease = $db->escapeString($_POST['disease']);
$relation = $db->escapeString($_POST['relation']);


$sql="SELECT * FROM health_cards WHERE health_cards.mobile=$mobile ORDER BY health_cards.mobile LIMIT 1";
$db->sql($sql);
$res=$db->getResult();
$num = $db->numRows($res);

$date = date('Y-m-d H:i:s');
$ddate = date('Y-m-d');

if($num==0){
    $sql = "INSERT INTO health_cards (`user_id`,`card_no`,`name`,`mobile`,`otp`,`email`,`address`,`parent_id`,`relation`,`age`,`diabetic`,`disease`,`dob`,`created_at`,`updated_at`)VALUES('$user_id','$card_no','$name','$mobile','0000','$email','$address','$parent_id','$relation','0','$diabetic','$disease','$dob','$date','$date')";
    $db->sql($sql);  
    
    $sql = "SELECT * FROM health_cards WHERE card_no ='$card_no' AND parent_id=-1";

    $db->sql($sql);
    $res = $db->getResult();
    
    
    $card=$res[0];
    
    if (!empty($card['dob']) && $card['dob'] !== '0000-00-00' && $card['dob'] !== null) {
        $cdob = new DateTime($card['dob']);
        $now = new DateTime();
        $cage = $cdob->diff($now)->y;
        $card['age'] = $cage;
    }
    
    $parentId=$card['id'];
    
    $sql="SELECT * FROM health_cards WHERE parent_id=$parentId";
    $db->sql($sql);
    $res=$db->getResult();
    
    $members=[];
    
    foreach($res as $row){
        if (!empty($row['dob']) && $row['dob'] !== '0000-00-00' && $row['dob'] !== null) {
            $cdob = new DateTime($row['dob']);
            $now = new DateTime();
            $cage = $cdob->diff($now)->y;
            $row['age'] = $cage;
        }
        $members[]=$row;
    }
    
    $card['members']=$members;
    
    $response['success'] = true;
    $response['message'] = "Health card added successfully";
    $response['data']=$card;
    print_r(json_encode($response));
    return false;
}else{
        
    $sql="UPDATE health_cards SET health_cards.name='$name',health_cards.mobile='$mobile',health_cards.email='$email',health_cards.address='$address',health_cards.parent_id='$parentId',health_cards.relation='$relation',health_cards.diabetic='$diabetic',health_cards.disease='$disease',health_cards.dob='$dob',health_cards.updated_at='$date' WHERE health_cards.mobile=$mobile";
    $db->sql($sql);
    
    
    $sql = "SELECT * FROM health_cards WHERE card_no ='$card_no' AND parent_id=-1";

    $db->sql($sql);
    $res = $db->getResult();
    
    $card=$res[0];
    
    if (!empty($row['dob']) && $row['dob'] !== '0000-00-00' && $row['dob'] !== null) {
        $cdob = new DateTime($row['dob']);
        $now = new DateTime();
        $cage = $cdob->diff($now)->y;
        $row['age'] = $cage;
    }
    
    $parentId=$card['id'];
    
    $sql="SELECT * FROM health_cards WHERE parent_id=$parentId";
    $db->sql($sql);
    $res=$db->getResult();
    
    $members=[];
    
    foreach($res as $row){
        if (!empty($row['dob']) && $row['dob'] !== '0000-00-00' && $row['dob'] !== null) {
            $cdob = new DateTime($row['dob']);
            $now = new DateTime();
            $cage = $cdob->diff($now)->y;
            $row['age'] = $cage;
        }
        $members[]=$row;
    }
    
    $card['members']=$members;
    

    $response['success'] = true;
    $response['message'] = "Health card updated successfully";
    $response['data']=$card;
    print_r(json_encode($response));
    return false;
            
}

?>
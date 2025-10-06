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
$user_id = $db->escapeString($_POST['user_id']);
$search = $db->escapeString($_POST['search'])??"";
$fromId = $db->escapeString($_POST['from_id']);

$searchQuery="TRUE";

if($search!=""){
    $searchQuery="name LIKE '%$search%'";
}

$sql="SELECT * FROM users WHERE id='$user_id'";
$db->sql($sql);
$res=$db->getResult();

$userRole="";
if($db->numRows($res)){
    foreach($res as $row){
        $userRole=$row['type'];
    }
}
  
if($fromId==0){
    $sql = "SELECT * FROM `doctors` WHERE $searchQuery ORDER BY id DESC LIMIT 10";
}else{
    $sql = "SELECT * FROM `doctors` WHERE $searchQuery AND id<$fromId ORDER BY id DESC LIMIT 10";
}

$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
if ($num >= 1) {
    foreach ($res as $row) {
        $temp['id'] = $row['id'];
        $temp['name'] = $row['name'];
        $temp['role'] = $row['role'];
        $temp['experience'] = $row['experience'].' Years';
        $temp['mrp']=$row['mrp'];
        
        if($userRole=='URBAN-MITRA'){
            $temp['fees'] = $row['umitra_fee'];
        }else if($userRole=='RURAL-GRAMIN'){
            $temp['fees'] = $row['rgramin_fee'];
        }else{
            $temp['fees'] = $row['fees'];
        }
        $temp['address']=$row['address'];
        $temp['image'] = DOMAIN_URL . $row['image'];
        $rows[] = $temp;
        
    }
    
    $response['success'] = true;
    $response['message'] = "Doctors listed Successfully";
    $response['data'] = $rows;
    print_r(json_encode($response));
    

}else{
    $response['success'] = false;
    $response['message'] = "Doctor Not Found";
    print_r(json_encode($response));

}

?>
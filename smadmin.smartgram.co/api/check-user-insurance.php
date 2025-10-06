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

$date = date('Y-m-d H:i:s');
$today = date('Y-m-d');

$sql="SELECT * FROM insurance WHERE insurance.user_id='$user_id' ORDER BY insurance.created_at DESC LIMIT 1";
$db->sql($sql);
$res=$db->getResult();
$num = $db->numRows($res);

if($num==0){
    $response['success'] = false;
    $response['message'] = "No insurance data found";
    print_r(json_encode($response));
    return false;
}else{
    $data=[];
    foreach($res as $row){
        $data=$row;
    }

    $response['success'] = true;
    $response['message'] = "Last Insurance Details fetched";
    $response['data'] = $data;
    print_r(json_encode($response));
}


?>
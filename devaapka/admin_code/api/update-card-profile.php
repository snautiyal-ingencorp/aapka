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


$user_id = $db->escapeString($_POST['user_id']);

$fileLink="";
if($_FILES['profile']['name']!=''){
    $url = "upload/profiles/";
    $target_dir = dirname(dirname(__FILE__)) . "/upload/profiles/";
    $temp = explode(".", $_FILES["profile"]["name"]);
    $newfilename = 'profile_'.round(microtime(true)) . "." . end($temp);
    $target_file = $target_dir . basename($newfilename);
    $fileLink = $url . basename($newfilename);
    move_uploaded_file($_FILES["profile"]["tmp_name"], $target_file);
}

$date=date('Y-m-d H:i:s');

$sql = "UPDATE users SET profile='$fileLink' WHERE id=$user_id";
$db->sql($sql);

$responseData=[];
$responseData['url']=DOMAIN_URL .$fileLink;

$response['success'] = true;
$response['message'] = "User profile updated successfully";
$response['data']=$responseData;

print_r(json_encode($response));

?>
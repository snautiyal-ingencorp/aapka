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


if ($_POST['member_id']=='') {
    $response['success'] = false;
    $response['message'] = "Member Id is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['user_id']=='') {
    $response['success'] = false;
    $response['message'] = "User Id is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['name']=='') {
    $response['success'] = false;
    $response['message'] = "Name is Empty";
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

$member_id=$db->escapeString($_POST['member_id']);
$user_id = $db->escapeString($_POST['user_id']);
$name = $db->escapeString($_POST['name']);
$relation = $db->escapeString($_POST['relation']);
$age = $db->escapeString($_POST['age']);
$diabetic = $db->escapeString($_POST['diabetic']);
$disease = $db->escapeString($_POST['disease']);

$date = date('Y-m-d H:i:s');

$sql = "SELECT * FROM health_cards WHERE id=$member_id";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);

if ($num != 0) {
    $sql="UPDATE health_cards SET health_cards.name='$name',health_cards.relation='$relation',health_cards.age='$age',health_cards.diabetic='$diabetic',health_cards.disease='$disease',health_cards.updated_at='$date' WHERE health_cards.id=$member_id";
    $db->sql($sql);
    
    $response['success'] = true;
    $response['message'] = "Health card member updated successfully";
    print_r(json_encode($response));
}else{
    $response['success'] = false;
    $response['message'] = "Selected relation already exist";
    print_r(json_encode($response));
}
?>
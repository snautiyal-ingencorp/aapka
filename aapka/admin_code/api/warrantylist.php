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
$fromId=$db->escapeString($_POST['from_id']);

$searchQuery="TRUE";

if($search!=""){
    $searchQuery="(warranties.product_name LIKE '%$search%' OR warranties.health_card_number LIKE '%$search%' OR warranties.customer_name LIKE '%$search%'  OR CONCAT('WA', LPAD(warranties.id, 6, '0')) LIKE '%$search%')";
}

if($fromId==0){
    $sql = "SELECT * FROM warranties WHERE warranties.user_id=$user_id AND $searchQuery ORDER BY warranties.created_at DESC LIMIT 10";
}else{
    $sql = "SELECT * FROM warranties WHERE warranties.user_id=$user_id AND $searchQuery AND warranties.id<$fromId ORDER BY warranties.created_at DESC LIMIT 10";
}


$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
if ($num >= 1) {
    
    foreach ($res as $row) {
        $temp['id'] = $row['id'];
        $temp['user_id'] = $row['user_id'];
        $temp['order_id']=$row['order_id'];
        $temp['product_name'] = $row['product_name'];
        $temp['health_card_number'] = $row['health_card_number'];
        $temp['customer_name'] = $row['customer_name'];
        $temp['customer_phone'] = $row['customer_phone'];
        $temp['date_of_purchase'] = $row['date_of_purchase'];
        $temp['address'] = $row['address'];
        $temp['status'] = $row['status'];
        $temp['created_at'] = $row['created_at'];
        $temp['updated_at'] = $row['updated_at'];
        $rows[] = $temp;
    }

    $response['success'] = true;
    $response['message'] = "Warranties listed Successfully";
    $response['data'] = $rows;
    print_r(json_encode($response));

}else{
    $response['success'] = false;
    $response['message'] = "No Warranties Found";
    print_r(json_encode($response));

}

?>
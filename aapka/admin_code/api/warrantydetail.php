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
if (empty($_POST['id'])) {
    $response['success'] = false;
    $response['message'] = "Id is Empty";
    print_r(json_encode($response));
    return false;
}
$id = $db->escapeString($_POST['id']);


$sql = "SELECT * FROM warranties WHERE warranties.id=$id ORDER BY warranties.id LIMIT 1";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
if ($num >= 1) {
    
    $temp=[];

    foreach ($res as $row) {
        $temp['id'] = $row['iid'];
        $temp['user_id'] = $row['user_id'];
        $temp['order_number']=$row['order_number'];
        $temp['product_name'] = $row['product_name'];
        $temp['health_card_number'] = $row['health_card_number'];
        $temp['customer_name'] = $row['customer_name'];
        $temp['customer_phone'] = $row['customer_phone'];
        $temp['date_of_purchase'] = $row['date_of_purchase'];
        $temp['address'] = $row['address'];
        $temp['status'] = $row['status'];
        $temp['created_at'] = $row['created_at'];
        $temp['updated_at'] = $row['updated_at'];
    }

    $response['success'] = true;
    $response['message'] = "Warranty data fetched Successfully";
    $response['data'] = $temp;
    print_r(json_encode($response));

}else{
    $response['success'] = false;
    $response['message'] = "No Warranty data Found";
    print_r(json_encode($response));

}

?>
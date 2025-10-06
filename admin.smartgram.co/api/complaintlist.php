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
$search = $db->escapeString($_POST['search']);


$sql = "SELECT * FROM complaints WHERE complaints.user_id=$user_id AND (complaints.order_number LIKE '%$search%' OR complaints.health_card_number LIKE '%$search%' OR complaints.customer_name LIKE '%$search%')";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
if ($num >= 1) {
    
    foreach ($res as $row) {
        $temp['id'] = $row['id'];
        $temp['user_id'] = $row['user_id'];
        $temp['order_number'] = $row['order_number'];
        $temp['health_card_number'] = $row['health_card_number'];
        $temp['product_name'] = $row['product_name'];
        $temp['customer_name'] = $row['customer_name'];
        $temp['customer_phone'] = $row['customer_phone'];
        $temp['address'] = $row['address'];
        $temp['date_of_purchase'] = $row['date_of_purchase'];
        $temp['complaint_details'] = $row['complaint_details'];
        $temp['status'] = $row['status'];
        $temp['status_at'] = $row['status_at'];
        $temp['created_at'] = $row['created_at'];
        $temp['updated_at'] = $row['updated_at'];
        $rows[] = $temp;
    }

    $response['success'] = true;
    $response['message'] = "Complaints listed Successfully";
    $response['data'] = $rows;
    print_r(json_encode($response));

}else{
    $response['success'] = false;
    $response['message'] = "No Complaints Found";
    print_r(json_encode($response));

}

?>
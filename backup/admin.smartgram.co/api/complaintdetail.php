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


$sql = "SELECT * FROM complaints WHERE complaints.id=$id ORDER BY complaints.id LIMIT 1";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
if ($num >= 1) {

    $temp=[];
    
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
    }

    $response['success'] = true;
    $response['message'] = "Complaints details fetched Successfully";
    $response['data'] = $temp;
    print_r(json_encode($response));

}else{
    $response['success'] = false;
    $response['message'] = "No Complaint details Found";
    print_r(json_encode($response));

}

?>
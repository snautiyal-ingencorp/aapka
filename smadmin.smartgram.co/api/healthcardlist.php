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


$sql = "SELECT * FROM `health_cards` WHERE  user_id = $user_id AND parent_id=-1 AND status='VERIFIED' AND (name LIKE '%$search%' OR mobile LIKE '%$search%' OR card_no LIKE '%$search%')";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
if ($num >= 1) {
    
    foreach ($res as $row) {
        $temp['id'] = $row['id'];
        $temp['user_id'] = $row['user_id'];
        $temp['card_no'] = $row['card_no'];
        $temp['name'] = $row['name'];
        $temp['mobile'] = $row['mobile'];
        $temp['email'] = $row['email'];
        $temp['address'] = $row['address'];
        $temp['coupon_code'] = $row['coupon_code'];
        $temp['total_charge'] = $row['total_charge'];
        $temp['paid_total'] = $row['paid_total'];
        $temp['status'] = $row['status'];
        $temp['created_at'] = $row['created_at'];
        $rows[] = $temp;
    }

    $response['success'] = true;
    $response['message'] = "Health Card listed Successfully";
    $response['data'] = $rows;
    print_r(json_encode($response));

}else{
    $response['success'] = false;
    $response['message'] = "No Health Cards Found";
    print_r(json_encode($response));

}

?>
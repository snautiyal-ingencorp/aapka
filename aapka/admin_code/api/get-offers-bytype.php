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


$date = date('Y-m-d H:i:s');
$today = date('Y-m-d');


if ($_POST['type']=='') {
    $response['success'] = false;
    $response['message'] = "Type is Empty";
    print_r(json_encode($response));
    return false;
}

$type = $db->escapeString($_POST['type']);


$sql = "SELECT * FROM coupons WHERE type='$type' AND expiry_date >= CURDATE()";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
if ($num >= 1) {
    foreach ($res as $row) {
        $temp['id'] = $row['id'];
        $temp['coupon_title'] = $row['coupon_title'];
        $temp['coupon_description'] = $row['coupon_description'];
        $temp['coupon_code'] = $row['coupon_code'];
        $temp['amount']=$row['amount'];
        $temp['type']=$row['type'];
        $temp['coupon_type']=$row['coupon_type'];
        $temp['expiry_date']=$row['expiry_date'];
        $temp['min_amount']=$row['min_amount'];
        $temp['created_at']=$row['created_at'];
        $rows[] = $temp;
        
    }

    $response['success'] = true;
    $response['message'] = "Coupons listed Successfully";
    $response['data'] = $rows;
    print_r(json_encode($response));

}else{
    $response['success'] = false;
    $response['message'] = "No coupons Found";
    print_r(json_encode($response));

}

?>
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

if (empty($_POST['order_number'])) {
    $response['success'] = false;
    $response['message'] = "Order Number is Empty";
    print_r(json_encode($response));
    return false;
}


$order_number = $db->escapeString($_POST['order_number']);

$order_number=str_replace("OD","",$order_number);

$order_number=ltrim($order_number,"0");

$sql = "SELECT * FROM orders WHERE id = '$order_number'";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);


if ($num>0) {
    $response['success'] = true;
    $response['message'] = "Order fetched successfully";
    $response['data']=$res[0];
    
}else{
    $response['success'] = false;
    $response['message'] = "Order doesn't exist";
}

print_r(json_encode($response));

?>
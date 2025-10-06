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

if (empty($_POST['product_id'])) {
    $response['success'] = false;
    $response['message'] = "Product ID is Empty";
    print_r(json_encode($response));
    return false;
}


$product_id = $db->escapeString($_POST['product_id']);

$sql="SELECT * FROM products";
$db->sql($sql);
$res=$db->getResult();

$domainUrl=DOMAIN_URL;

$sql = "SELECT *,CONCAT('$domainUrl',image) as image FROM product_images WHERE product_id = '$product_id'";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);


if ($num>0) {
    $response['success'] = true;
    $response['message'] = "Product Images fetched successfully";
    $response['data']=$res;
    
}else{
    $response['success'] = false;
    $response['message'] = "No images exist";
}

print_r(json_encode($response));

?>
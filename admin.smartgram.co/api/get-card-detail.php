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

if (empty($_POST['card_number'])) {
    $response['success'] = false;
    $response['message'] = "Card Number is Empty";
    print_r(json_encode($response));
    return false;
}


$card_number = $db->escapeString($_POST['card_number']);


$sql = "SELECT * FROM health_cards WHERE card_no ='$card_number'";

$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);


if ($num>0) {
    $response['success'] = true;
    $response['message'] = "Card Details fetched successfully";
    $response['data']=$res[0];
    
}else{
    $response['success'] = false;
    $response['message'] = "Card doesn't exist";
}

print_r(json_encode($response));

?>
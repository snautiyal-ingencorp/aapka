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

if (empty($_POST['pincode'])) {
    $response['success'] = false;
    $response['message'] = "Pincode is Empty";
    print_r(json_encode($response));
    return false;
}


$pin_code = $db->escapeString($_POST['pincode']);


$sql = "SELECT id,name,mobile FROM users WHERE pincode ='$pin_code' AND type='GRAM-MITRA'";

$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);


if ($num>0) {
    $response['success'] = true;
    $response['message'] = "Gram mitras fetched successfully";
    $response['data']=$res;
    
}else{
    $response['success'] = false;
    $response['message'] = "No Gram mitra found";
}

print_r(json_encode($response));

?>
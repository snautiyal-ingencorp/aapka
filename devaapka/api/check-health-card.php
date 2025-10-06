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

if (empty($_POST['mobile'])) {
    $response['success'] = false;
    $response['message'] = "Mobile number is Empty";
    print_r(json_encode($response));
    return false;
}


$mobile = $db->escapeString($_POST['mobile']);

$sql = "SELECT * FROM health_cards WHERE mobile = '$mobile'";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);


if ($num == 0) {
   $response['success'] = true;
    $response['message'] = "Health card doesn't exist";
    
}else{
    $response['success'] = false;
    $response['message'] = "Health card already exist";
    
    $card=$res[0];
    
    if (!empty($card['dob']) && $card['dob'] !== '0000-00-00' && $card['dob'] !== null) {
        $cdob = new DateTime($card['dob']);
        $now = new DateTime();
        $cage = $cdob->diff($now)->y;
        $card['age'] = $cage;
    }
    
    $response['data']=$card;
}

print_r(json_encode($response));

?>
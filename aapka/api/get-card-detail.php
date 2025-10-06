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


$sql = "SELECT health_cards.*,users.profile FROM health_cards LEFT JOIN users ON health_cards.card_no=users.mobile WHERE health_cards.card_no ='$card_number' AND health_cards.parent_id=-1";

$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);


if ($num>0) {
    $card=$res[0];
    
    if (!empty($card['dob']) && $card['dob'] !== '0000-00-00' && $card['dob'] !== null) {
        $cdob = new DateTime($card['dob']);
        $now = new DateTime();
        $cage = $cdob->diff($now)->y;
        $card['age'] = $cage;
    }
    
    $card['profile']=DOMAIN_URL .$card['profile'];
    $parentId=$card['id'];
    
    $sql="SELECT health_cards.*,users.profile FROM health_cards LEFT JOIN users ON health_cards.card_no=users.mobile WHERE health_cards.parent_id=$parentId";
    $db->sql($sql);
    $res=$db->getResult();
    
    $members=[];
    
    foreach($res as $row){
        if (!empty($row['dob']) && $row['dob'] !== '0000-00-00' && $row['dob'] !== null) {
            $cdob = new DateTime($row['dob']);
            $now = new DateTime();
            $cage = $cdob->diff($now)->y;
            $row['age'] = $cage;
        }
        $members[]=$row;
    }
    
    $card['members']=$members;
    
    $response['success'] = true;
    $response['message'] = "Card Details fetched successfully";
    $response['data']=$card;
    
}else{
    $response['success'] = false;
    $response['message'] = "Card doesn't exist";
}

print_r(json_encode($response));

?>
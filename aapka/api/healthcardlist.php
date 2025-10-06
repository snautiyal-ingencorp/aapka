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
$search = $db->escapeString($_POST['search'])??"";
$fromId=$db->escapeString($_POST['from_id']);

$searchQuery="TRUE";

if($search!=""){
    $searchQuery="(health_cards.name LIKE '%$search%' OR health_cards.mobile LIKE '%$search%' OR health_cards.card_no LIKE '%$search%')";
}

if($fromId==0){
    $sql = "SELECT health_cards.*,users.profile FROM `health_cards` LEFT JOIN users ON health_cards.card_no=users.mobile WHERE  health_cards.user_id = $user_id AND health_cards.parent_id=-1 AND $searchQuery ORDER BY health_cards.id DESC LIMIT 10";
}else{
    $sql = "SELECT health_cards.*,users.profile FROM `health_cards` LEFT JOIN users ON health_cards.card_no=users.mobile WHERE  health_cards.user_id = $user_id AND health_cards.parent_id=-1 AND $searchQuery AND health_cards.id<$fromId ORDER BY health_cards.id DESC LIMIT 10";
}

$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
if ($num >= 1) {
    
    foreach ($res as $row) {
        $row['profile']=DOMAIN_URL .$row['profile'];
        if (!empty($row['dob']) && $row['dob'] !== '0000-00-00' && $row['dob'] !== null) {
            $cdob = new DateTime($row['dob']);
            $now = new DateTime();
            $cage = $cdob->diff($now)->y;
            $row['age'] = $cage;
        }
        $rows[] = $row;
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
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
if (empty($_POST['member_id'])) {
    $response['success'] = false;
    $response['message'] = "Member Id is Empty";
    print_r(json_encode($response));
    return false;
}
$user_id = $db->escapeString($_POST['user_id']);
$member_id = $db->escapeString($_POST['member_id']);

$sql="SELECT health_cards.*,users.profile FROM `health_cards` LEFT JOIN users ON health_cards.card_no=users.mobile WHERE health_cards.user_id=$user_id AND health_cards.id=$member_id ORDER BY health_cards.id LIMIT 1";
$db->sql($sql);
$res=$db->getResult();
$num=$db->numRows($res);

$data=[];
if($num>=1){
    foreach($res as $row){
        $row['profile']=DOMAIN_URL .$row['profile'];
        $data=$row;
    }
}

$sql = "SELECT * FROM `health_cards` WHERE  health_cards.user_id = $user_id AND health_cards.parent_id=$member_id";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);

$rows=[];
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
        $temp['relation'] = $row['relation'];
        $temp['age'] = $row['age'];
        $temp['diabetic'] = $row['diabetic'];
        $temp['parent_id']=$row['parent_id'];
        $temp['disease'] = $row['disease'];
        $rows[] = $temp;
    }
}

$responseData=[];
$responseData['card_details']=$data;
$responseData['members']=$rows;

$response['success'] = true;
$response['message'] = "Health Card data fetched Successfully";
$response['data'] = $responseData;
print_r(json_encode($response));

?>
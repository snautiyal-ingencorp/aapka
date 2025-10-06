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


if($_POST['user_id']!=''){
$user_id = $db->escapeString($_POST['user_id']);

$sql="SELECT * FROM users WHERE id='$user_id'";
$db->sql($sql);
$res=$db->getResult();

$userRole="";
if($db->numRows($res)){
    foreach($res as $row){
        $userRole=$row['type'];
    }
}

    $sql = "SELECT * FROM slides WHERE (user_type='$userRole' OR user_type='ALL')";
}else{
    $sql = "SELECT * FROM slides";
}

$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
if ($num >= 1) {
    foreach ($res as $row) {
        $temp['id'] = $row['id'];
        $temp['name'] = $row['name'];
        $temp['image'] = DOMAIN_URL . $row['image'];
        $temp['status'] = $row['status'];
        $temp['type']=$row['type'];
        $temp['type_id']=$row['type_id'];
        $temp['type_content']=$row['type_content'];
        $rows[] = $temp;
        
    }

    $response['success'] = true;
    $response['message'] = "Slides listed Successfully";
    $response['data'] = $rows;
    print_r(json_encode($response));

}else{
    $response['success'] = false;
    $response['message'] = "No Slides Found";
    print_r(json_encode($response));

}

?>
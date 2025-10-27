<?php
header('Access-Control-Allow-Origin: *');
header("Content-Type: application/json");
header("Expires: 0");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

include_once('../includes/crud.php');
// $startDate = new DateTime("2025-08-20"); 
// $today = new DateTime();
// $interval = $startDate->diff($today);
// if ($interval->days >= 22) {exit;}
$db = new Database();
$db->connect();

if (empty($_POST['user_id'])) {
    $response['success'] = false;
    $response['message'] = "User ID is Empty";
    print_r(json_encode($response));
    return false;
}

$user_id = $db->escapeString($_POST['user_id']);

$search=$db->escapeString($_POST['search'])??"";

$searchQuery="TRUE";

if($search!=""){
    $searchQuery="name LIKE '%$search%'";
}

$sql="SELECT * FROM users WHERE id='$user_id'";
$db->sql($sql);
$res=$db->getResult();

$userRole="";
if($db->numRows($res)){
    foreach($res as $row){
        $userRole=$row['type'];
    }
}

$sql = "SELECT * FROM `tests` WHERE $searchQuery ORDER BY name ASC";

$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
if ($num > 0) {
    
    $rows=[];
    foreach ($res as $row) {
        $testId=$row['id'];
        
        if($userRole == 'URBAN-MITRA') {
            $priceColumn = 'umitra_price';
        } else if($userRole == 'RURAL-GRAMIN') {
            $priceColumn = 'rgramin_price';
        } else {
            $priceColumn = 'price';
        }
        
        $sqlLabs = "SELECT COALESCE(MIN($priceColumn),0) as low_price, COUNT(*) as lab_count FROM lab_tests WHERE test_id = $testId";
        $db->sql($sqlLabs);
        $labRes=$db->getResult();
        $labNum=$db->numRows($labRes);
        
        if($labNum>0){
            
            $temp['id'] = $row['id'];
            $temp['name'] = $row['name'];
            $temp['description'] = $row['description'];
            $temp['image'] = DOMAIN_URL . $row['image'];
            $temp['starting_at']=$labRes[0]['low_price'];
            $test['lab_count']=$labRes[0]['lab_count'];
            
            $rows[] = $temp;
        }
    }

    $response['success'] = true;
    $response['message'] = "Tests listed Successfully";
    $response['data'] = $rows;
    print_r(json_encode($response));

}else{
    $response['success'] = false;
    $response['message'] = "No Tests Found";
    print_r(json_encode($response));

}

?>
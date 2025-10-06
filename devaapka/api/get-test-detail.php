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

if (empty($_POST['test_id'])) {
    $response['success'] = false;
    $response['message'] = "Test Id is Empty";
    print_r(json_encode($response));
    return false;
}

$test_id=$db->escapeString($_POST['test_id']);

$sql = "SELECT * FROM `tests` WHERE id=$test_id";

$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
if ($num > 0) {
    
    $rows=[];
    foreach ($res as $row) {
        $testId=$row['id'];
        
        $sqlLabs="SELECT COALESCE(MIN(price),0) as low_price,COUNT(*) as lab_count FROM lab_tests WHERE test_id=$testId";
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
            
            $rows = $temp;
        }
    }

    $response['success'] = true;
    $response['message'] = "Tests details fetched Successfully";
    $response['data'] = $rows;
    print_r(json_encode($response));

}else{
    $response['success'] = false;
    $response['message'] = "No Tests Found";
    print_r(json_encode($response));

}

?>
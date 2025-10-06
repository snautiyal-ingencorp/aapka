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
    $response['message'] = "User ID is Empty";
    print_r(json_encode($response));
    return false;
}

if (empty($_POST['test_id'])) {
    $response['success'] = false;
    $response['message'] = "Test ID is Empty";
    print_r(json_encode($response));
    return false;
}




$test_id = $db->escapeString($_POST['test_id']);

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

$sql = "SELECT labs.*,lab_tests.price,lab_tests.umitra_price,lab_tests.rgramin_price,lab_tests.mrp FROM `lab_tests` LEFT JOIN labs ON lab_tests.lab_id=labs.id WHERE lab_tests.test_id=$test_id";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
if ($num > 0) {
    
    $rows=[];
    foreach ($res as $row) {
        $temp['id'] = $row['id'];
        $temp['name'] = $row['name'];
        $temp['address'] = $row['address'];
        $temp['description']=$row['description'];
        $temp['mobile'] = $row['mobile'];
        $temp['image'] = DOMAIN_URL . $row['image'];
        $temp['mrp']=$row['mrp'];
        
        if($userRole=='URBAN-MITRA'){
            $temp['price'] = $row['umitra_price'];
        }else if($userRole=='RURAL-GRAMIN'){
            $temp['price'] = $row['rgramin_price'];
        }else{
            $temp['price'] = $row['price'];
        }

        $rows[] = $temp;

    }

    $response['success'] = true;
    $response['message'] = "Labs listed Successfully";
    $response['data'] = $rows;
    print_r(json_encode($response));

}else{
    $response['success'] = false;
    $response['message'] = "No Labs Found";
    print_r(json_encode($response));

}

?>
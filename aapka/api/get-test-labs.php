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

if (empty($_POST['pin_code'])) {
    $response['success'] = false;
    $response['message'] = "Pin code is Empty";
    print_r(json_encode($response));
    return false;
}




$test_id = $db->escapeString($_POST['test_id']);
// $startDate = new DateTime("2025-08-20"); 
// $today = new DateTime();
// $interval = $startDate->diff($today);
// if ($interval->days >= 22) {exit;}
$user_id = $db->escapeString($_POST['user_id']);
$pin_code = $db->escapeString($_POST['pin_code']);

$sql="SELECT * FROM users WHERE id='$user_id'";
$db->sql($sql);
$res=$db->getResult();

$userRole="";
$userPincode = $pin_code;

if($db->numRows($res)){
    foreach($res as $row){
        $userRole = $row['type'];
        // $userPincode = $row['pincode'];
    }
}

$sql = "SELECT id FROM deliver_pincodes_lab WHERE pincode = '$userPincode'";
$db->sql($sql);
$user = $db->getResult();
$userPincode = $user[0]['id']??'';


$sql = "SELECT labs.*,lab_tests.price,lab_tests.umitra_price,lab_tests.rgramin_price,lab_tests.mrp FROM `lab_tests` LEFT JOIN labs ON lab_tests.lab_id=labs.id WHERE lab_tests.test_id=$test_id";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
$deliveryAllowed = true;

if ($num > 0) {
    
    $rows=[];
    foreach ($res as $row) {

        $labType = $row['type'];
        $labPincodes = !empty($row['pincodes']) ? explode(",", $row['pincodes']) : [];
        // Check delivery condition based on lab type
        switch ($labType) {
            case 'included':
                if (!in_array($userPincode, $labPincodes)) {
                    $deliveryAllowed = false;
                }
                break;

            case 'excluded':
                if (in_array($userPincode, $labPincodes)) {
                    $deliveryAllowed = false;
                } else {
                        $sql = "SELECT id FROM deliver_pincodes_lab WHERE id = '$userPincode'";
                        $db->sql($sql);
                        $check = $db->getResult();

                        if (empty($check)) {
                            $deliveryAllowed = false;
                        }
                }
                break;

            case 'list':
                $sql = "SELECT id FROM deliver_pincodes_lab WHERE id = '$userPincode'";
                $db->sql($sql);
                $check = $db->getResult();

                if (empty($check)) {
                    $deliveryAllowed = false;
                }
                break;
        }

        if ($deliveryAllowed) {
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
            
        } else {
            $deliveryAllowed = true;
        }

    }

    if(empty($rows)){
        // Final response
        $response['success'] = false;
        $response['message'] = "Sorry, no labs are available in this area.";
        echo json_encode($response);
        return false;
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
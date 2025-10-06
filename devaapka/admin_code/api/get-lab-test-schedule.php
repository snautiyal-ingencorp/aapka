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

if ($_POST['lab_id']=='') {
    $response['success'] = false;
    $response['message'] = "Lab Id is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['test_id']=='') {
    $response['success'] = false;
    $response['message'] = "Test ID is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['date']=='') {
    $response['success'] = false;
    $response['message'] = "Date is Empty";
    print_r(json_encode($response));
    return false;
}


$lab_id = $db->escapeString($_POST['lab_id']);
$test_id = $db->escapeString($_POST['test_id']);
$date = $db->escapeString($_POST['date']);
$dayOfWeek = date('l', strtotime($date));


$sql = "SELECT * FROM lab_test_timeslots WHERE lab_id=$lab_id AND (test_id=-1 OR test_id=$test_id) AND (date='$date' OR (`week_days` IS NOT NULL AND FIND_IN_SET('$dayOfWeek', `week_days`) > 0) OR ((`week_days` IS NULL OR `week_days`='') AND (date IS NULL OR date=''))) AND is_active=1 ORDER BY start_time ASC";
$db->sql($sql);
$res = $db->getResult();

    if($db->numRows($res)>0){
        
        date_default_timezone_set('Asia/Kolkata'); // Set your timezone
        $currentDate = date('Y-m-d');
        $currentTime = date('H:i:s');
        
        $responseData=[];
        foreach($res as $row){
            $rowDate = $row['date'];
            $rowTime = $row['start_time'];
            if ($date > $currentDate || ($date == $currentDate && $rowTime >= $currentTime)) {
                $responseData[]=$row;
            }
        }
        
        $response['success'] = true;
        $response['message'] = "Timeslot fetched successfully";
        $response['data']=$responseData;
        print_r(json_encode($response));
    }else{
        $response['success'] = true;
        $response['message'] = "No timeslots found";
        print_r(json_encode($response));
    }
        
    

?>


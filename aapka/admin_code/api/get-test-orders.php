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


$user_id = $db->escapeString($_POST['user_id']);
$search = $db->escapeString($_POST['search'])??"";
$fromId = $db->escapeString($_POST['from_id']);

$searchQuery="TRUE";

if($search!=""){
    $searchQuery="(tests.name LIKE '%$search%' OR labs.name LIKE '%$search%' OR CONCAT('LTB', LPAD(test_bookings.id, 6, '0')) LIKE '%$search%')";
}

if($fromId==0){
    $sql = "SELECT test_bookings.*,labs.name as lab_name,labs.address as lab_address,labs.mobile as lab_mobile,labs.image,tests.name as test_name FROM test_bookings LEFT JOIN labs ON test_bookings.lab_id=labs.id LEFT JOIN tests ON test_bookings.test_id=tests.id WHERE test_bookings.user_id=$user_id AND test_bookings.status!='Pending' AND $searchQuery ORDER BY test_bookings.created_at DESC LIMIT 10";
}else{
    $sql = "SELECT test_bookings.*,labs.name as lab_name,labs.address as lab_address,labs.mobile as lab_mobile,labs.image,tests.name as test_name FROM test_bookings LEFT JOIN labs ON test_bookings.lab_id=labs.id LEFT JOIN tests ON test_bookings.test_id=tests.id WHERE test_bookings.user_id=$user_id AND test_bookings.status!='Pending' AND $searchQuery AND test_bookings.id<$fromId ORDER BY test_bookings.created_at DESC LIMIT 10";
}


$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
if ($num > 0) {
    
    $rows=[];
    foreach ($res as $row) {
        $testBookingId=$row['id'];
        
        $temp['id'] = $row['id'];
        $temp['lab_id']=$row['lab_id'];
        $temp['lab_name']=$row['lab_name'];
        $temp['lab_mobile']=$row['lab_mobile'];
        $temp['lab_address']=$row['lab_address'];
        $temp['image']=DOMAIN_URL.$row['image'];
        $temp['test_id']=$row['test_id'];
        $temp['test_name']=$row['test_name'];
        $temp['user_id'] = $row['user_id'];
        $temp['name']=$row['name'];
        $temp['age']=$row['age'];
        $temp['address']=$row['address'];
        $temp['mobile']=$row['mobile'];
        $temp['date']=$row['date'];
        $temp['time']=$row['time'];
        $temp['paid_total']=$row['total_price']-$row['discount'];
        
        if($row['report_file']!=null&&$row['report_file']!=''){
            $temp['report_file'] =DOMAIN_URL . $row['report_file'];
        }else{
            $temp['report_file']='';
        }
        
        $temp['status']=$row['status'];
        $temp['created_at']=$row['created_at'];
        
        $sql="SELECT * FROM bill_summary WHERE summary_type='test_booking' AND type_id=$testBookingId";
        $db->sql($sql);
        $bes=$db->getResult();
        
        $billSummary=[];
        
        foreach($bes as $brow){
            $billSummary[]=$brow;
        }
        
        $temp['bill_summary']=$billSummary;

        $rows[] = $temp;

    }

    $response['success'] = true;
    $response['message'] = "Test Bookings listed Successfully";
    $response['data'] = $rows;
    print_r(json_encode($response));

}else{
    $response['success'] = false;
    $response['message'] = "No Test Bookings Found";
    print_r(json_encode($response));

}

?>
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


    if ($_POST['user_id']=='') {
        $response['success'] = false;
        $response['message'] = "User Id is Empty";
        print_r(json_encode($response));
        return false;
    }

    if ($_POST['hospital_id']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Hospital Id is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['package_id']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Package Id is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['name']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Name is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['age']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Age is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['address']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Address is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['mobile']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Mobile is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['date']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Date is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['time']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Time is Empty";
        print_r(json_encode($response));
        return false;
    }
    
    if ($_POST['end_time']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "End Time is Empty";
        print_r(json_encode($response));
        return false;
    }
 
    
    $hospital_id = $db->escapeString($_POST['hospital_id']);
    $package_id = $db->escapeString($_POST['package_id']);
    $user_id = $db->escapeString($_POST['user_id']);
    $name = $db->escapeString($_POST['name']);
    $age = $db->escapeString($_POST['age']);
    $address = $db->escapeString($_POST['address']);
    $mobile = $db->escapeString($_POST['mobile']);
    $date = $db->escapeString($_POST['date']);
    $time = $db->escapeString($_POST['time']);
    $endTime = $db->escapeString($_POST['end_time']);
    

    $today=date('Y-m-d');
    
    
    $sql = "SELECT * FROM hospital_packages WHERE id=$package_id AND hospital_id=$hospital_id";
    $db->sql($sql);
    $res = $db->getResult();
    $num = $db->numRows($res);


    $mrpTotal=0;
    $orderTotal=0;
    foreach($res as $row){
        $mrpTotal=$row['package_mrp'];
        $orderTotal=$row['package_price'];
    }
    
    
    $mrpTotal=round($mrpTotal,2);
    $orderTotal=round($orderTotal,2);

    $now=date('Y-m-d H:i:s');

    
    $sql = "INSERT INTO hospital_package_bookings(`hospital_id`,`package_id`,`user_id`,`name`,`age`,`address`,`mobile`,`date`,`time`,`end_time`,`total_price`,`discount`,`token_amount`,`due_total`,`status`,`method`,`txn_id`,`created_at`)VALUES('$hospital_id','$package_id','$user_id','$name','$age','$address','$mobile','$date','$time','$endTime','$orderTotal','0','0','$orderTotal','Booked','Offline','-1','$now')";
    $db->sql($sql);
    $res = $db->getResult();
    
    $testBookingId=$db->getLastInsertedId();
    
    
    $billSummary=[];
    
        $subTotalData=[];
        $subTotalData['title']="Package MRP";
        $subTotalData['amount']=$mrpTotal;
        $subTotalData['type']="+";
        $subTotalData['is_free']=0;
        
        $billSummary[]=$subTotalData;
        
        if($mrpTotal-$orderTotal>0){
            $productDiscountData=[];
            $productDiscountData['title']="Hospital discount";
            $productDiscountData['amount']=$mrpTotal-$orderTotal;
            $productDiscountData['type']="-";
            $productDiscountData['is_free']=0;
            
            $billSummary[]=$productDiscountData;
        }
        
        
        foreach($billSummary as $bs){
            $bsTitle=$bs['title'];
            $bsAmount=$bs['amount'];
            $bsType=$bs['type'];
            $bsIsFree=$bs['is_free'];
            $sql="INSERT INTO bill_summary(`summary_type`,`type_id`,`title`,`amount`,`type`,`is_free`)VALUES('hospital_package','$testBookingId','$bsTitle','$bsAmount','$bsType','$bsIsFree')";
            
            $db->sql($sql);
        }
    
    
    $responseData['booking_id']=$testBookingId;
    $responseData['hospital_id']=$hospital_id;
    $responseData['package_id']=$package_id;
    
    
    $response['success'] = true;
    $response['message'] = "Hospital package booked successfully";
    $response['data']=$responseData;
    print_r(json_encode($response));
    
?>
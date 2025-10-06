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
    
    $date=date('Y-m-d');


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
        
    if ($_POST['doctor_id']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Doctor Id is Empty";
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
    if ($_POST['mobile']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Mobile is Empty";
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
    if ($_POST['problem']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Problem is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['history']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "History is Empty";
        print_r(json_encode($response));
        return false;
    }
    
    if ($_POST['appointment_date']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Appointment date is Empty";
        print_r(json_encode($response));
        return false;
    }
    
    if ($_POST['appointment_time']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Appointment time is Empty";
        print_r(json_encode($response));
        return false;
    }
    
    if ($_POST['end_time']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "End time is Empty";
        print_r(json_encode($response));
        return false;
    }
    
     
    if ($_POST['need_ambulance']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Need ambulance is Empty";
        print_r(json_encode($response));
        return false;
    }
    
    
    
    $user_id = $db->escapeString($_POST['user_id']);
    $hospital_id = $db->escapeString($_POST['hospital_id']);
    $user_id = $db->escapeString($_POST['user_id']);
    $doctor_id = $db->escapeString($_POST['doctor_id']);
    $name = $db->escapeString($_POST['name']);
    $age = $db->escapeString($_POST['age']);
    $problem = $db->escapeString($_POST['problem']);
    $mobile = $db->escapeString($_POST['mobile']);
    $history = $db->escapeString($_POST['history']);
    $appointment_date = $db->escapeString($_POST['appointment_date']);
    $appointment_time = $db->escapeString($_POST['appointment_time']);
    $end_time=$db->escapeString($_POST['end_time']);
    $need_ambulance = $db->escapeString($_POST['need_ambulance']);





    $fileLink="";
    if($_POST['appointment_file']['name']!=''){
        $url = "upload/hospitalappointments/";
        $target_dir = dirname(dirname(__FILE__)) . "/upload/hospitalappointments/";
        $temp = explode(".", $_FILES["appointment_file"]["name"]);
        $newfilename = 'appointment_'.round(microtime(true)) . "." . end($temp);
        $target_file = $target_dir . basename($newfilename);
        $fileLink = $url . basename($newfilename);
        move_uploaded_file($_FILES["appointment_file"]["tmp_name"], $target_file);
    }
    
    $now=date('Y-m-d H:i:s');
    $today=date('Y-m-d');
    

    $sql = "SELECT * FROM hospital_doctors WHERE id=$doctor_id AND hospital_id=$hospital_id";
    $db->sql($sql);
    $res = $db->getResult();
    $num = $db->numRows($res);
    if($num>=1){
        
    
        $mrpTotal=0;
        $orderTotal=0;
        foreach($res as $row){
            $mrpTotal=$row['doctor_mrp'];
            $orderTotal=$row['doctor_fee'];
        }
        
        
        $mrpTotal=round($mrpTotal,2);
        $orderTotal=round($orderTotal,2); 


        $sql = "INSERT INTO hospital_doctor_bookings(`hospital_id`,`user_id`,`doctor_id`,`name`,`age`,`problem`,`history`,`appointment_date`,`appointment_time`,`end_time`,`mobile`,`document`,`need_ambulance`,`fee`,`coupon`,`total`,`token_amount`,`due_total`,`method`,`status`,`txn_id`,`created_at`)VALUES('$hospital_id','$user_id','$doctor_id','$name','$age','$problem','$history','$appointment_date','$appointment_time','$end_time','$mobile','$fileLink','$need_ambulance','$mrpTotal','0','$orderTotal','0','$orderTotal','Offline','Booked','-1','$now')";
        $db->sql($sql);
        
        $res = $db->getResult();
        
        $appointmentId=$db->getLastInsertedId();
        
        
        $billSummary=[];
    
        $subTotalData=[];
        $subTotalData['title']="Appointment Fee";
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
            $sql="INSERT INTO bill_summary(`summary_type`,`type_id`,`title`,`amount`,`type`,`is_free`)VALUES('hospital_appointment','$appointmentId','$bsTitle','$bsAmount','$bsType','$bsIsFree')";
            
            $db->sql($sql);
        }
        
        
        $responseData=[];
        $responseData['hospital_id']=$hospital_id;
        $responseData['doctor_id']=$doctor_id;
        $responseData['appointment_id']=$appointmentId;
    
        $response['success'] = true;
        $response['message'] = "Hospital appointment booked successfully";
        $response['data']=$responseData;
        print_r(json_encode($response));
    }else{
        $response['success'] = false;
        $response['message'] = "Hospital docotor profile doesn't exist";
        print_r(json_encode($response));
    }


?>
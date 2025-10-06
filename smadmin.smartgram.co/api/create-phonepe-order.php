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
if ($_POST['amount']=='') {
    $response['success'] = false;
    $response['message'] = "Amount is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['order_type']=='') {
    $response['success'] = false;
    $response['message'] = "Order Type is Empty";
    print_r(json_encode($response));
    return false;
}


$user_id = $db->escapeString($_POST['user_id']);
$amount = $db->escapeString($_POST['amount']);
$orderType = $db->escapeString($_POST['order_type']);

$date=date('Y-m-d');

$normalisedAmount=(int)((double)$amount*100);

$merchantTxnId="TXN".$user_id.strval((int)(microtime(true)*1000));

$sql = "INSERT INTO wallet_transactions(`user_id`,`date`,`amount`,`type`,`txn_id`,`status`)VALUES('$user_id','$date','$amount','$orderType','$merchantTxnId','PENDING')";
$db->sql($sql);

$txnId=$db->getLastInsertedId();

$apiEndPoint="/pg/v1/pay";

$callback="https://admin.smartgram.co/api/phonepe-callback.php";

$sql="SELECT * FROM settings";
$db->sql($sql);
$res=$db->getResult();

$mid=$res[0]['phonepe_mid'];
$key=$res[0]['phonepe_key'];
$index=$res[0]['phonepe_index'];

$sql="SELECT * FROM users WHERE id=$user_id";
$db->sql($sql);
$res=$db->getResult();

$mobileNumber=$res[0]['mobile'];

$phonepeParams=['merchantId'=>$mid,'merchantTransactionId'=>$merchantTxnId,'merchantUserId'=>$user_id,'amount'=>$normalisedAmount,'callbackUrl'=>$callback,'mobileNumber'=>$mobileNumber,'paymentInstrument'=>['type'=>'PAY_PAGE']];

$base64=base64_encode(json_encode($phonepeParams));

$checksum=hash('sha256',$base64.$apiEndPoint.$key).'###'.$index;


$responseData=[];
$responseData['user_id']=$user_id;
$responseData['txn_id']=$txnId;
$responseData['merchant_txn_id']=$merchantTxnId;
$responseData['amount']=$amount;
$responseData['order_type']=$orderType;
$responseData['base64']=$base64;
$responseData['checksum']=$checksum;
$responseData['api_endpoint']=$apiEndPoint;


if($orderType=='health_card'){
    //its health card
    
    if ($_POST['card_no']=='') {
        $response['success'] = false;
        $response['message'] = "Card No is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['name']=='') {
        $response['success'] = false;
        $response['message'] = "Name is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['mobile']=='') {
        $response['success'] = false;
        $response['message'] = "Mobile is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['email']=='') {
        $response['success'] = false;
        $response['message'] = "Email is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['address']=='') {
        $response['success'] = false;
        $response['message'] = "Address is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['total_charge']=='') {
        $response['success'] = false;
        $response['message'] = "Total Charge is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['paid_total']=='') {
        $response['success'] = false;
        $response['message'] = "Paid Total is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['age']=='') {
        $response['success'] = false;
        $response['message'] = "Age is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['diabetic']=='') {
        $response['success'] = false;
        $response['message'] = "Diabetic is Empty";
        print_r(json_encode($response));
        return false;
    }
    
    
    $user_id = $db->escapeString($_POST['user_id']);
    $card_no = $db->escapeString($_POST['card_no']);
    $name = $db->escapeString($_POST['name']);
    $mobile = $db->escapeString($_POST['mobile']);
    $email = $db->escapeString($_POST['email']);
    $address = $db->escapeString($_POST['address']);
    $coupon_code = $db->escapeString($_POST['coupon_code']);
    $total_charge = $db->escapeString($_POST['total_charge']);
    $paid_total = $db->escapeString($_POST['paid_total']);
    $age = $db->escapeString($_POST['age']);
    $diabetic = $db->escapeString($_POST['diabetic']);
    $disease = $db->escapeString($_POST['disease']);
    $type=$db->escapeString($_POST['type'])??'';
    
    $sql="SELECT * FROM health_cards WHERE health_cards.mobile=$mobile ORDER BY health_cards.mobile LIMIT 1";
    $db->sql($sql);
    $res=$db->getResult();
    $num = $db->numRows($res);
    
    $date = date('Y-m-d H:i:s');
    
    if($type==''){
        if($num==0){
            $response['success'] = false;
            $response['message'] = "Mobile not verified";
            print_r(json_encode($response));
            return false;
        }else{
            foreach($res as $row){
                if($row['status']=='VERIFIED'){
                    $response['success'] = false;
                    $response['message'] = "Customer mobile already in use.";
                    print_r(json_encode($response));
                    return false;
                }else{
                    $sql="UPDATE health_cards SET health_cards.user_id='$user_id',health_cards.card_no='$card_no',health_cards.name='$name',health_cards.mobile='$mobile',health_cards.email='$email',health_cards.address='$address',health_cards.coupon_code='$coupon_code',health_cards.total_charge='$total_charge',health_cards.paid_total='$paid_total',health_cards.age='$age',health_cards.diabetic='$diabetic',health_cards.disease='$disease',health_cards.updated_at='$date',health_cards.status='PENDING',health_cards.method='UPI',health_cards.txn_id='$txnId' WHERE health_cards.mobile=$mobile";
                    $db->sql($sql);
                    
                    $sql="SELECT * FROM health_cards WHERE health_cards.mobile=$mobile ORDER BY health_cards.mobile LIMIT 1";
                    $db->sql($sql);
                    $res=$db->getResult();
                }
            }
        }
    }else{
        if($num!=0){
            $response['success'] = false;
            $response['message'] = "Health card already exist";
            print_r(json_encode($response));
            return false;
        }else{
            $sql = "INSERT INTO health_cards (`user_id`,`card_no`,`name`,`mobile`,`otp`,`email`,`address`,`parent_id`,`coupon_code`,`total_charge`,`paid_total`,`status`,`relation`,`age`,`diabetic`,`disease`,`method`,`txn_id`,`created_at`,`updated_at`)VALUES('$user_id','$mobile','$name','$mobile','0000','$email','$address','-1','','0','0','PENDING','','0','0','','UPI','$txnId','$date','$date')";
            $db->sql($sql);
            
            $sql="SELECT * FROM health_cards WHERE health_cards.mobile=$mobile ORDER BY health_cards.mobile LIMIT 1";
            $db->sql($sql);
            $res=$db->getResult();
        }
    }
    
}else if($orderType=='order'){
    //its order
   
    if ($_POST['method']=='') {
        $response['success'] = false;
        $response['message'] = "Method  is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['delivery_charges']=='') {
        $response['success'] = false;
        $response['message'] = "Delivery charges  is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['address']=='') {
        $response['success'] = false;
        $response['message'] = "Address  is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['mobile']=='') {
        $response['success'] = false;
        $response['message'] = "Mobile  is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['grand_total']=='') {
        $response['success'] = false;
        $response['message'] = "Grand Total  is Empty";
        print_r(json_encode($response));
        return false;
    }
    $user_id = $db->escapeString($_POST['user_id']);
    $method = $db->escapeString($_POST['method']);
    $discount=$db->escapeString($_POST['discount'])??"0.00";
    $delivery_charges = $db->escapeString($_POST['delivery_charges']);
    $address = $db->escapeString($_POST['address']);
    $mobile = $db->escapeString($_POST['mobile']);
    $grand_total = $db->escapeString($_POST['grand_total']);
    $date = date('Y-m-d');
    
    $sql = "SELECT * FROM users WHERE id='$user_id'";
    $db->sql($sql);
    $res = $db->getResult();
    
    $userRole=$res[0]['type'];
    
    $sql = "SELECT *,cart.id AS id  FROM cart,products WHERE cart.product_id=products.id AND cart.user_id='$user_id'";
    $db->sql($sql);
    $res = $db->getResult();
    $num = $db->numRows($res);
    if($num>=1){
        
        $count=0;
        $orderTotal=0;
        $gstTotal=0;
        foreach($res as $row){
            $count++;
            
            if($userRole=='URBAN-MITRA'){
                $total = $row['umitra_price']*$row['quantity'];
            }else if($userRole=='RURAL-GRAMIN'){
                $total = $row['rgramin_price']*$row['quantity'];
            }else{
                $total = $row['price']*$row['quantity'];
            }
            
            if($row['gst']!=0){
                $gstTotal+=round($total-($total*100/(float)(100.00+$row['gst'])),2);
            }
            $orderTotal+=$total;
        }
        
        $orderTotal=$orderTotal-$gstTotal;
        
        $sql = "INSERT INTO orders (`user_id`,`product_id`,`method`,`total`,`quantity`,`address`,`mobile`,`delivery_charges`,`status`,`order_date`,`discount`,`gst_total`,`txn_id`)VALUES('$user_id','-1','$method','$orderTotal','$count','$address','$mobile','$delivery_charges','Pending','$date','$discount','$gstTotal','$txnId')";
            $db->sql($sql);
            
            $orderId=$db->getLastInsertedId();
            
        foreach ($res as $row) {
            $id = $row['id'];
            $product_id = $row['product_id'];
            $mrp=$row['mrp'];
            
            if($userRole=='URBAN-MITRA'){
                $price = $row['umitra_price'];
            }else if($userRole=='RURAL-GRAMIN'){
                $price = $row['rgramin_price'];
            }else{
                $price = $row['price'];
            }
            
            $itemTotal=$price*$row['quantity'];
            $quantity = $row['quantity'];
            
            $gst=$row['gst'];
            if($gst!=0)
                $gstAmount=round($itemTotal-($itemTotal*100/(float)(100.00+$row['gst'])),2);
            else $gstAmount=0;
                
            $itemTotal=$itemTotal-$gstAmount;
    
            $sql = "INSERT INTO order_items (`order_id`,`product_id`,`quantity`,`mrp`,`price`,`total`,`gst`,`gst_amount`)VALUES('$orderId','$product_id','$quantity','$mrp','$price','$itemTotal','$gst','$gstAmount')";
            $db->sql($sql);
        }
    }
    
}else if($orderType=='appointment'){
    //its appointment

    if ($_POST['doctor_id']=='') {
        $response['success'] = false;
        $response['message'] = "Doctor Id is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['name']=='') {
        $response['success'] = false;
        $response['message'] = "Name is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['mobile']=='') {
        $response['success'] = false;
        $response['message'] = "Mobile is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['age']=='') {
        $response['success'] = false;
        $response['message'] = "Age is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['disease']=='') {
        $response['success'] = false;
        $response['message'] = "Disease is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['place']=='') {
        $response['success'] = false;
        $response['message'] = "Place is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['history']=='') {
        $response['success'] = false;
        $response['message'] = "History is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['description']=='') {
        $response['success'] = false;
        $response['message'] = "Description is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['fee']=='') {
        $response['success'] = false;
        $response['message'] = "Fee is Empty";
        print_r(json_encode($response));
        return false;
    }
    
    if ($_POST['total_amount']=='') {
        $response['success'] = false;
        $response['message'] = "Total Amount is Empty";
        print_r(json_encode($response));
        return false;
    }
    
    $user_id = $db->escapeString($_POST['user_id']);
    $doctor_id = $db->escapeString($_POST['doctor_id']);
    $name = $db->escapeString($_POST['name']);
    $age = $db->escapeString($_POST['age']);
    $disease = $db->escapeString($_POST['disease']);
    $mobile = $db->escapeString($_POST['mobile']);
    $place = $db->escapeString($_POST['place']);
    $history = $db->escapeString($_POST['history']);
    $description = $db->escapeString($_POST['description']);
    $appointment_date = $db->escapeString($_POST['appointment_date']);
    $appointment_time = $db->escapeString($_POST['appointment_time']);
    $fee = $db->escapeString($_POST['fee']);
    $coupon_amount = $db->escapeString($_POST['coupon_amount']);
    $total_amount = $db->escapeString($_POST['total_amount']);
    
    $timeslot_id=-1;
    
    $fileLink="";
    if($_POST['appointment_file']['name']!=''){
        $url = "upload/appointments/";
        $target_dir = dirname(dirname(__FILE__)) . "/upload/appointments/";
        $temp = explode(".", $_FILES["appointment_file"]["name"]);
        $newfilename = 'appointment_'.round(microtime(true)) . "." . end($temp);
        $target_file = $target_dir . basename($newfilename);
        $fileLink = $url . basename($newfilename);
        move_uploaded_file($_FILES["appointment_file"]["tmp_name"], $target_file);
    }
    
    $sql = "INSERT INTO appointments(`user_id`,`doctor_id`,`timeslot_id`,`name`,`age`,`disease`,`place`,`history`,`description`,`appointment_date`,`appointment_time`,`mobile`,`fee`,`coupon_amount`,`total`,`file_link`,`method`,`status`,`txn_id`)VALUES('$user_id','$doctor_id','$timeslot_id','$name','$age','$disease','$place','$history','$description','$appointment_date','$appointment_time','$mobile','$fee','$coupon_amount','$total_amount','$fileLink','UPI','Pending','$txnId')";
    $db->sql($sql);
    $res = $db->getResult();
    
}else if($orderType=='lab_test'){
    //its lab test
    if ($_POST['lab_id']=='') {
        $response['success'] = false;
        $response['message'] = "Lab Id is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['test_id']=='') {
        $response['success'] = false;
        $response['message'] = "Test Id is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['name']=='') {
        $response['success'] = false;
        $response['message'] = "Name is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['age']=='') {
        $response['success'] = false;
        $response['message'] = "Age is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['address']=='') {
        $response['success'] = false;
        $response['message'] = "Address is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['mobile']=='') {
        $response['success'] = false;
        $response['message'] = "Mobile is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['date']=='') {
        $response['success'] = false;
        $response['message'] = "Date is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['time']=='') {
        $response['success'] = false;
        $response['message'] = "Time is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['total_price']=='') {
        $response['success'] = false;
        $response['message'] = "Total Price is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['discount']=='') {
        $response['success'] = false;
        $response['message'] = "Discount is Empty";
        print_r(json_encode($response));
        return false;
    }
    
    $lab_id = $db->escapeString($_POST['lab_id']);
    $test_id = $db->escapeString($_POST['test_id']);
    $user_id = $db->escapeString($_POST['user_id']);
    $name = $db->escapeString($_POST['name']);
    $age = $db->escapeString($_POST['age']);
    $address = $db->escapeString($_POST['address']);
    $mobile = $db->escapeString($_POST['mobile']);
    $date = $db->escapeString($_POST['date']);
    $time = $db->escapeString($_POST['time']);
    $total_price = $db->escapeString($_POST['total_price']);
    $discount = $db->escapeString($_POST['discount']);
    
    $now=date('Y-m-d H:i:s');
    
    $sql = "INSERT INTO test_bookings(`lab_id`,`test_id`,`user_id`,`name`,`age`,`address`,`mobile`,`date`,`time`,`total_price`,`discount`,`status`,`method`,`txn_id`,`created_at`,`updated_at`)VALUES('$lab_id','$test_id','$user_id','$name','$age','$address','$mobile','$date','$time','$total_price','$discount','Pending','UPI','$txnId','$now','$now')";
    $db->sql($sql);
    $res = $db->getResult();
}

$response['success'] = true;
$response['message'] = "Phonepe Order created Successfully";
$response['data']=$responseData;
print_r(json_encode($response));

?>
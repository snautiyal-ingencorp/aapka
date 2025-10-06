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
if ($_POST['coupon_id']=='') {
    $response['success'] = false;
    $response['message'] = "Coupon Id is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['method']=='') {
    $response['success'] = false;
    $response['message'] = "Method is Empty";
    print_r(json_encode($response));
    return false;
}


$user_id = $db->escapeString($_POST['user_id']);
$amount = $db->escapeString($_POST['amount']);
$orderType = $db->escapeString($_POST['order_type']);
$coupon_id = $db->escapeString($_POST['coupon_id']);
$method = $db->escapeString($_POST['method']);

$date=date('Y-m-d');

$sql="SELECT * FROM main_test_bookings WHERE coupon_id='$coupon_id' AND user_id='$user_id' LIMIT 1";
$db->sql($sql);
$res=$db->getResult();
$num = $db->numRows($res);

if($num>0){
    $response['success'] = false;
    $response['message'] = "Oops! You've already used this coupon once.";
    print_r(json_encode($response));
    return false;
}

$responseData=[];
$responseData['user_id']=$user_id;
$responseData['order_type']=$orderType;


$db->startTransaction();

if((($method=="free" && ($orderType="hospital_appointment" || $orderType=="hospital_package")) || $amount==0 || $method=="cod")){
    
    if($method!="free" && $method!="cod"){
        $sql = "INSERT INTO wallet_transactions(`user_id`,`date`,`amount`,`type`,`txn_id`,`status`)VALUES('$user_id','$date','$amount','$orderType','$merchantTxnId','SUCCESS')";
        $db->sql($sql);
        
        $txnId=$db->getLastInsertedId();
    }else{
        $txnId=-1;
    }
    
    
}else if($method!="wallet"){
    $normalisedAmount = round($amount, 2);

    $merchantTxnId="TXN".$user_id.strval((int)(microtime(true)*1000));
    
    $sql = "INSERT INTO wallet_transactions(`user_id`,`date`,`amount`,`type`,`txn_id`,`status`)VALUES('$user_id','$date','$amount','$orderType','$merchantTxnId','PENDING')";
    $db->sql($sql);
    
    $txnId=$db->getLastInsertedId();
    
    $apiEndPoint="/pg/v1/pay";
    
    $callback="https://admin.smartgram.co/api/phonepe-callback.php";
    
    $sql="SELECT * FROM settings";
    $db->sql($sql);
    $res=$db->getResult();
    
    $cashfree_key_id=$res[0]['cashfree_app_id'];
    $cashfree_secret_key=$res[0]['cashfree_secret_key'];


    $sql="SELECT * FROM users WHERE id=$user_id";
    $db->sql($sql);
    $res=$db->getResult();
    
    $mobileNumber=$res[0]['mobile'];
    
    $url = "https://api.cashfree.com/pg/orders";

    $data = [
        "order_amount" => $normalisedAmount,
        "order_currency" => "INR",
        "customer_details" => [
            "customer_id" => $user_id,
            "customer_name" => $res[0]['name'],
            "customer_email" => $res[0]['email'],
            "customer_phone" => $mobileNumber
        ]
    ];
    
    $headers = [
        "X-Client-Secret: $cashfree_secret_key",
        "X-Client-Id: $cashfree_key_id",
        "x-api-version: 2023-08-01",
        "Content-Type: application/json",
        "Accept: application/json"
    ];
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    
    $responseObj = json_decode(curl_exec($ch),true);
    $error = curl_error($ch);
    curl_close($ch);
    
    if($error || !isset($responseObj['cf_order_id'])){
        $response['success'] = false;
        $response['message'] = "Error processing payment";
        print_r(json_encode($responseObj));
        return false;
    }
    
    $cfOrderId=$responseObj['order_id'];
    $sessionId=$responseObj['payment_session_id'];
    
    
    
    $sql="UPDATE wallet_transactions SET cf_order_id='$cfOrderId',payment_session_id='$sessionId' where id=$txnId";
    $db->sql($sql);
    
    $responseData['merchant_txn_id']=$merchantTxnId;
    $responseData['amount']=$amount;
    $responseData['cf_order_id']=$cfOrderId;
    $responseData['payment_session_id']=$sessionId;
}else{
    
    $sql="SELECT * FROM users where id=$user_id";
    $db->sql($sql);
    $res=$db->getResult();
    
    if($amount>$res[0]['balance']){
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Wallet balance is low";
        print_r(json_encode($response));
        return false;
    }
    
    $updatedWalletBalance=$res[0]['balance']-$amount;
    
    $sql="UPDATE users SET balance=$updatedWalletBalance where id=$user_id";
    $db->sql($sql);
    
     if($res[0]['discount_balance'] >= $amount){
            $sql = "UPDATE users SET discount_balance= discount_balance - $amount WHERE id=$user_id";
            $db->sql($sql);
        } else {
            $discount_balance = 0;
            $sql = "UPDATE users SET discount_balance= $discount_balance WHERE id=$user_id";
            $db->sql($sql);
        }
        
    
    $sql = "INSERT INTO wallet_transactions(`user_id`,`date`,`amount`,`type`,`txn_id`,`status`)VALUES('$user_id','$date','$amount','$orderType','$merchantTxnId','SUCCESS')";
    $db->sql($sql);
    
    $txnId=$db->getLastInsertedId();
}


$responseData['txn_id']=$txnId;



if($orderType=='health_card'){
    //its health card
    
    if ($_POST['card_no']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Card No is Empty";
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
    if ($_POST['email']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Email is Empty";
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
    if ($_POST['total_charge']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Total Charge is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['paid_total']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Paid Total is Empty";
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
    if ($_POST['diabetic']=='') {
        $db->stopTransaction(false);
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
            $db->stopTransaction(false);
            $response['success'] = false;
            $response['message'] = "Mobile not verified";
            print_r(json_encode($response));
            return false;
        }else{
            foreach($res as $row){
                if($row['status']=='VERIFIED'){
                    $db->stopTransaction(false);
                    $response['success'] = false;
                    $response['message'] = "Customer mobile already in use.";
                    print_r(json_encode($response));
                    return false;
                }else{
                    $status="";
                    if($method=="wallet" || $method=="free"){
                        $status="VERIFIED";
                    }else{
                        $status="PENDING";
                    }
                    $responseData['status']=$status;

                    $sql="UPDATE health_cards SET health_cards.user_id='$user_id',health_cards.card_no='$card_no',health_cards.name='$name',health_cards.mobile='$mobile',health_cards.email='$email',health_cards.address='$address',health_cards.coupon_code='$coupon_code',health_cards.total_charge='$total_charge',health_cards.paid_total='$paid_total',health_cards.age='$age',health_cards.diabetic='$diabetic',health_cards.disease='$disease',health_cards.updated_at='$date',health_cards.status='$status',health_cards.method='$method',health_cards.txn_id='$txnId' WHERE health_cards.mobile=$mobile";
                    $db->sql($sql);
                    
                    $sql="SELECT * FROM health_cards WHERE health_cards.mobile=$mobile ORDER BY health_cards.mobile LIMIT 1";
                    $db->sql($sql);
                    $res=$db->getResult();
                    
                    $responseData['type_id']=$res[0]['id'];

                }
            }
        }
    }else{
        if($num!=0){
            $db->stopTransaction(false);
            $response['success'] = false;
            $response['message'] = "Health card already exist";
            print_r(json_encode($response));
            return false;
        }else{
            $status="";
            if($method=="wallet"){
                $status="VERIFIED";
            }else{
                $status="PENDING";
            }
            $responseData['status']=$status;

            $sql = "INSERT INTO health_cards (`user_id`,`card_no`,`name`,`mobile`,`otp`,`email`,`address`,`parent_id`,`coupon_code`,`total_charge`,`paid_total`,`status`,`relation`,`age`,`diabetic`,`disease`,`method`,`txn_id`,`created_at`,`updated_at`)VALUES('$user_id','$mobile','$name','$mobile','0000','$email','$address','-1','','0','0','$status','','0','0','','$method','$txnId','$date','$date')";
            $db->sql($sql);
            
            $sql="SELECT * FROM health_cards WHERE health_cards.mobile=$mobile ORDER BY health_cards.mobile LIMIT 1";
            $db->sql($sql);
            $res=$db->getResult();
            
            $responseData['type_id']=$res[0]['id'];

        }
    }
    
}else if($orderType=='order'){
    //its order
   
    if ($_POST['name']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Name is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['address']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Address  is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['mobile']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Mobile  is Empty";
        print_r(json_encode($response));
        return false;
    }
    $name = $db->escapeString($_POST['name']);
    $address = $db->escapeString($_POST['address']);
    $mobile = $db->escapeString($_POST['mobile']);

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
        $productTotal=0;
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
            
            $productTotal+=$row['mrp'];
            
            if($row['gst']!=0){
                $gstTotal+= $total-($total*100/(float)(100.00+$row['gst']));
            }
            $orderTotal+=$total;
        }
        
       
        $gstTotal=round($gstTotal,2);
        $orderTotal=$orderTotal-$gstTotal;
        
        $productTotal=round($productTotal,2);
        $productDiscount=round($productTotal-$orderTotal,2);
        
        
        $isCouponApplied=false;
        $isDeliveryFree=false;
        $delivery_charges=0;
        $discount=0;
        
    
        $delcsql = "SELECT * FROM delivery_charges";
        $db->sql($delcsql);
        $delcres = $db->getResult();
        
        if($db->numRows($delcres)>0){
            $delivery_charges=$delcres[0]['delivery_charge'];
        }
        
        if(is_string($delivery_charges)){
            $delivery_charges=round((float)$delivery_charges,2);
        }
        
       
        $cousql="SELECT * FROM coupons WHERE id=$coupon_id AND type='ORDERS'";
        $db->sql($cousql);
        $coures=$db->getResult();
        
        if($db->numRows($coures)>0 && $coures[0]['expiry_date']>=$date && $coures[0]['min_amount']<=$orderTotal){
            $couponType=$coures[0]['coupon_type'];
            $couponAmount=$coures[0]['amount'];
            
            if($couponType=="AMOUNT"){
                $discount=$couponAmount;
            }else{
                $discount=round(($couponAmount/100)*$orderTotal,2);
            }
            $isCouponApplied=true;
        }
        
        
        if(($orderTotal+$gstTotal-$discount)>1000){
            $isDeliveryFree=1;
        }
        
        if($isDeliveryFree==1){
           $ttotal=$orderTotal+$gstTotal-$discount; 
        }else{
            $ttotal=$orderTotal+$gstTotal+$delivery_charges-$discount;
        }
        
        $billSummary=[];
    
        $subTotalData=[];
        $subTotalData['title']="Subtotal";
        $subTotalData['amount']=$productTotal;
        $subTotalData['type']="+";
        $subTotalData['is_free']=0;
        
        $billSummary[]=$subTotalData;
        
        if($productDiscount>0){
            $productDiscountData=[];
            $productDiscountData['title']="Product discount";
            $productDiscountData['amount']=$productDiscount;
            $productDiscountData['type']="-";
            $productDiscountData['is_free']=0;
            
            $billSummary[]=$productDiscountData;
        }
        
        
        $gstTotalData=[];
        $gstTotalData['title']="GST Total";
        $gstTotalData['amount']=$gstTotal;
        $gstTotalData['type']="+";
        $gstTotalData['is_free']=0;
        
        $billSummary[]=$gstTotalData;
        
        $deliveryData=[];
        $deliveryData['title']="Delivery charges";
        $deliveryData['amount']=$delivery_charges;
        $deliveryData['type']="+";
        $deliveryData['is_free']=$isDeliveryFree;
        
        $billSummary[]=$deliveryData;
        
        if($db->numRows($coures)>0 && $coures[0]['expiry_date']>=$date && $coures[0]['min_amount']<=$orderTotal){
            $discountData=[];
            $discountData['title']="Discount (".$coures[0]['coupon_code'].")";
            $discountData['amount']=$discount;
            $discountData['type']="-";
            $discountData['is_free']=0;
            
            $billSummary[]=$discountData;
        }
        

        $status="";
        if($method=="wallet" || $method=="cod"){
            $status="Ordered";
        }else if($method=="phonepe"){
            $status="Pending";
        }
        $responseData['status']=$status;
        
        if($isDeliveryFree==1){
            $delivery_charges=0;
        }
        
        $newMethod="UPI";
        
        if($method=="wallet"){
            $newMethod="Wallet";
        }else if($method=="cod"){
            $newMethod="COD";
        }

        $sql = "INSERT INTO orders (`user_id`,`product_id`,`p_coupon_id`,`method`,`total`,`quantity`,`address`,`mobile`,`delivery_charges`,`status`,`order_date`,`discount`,`gst_total`,`txn_id`,`product_discount_total`)VALUES('$user_id','-1','$coupon_id','$newMethod','$orderTotal','$count','$address','$mobile','$delivery_charges','$status','$date','$discount','$gstTotal','$txnId','$productDiscount')";
            $db->sql($sql);
            
            $orderId=$db->getLastInsertedId();
            
            $responseData['type_id']=$orderId;

            
            
            foreach($billSummary as $bs){
                $bsTitle=$bs['title'];
                $bsAmount=$bs['amount'];
                $bsType=$bs['type'];
                $bsIsFree=$bs['is_free'];
                $sql="INSERT INTO bill_summary(`summary_type`,`type_id`,`title`,`amount`,`type`,`is_free`)VALUES('order','$orderId','$bsTitle','$bsAmount','$bsType','$bsIsFree')";
                
                $db->sql($sql);
            }
            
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
        
        if($status=="Ordered"){
            $sql = "DELETE FROM cart WHERE user_id = '$user_id'";
            $db->sql($sql);
        }
    }
    
}else if($orderType=='appointment'){
    //its appointment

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
    if ($_POST['disease']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Disease is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['place']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Place is Empty";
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
    if ($_POST['description']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Description is Empty";
        print_r(json_encode($response));
        return false;
    }
    if ($_POST['fee']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Fee is Empty";
        print_r(json_encode($response));
        return false;
    }
    
    if ($_POST['total_amount']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Total Amount is Empty";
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
    $end_time = $db->escapeString($_POST['end_time']);
    $fee = $db->escapeString($_POST['fee']);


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
    
    
    $today=date('Y-m-d');
    
    $sql = "SELECT * FROM users WHERE id='$user_id'";
    $db->sql($sql);
    $res = $db->getResult();
    
    $userRole=$res[0]['type'];
    
    $sql = "SELECT * FROM doctors WHERE id=$doctor_id";
    $db->sql($sql);
    $res = $db->getResult();
    $num = $db->numRows($res);
    if($num>=1){
        
    
        $mrpTotal=0;
        $orderTotal=0;
        foreach($res as $row){
            $count++;
            
            if($userRole=='URBAN-MITRA'){
                $total = $row['umitra_fee'];
            }else if($userRole=='RURAL-GRAMIN'){
                $total = $row['rgramin_fee'];
            }else{
                $total = $row['fees'];
            }
            
            $mrpTotal+=$row['mrp'];
            $orderTotal+=$total;
        }
        
        
        $mrpTotal=round($mrpTotal,2);
        $discountTotal=round($mrpTotal-$orderTotal,2);

        
        $isCouponApplied=false;
        $discount=0;
        
        if($coupon_id>0){
            $cousql="SELECT * FROM coupons WHERE id=$coupon_id AND type='DOCTOR-APPOINTMENT'";
            $db->sql($cousql);
            $coures=$db->getResult();
            
            if($db->numRows($coures)>0 && $coures[0]['expiry_date']>=$date && $coures[0]['min_amount']<=$orderTotal){
                $couponType=$coures[0]['coupon_type'];
                $couponAmount=$coures[0]['amount'];
                
                if($couponType=="AMOUNT"){
                    $discount=$couponAmount;
                }else{
                    $discount=round(($couponAmount/100)*$orderTotal,2);
                }
                $isCouponApplied=true;
            }
        }
        
        
        $ttotal=$orderTotal-$discount; 
    
    
        $billSummary=[];
        
        $subTotalData=[];
        $subTotalData['title']="Appointment Fee";
        $subTotalData['amount']=$mrpTotal;
        $subTotalData['type']="+";
        $subTotalData['is_free']=0;
        
        $billSummary[]=$subTotalData;
        
        if($discountTotal>0){
            $productDiscountData=[];
            $productDiscountData['title']="Clinic Discount";
            $productDiscountData['amount']=$discountTotal;
            $productDiscountData['type']="-";
            $productDiscountData['is_free']=0;
            
            $billSummary[]=$productDiscountData;
        }
        
        
        if($db->numRows($coures)>0 && $coures[0]['expiry_date']>=$date && $coures[0]['min_amount']<=$orderTotal){
            $discountData=[];
            $discountData['title']="Discount (".$coures[0]['coupon_code'].")";
            $discountData['amount']=$discount;
            $discountData['type']="-";
            $discountData['is_free']=0;
            
            $billSummary[]=$discountData;
        }
        
        $status="";
        if($method=="wallet" || $method=="cod"){
            $status="Booked";
        }else{
            $status="Pending";
        }
        $responseData['status']=$status;
        
        $newMethod="UPI";
        
        if($method=="wallet"){
            $newMethod="Wallet";
        }else if($method=="cod"){
            $newMethod="COD";
        }

    
        $sql = "INSERT INTO appointments(`user_id`,`doctor_id`,`timeslot_id`,`name`,`age`,`disease`,`place`,`history`,`description`,`appointment_date`,`appointment_time`,`end_time`,`mobile`,`fee`,`coupon_amount`,`total`,`file_link`,`method`,`status`,`txn_id`)VALUES('$user_id','$doctor_id','-1','$name','$age','$disease','$place','$history','$description','$appointment_date','$appointment_time','$end_time','$mobile','$fee','$discount','$ttotal','$fileLink','$newMethod','$status','$txnId')";
        $db->sql($sql);
        
        $res = $db->getResult();
        
        $appointmentId=$db->getLastInsertedId();
        
        $responseData['type_id']=$appointmentId;

            
        foreach($billSummary as $bs){
            $bsTitle=$bs['title'];
            $bsAmount=$bs['amount'];
            $bsType=$bs['type'];
            $bsIsFree=$bs['is_free'];
            $sql="INSERT INTO bill_summary(`summary_type`,`type_id`,`title`,`amount`,`type`,`is_free`)VALUES('appointment','$appointmentId','$bsTitle','$bsAmount','$bsType','$bsIsFree')";
            
            $db->sql($sql);
        }
    
    }
    
}else if($orderType=='lab_test'){
    //its lab test
    if ($_POST['lab_id']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Lab Id is Empty";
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
    if ($_POST['total_price']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Total Price is Empty";
        print_r(json_encode($response));
        return false;
    }
 
    
    $lab_id = $db->escapeString($_POST['lab_id']);
    $user_id = $db->escapeString($_POST['user_id']);
    $name = $db->escapeString($_POST['name']);
    $age = $db->escapeString($_POST['age']);
    $address = $db->escapeString($_POST['address']);
    $mobile = $db->escapeString($_POST['mobile']);
    $date = $db->escapeString($_POST['date']);
    $time = $db->escapeString($_POST['time']);
    $endTime = $db->escapeString($_POST['end_time']);
    $total_price = $db->escapeString($_POST['total_price']);
    
    $today=date('Y-m-d');
    
    $sql = "SELECT * FROM users WHERE id='$user_id'";
    $db->sql($sql);
    $res = $db->getResult();
    
    $userRole=$res[0]['type'];
    
    $sql = "SELECT lab_carts.id AS cart_id, lab_id, tests.* FROM lab_carts 
        JOIN tests ON lab_carts.test_id = tests.id 
        WHERE lab_carts.user_id = '$user_id' AND lab_carts.lab_id = '$lab_id'";

    $db->sql($sql);
    $res = $db->getResult();
    $num = $db->numRows($res);


    $mrpTotal=0;
    $orderTotal=0;
    foreach($res as $row){
        $count++;
         // Get lab test pricing
        $lab_id = $row['lab_id'];
        $testId = $row['id'];
        $sql = "SELECT * FROM lab_tests WHERE lab_id = '$lab_id' AND test_id = '$testId' LIMIT 1";
        $db->sql($sql);
        $labTest = $db->getResult();
        if (!empty($labTest)) {
            $labTest = $labTest[0];
            if($userRole=='URBAN-MITRA'){
                $total = $labTest['umitra_price'];
            }else if($userRole=='RURAL-GRAMIN'){
                $total = $labTest['rgramin_price'];
            }else{
                $total = $labTest['price'];
            }
        }
        $mrpTotal+=$labTest['mrp'];
        $orderTotal+=$total;
    }
    
    
    $mrpTotal=round($mrpTotal,2);
    $discountTotal=round($mrpTotal-$orderTotal,2);
    
    $isCouponApplied=false;
    $isDeliveryFree=0;
    $delivery_charges=0;
    $discount=0;
    

    $delcsql = "SELECT * FROM delivery_charges where id=2";
    $db->sql($delcsql);
    $delcres = $db->getResult();
    
    if($db->numRows($delcres)>0){
        $delivery_charges=$delcres[0]['delivery_charge'];
    }
    
    if(is_string($delivery_charges)){
        $delivery_charges=round((float)$delivery_charges,2);
    }
    
    if($orderTotal>1000){
        $isDeliveryFree=1;
    }
    
    if($coupon_id>0){
        $cousql="SELECT * FROM coupons WHERE id=$coupon_id AND type='LAB-TEST'";
        $db->sql($cousql);
        $coures=$db->getResult();
        
        if($db->numRows($coures)>0 && $coures[0]['expiry_date']>=$date && $coures[0]['min_amount']<=$orderTotal){
            $couponType=$coures[0]['coupon_type'];
            $couponAmount=$coures[0]['amount'];
            
            if($couponType=="AMOUNT"){
                $discount=$couponAmount;
            }else{
                $discount=round(($couponAmount/100)*$orderTotal,2);
            }
            $isCouponApplied=true;
        }
    }
    
    
    if($isDeliveryFree==1){
       $ttotal=$orderTotal-$discount; 
    }else{
        $ttotal=$orderTotal+$delivery_charges-$discount;
    }


    $billSummary=[];
    
    $subTotalData=[];
    $subTotalData['title']="Test cost";
    $subTotalData['amount']=$mrpTotal;
    $subTotalData['type']="+";
    $subTotalData['is_free']=false;
    
    $billSummary[]=$subTotalData;
    
    if($discountTotal>0){
        $productDiscountData=[];
        $productDiscountData['title']="Lab discount";
        $productDiscountData['amount']=$discountTotal;
        $productDiscountData['type']="-";
        $productDiscountData['is_free']=false;
        
        $billSummary[]=$productDiscountData;
    }
    
    
    $deliveryData=[];
    $deliveryData['title']="Sample collection charges";
    $deliveryData['amount']=$delivery_charges;
    $deliveryData['type']="+";
    $deliveryData['is_free']=$isDeliveryFree;
    
    $billSummary[]=$deliveryData;
    
    if($db->numRows($coures)>0 && $coures[0]['expiry_date']>=$date && $coures[0]['min_amount']<=$orderTotal){
        $discountData=[];
        $discountData['title']="Discount (".$coures[0]['coupon_code'].")";
        $discountData['amount']=$discount;
        $discountData['type']="-";
        $discountData['is_free']=0;
        
        $billSummary[]=$discountData;
    }


    $now=date('Y-m-d H:i:s');
    
    $status="";
    if($method=="wallet" || $method=="cod"){
        $status="Booked";
    }else{
        $status="Pending";
    }
    $responseData['status']=$status;
    
    $newMethod="UPI";
        
    if($method=="wallet"){
        $newMethod="Wallet";
    }else if($method=="cod"){
        $newMethod="COD";
    }

    if($isCouponApplied){
        $coupon_id = $coupon_id;
    } else {
        $coupon_id = NULL;
    }
    
    $sql = "INSERT INTO main_test_bookings(`user_id`,`coupon_id`,`status`,`created_at`,`updated_at`)VALUES('$user_id','$coupon_id','$status','$now','$now')";
    $db->sql($sql);

    $res = $db->getResult();

    $testBookingId=$db->getLastInsertedId();

    // Fetch cart details
    $sql = "SELECT lab_carts.id AS cart_id, lab_id, tests.* FROM lab_carts 
            JOIN tests ON lab_carts.test_id = tests.id 
            WHERE lab_carts.user_id = '$user_id' AND lab_carts.lab_id = '$lab_id'";
    $db->sql($sql);
    $res = $db->getResult();
    $num = $db->numRows($res);

    if($num>=1){
        // $newDiscount
        
        $sql_highest = "SELECT lt.*
                FROM lab_carts lc
                JOIN lab_tests lt
                  ON lc.lab_id = lt.lab_id 
                  AND lc.test_id = lt.test_id
                WHERE lc.user_id = '$user_id'
                  AND lc.lab_id = '$lab_id'
                ORDER BY lt.price DESC
                LIMIT 1;";
        
        $db->sql($sql_highest);
        $labTest_highest = $db->getResult();
        if (!empty($labTest_highest)) {
            $labTest_highest = $labTest_highest[0];
            $highest_lab_id = $labTest_highest['lab_id'];
            $highest_test_id = $labTest_highest['test_id'];
        }
    
        foreach($res as $row){
            $lab_id = $row['lab_id'];
            $testId = $row['id'];
           
                $sql = "SELECT * FROM lab_tests WHERE lab_id = '$lab_id' AND test_id = '$testId' LIMIT 1";
                $db->sql($sql);
                $labTest = $db->getResult();
                if (!empty($labTest)) {
                    $labTest = $labTest[0];
                    if($userRole=='URBAN-MITRA'){
                        $total_price = $labTest['umitra_price'];
                    }else if($userRole=='RURAL-GRAMIN'){
                        $total_price = $labTest['rgramin_price'];
                    }else{
                        $total_price = $labTest['price'];
                    }
                }

            if($highest_test_id == $testId AND $highest_lab_id == $lab_id){
                $sql = "INSERT INTO test_bookings(`order_id`,`lab_id`,`test_id`,`user_id`,`name`,`age`,`address`,`mobile`,`date`,`time`,`end_time`,`total_price`,`discount`,`status`,`method`,`txn_id`,`created_at`,`updated_at`)VALUES('$testBookingId','$lab_id','$testId','$user_id','$name','$age','$address','$mobile','$date','$time','$endTime','$total_price','$discount','$status','$newMethod','$txnId','$now','$now')";
            } else {
                $sql = "INSERT INTO test_bookings(`order_id`,`lab_id`,`test_id`,`user_id`,`name`,`age`,`address`,`mobile`,`date`,`time`,`end_time`,`total_price`,`discount`,`status`,`method`,`txn_id`,`created_at`,`updated_at`)VALUES('$testBookingId','$lab_id','$testId','$user_id','$name','$age','$address','$mobile','$date','$time','$endTime','$total_price','0','$status','$newMethod','$txnId','$now','$now')";
            }
            $db->sql($sql);
            $res = $db->getResult();

        }
    }
    
     // ✅ Delete cart item
    $sql = "DELETE FROM lab_carts WHERE lab_id = '$lab_id'  AND user_id='$user_id'";
    $db->sql($sql);


    $responseData['type_id']=$testBookingId; 
    foreach($billSummary as $bs){
        $bsTitle=$bs['title'];
        $bsAmount=$bs['amount'];
        $bsType=$bs['type'];
        $bsIsFree=$bs['is_free'];
        $sql="INSERT INTO bill_summary(`summary_type`,`type_id`,`title`,`amount`,`type`,`is_free`)VALUES('test_booking','$testBookingId','$bsTitle','$bsAmount','$bsType','$bsIsFree')";
        
        $db->sql($sql);
    }
}else if($orderType=='hospital_package'){
    //its lab test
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
    if ($_POST['total_price']=='') {
        $db->stopTransaction(false);
        $response['success'] = false;
        $response['message'] = "Total Price is Empty";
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
    $total_price = $db->escapeString($_POST['total_price']);
    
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
    $discountTotal=round($mrpTotal-$orderTotal,2);

    
    $isCouponApplied=false;
    $discount=0;

    if($coupon_id>0){
        $cousql="SELECT * FROM coupons WHERE id=$coupon_id AND type='HOSPITAL-PACKAGE'";
        $db->sql($cousql);
        $coures=$db->getResult();
        
        if($db->numRows($coures)>0 && $coures[0]['expiry_date']>=$date && $coures[0]['min_amount']<=$orderTotal){
            $couponType=$coures[0]['coupon_type'];
            $couponAmount=$coures[0]['amount'];
            
            if($couponType=="AMOUNT"){
                $discount=$couponAmount;
            }else{
                $discount=round(($couponAmount/100)*$orderTotal,2);
            }
            $isCouponApplied=true;
        }
    }
    
    
    $ttotal=$orderTotal-$discount; 



    $billSummary=[];
    
    $subTotalData=[];
    $subTotalData['title']="Package MRP";
    $subTotalData['amount']=$mrpTotal;
    $subTotalData['type']="+";
    $subTotalData['is_free']=0;
    
    $billSummary[]=$subTotalData;
    
    if($discountTotal>0){
        $productDiscountData=[];
        $productDiscountData['title']="Hospital Discount";
        $productDiscountData['amount']=$discountTotal;
        $productDiscountData['type']="-";
        $productDiscountData['is_free']=0;
        
        $billSummary[]=$productDiscountData;
    }
    
    
    if($db->numRows($coures)>0 && $coures[0]['expiry_date']>=$date && $coures[0]['min_amount']<=$orderTotal){
        $discountData=[];
        $discountData['title']="Discount (".$coures[0]['coupon_code'].")";
        $discountData['amount']=$discount;
        $discountData['type']="-";
        $discountData['is_free']=0;
        
        $billSummary[]=$discountData;
    }
    
    $productTokenData=[];
    $productTokenData['title']="Token Amount";
    $productTokenData['amount']=100.0;
    $productTokenData['type']="-";
    $productTokenData['is_free']=0;
    $billSummary[]=$productTokenData;
    
    
    $productDueData=[];
    $productDueData['title']="Due Amount (To be paid at hospital)";
    $productDueData['amount']=$ttotal-100.0;
    $productDueData['type']="-";
    $productDueData['is_free']=0;
    $billSummary[]=$productDueData;

    $now=date('Y-m-d H:i:s');
    
    $status="";
    if($method=="wallet"){
        $status="Booked";
    }else{
        $status="Pending";
    }
    $responseData['status']=$status;
    
    $dueTotal=$ttotal-100.0;

    $sql = "INSERT INTO hospital_package_bookings(`hospital_id`,`package_id`,`user_id`,`name`,`age`,`address`,`mobile`,`date`,`time`,`total_price`,`discount`,`token_amount`,`due_total`,`status`,`method`,`txn_id`,`created_at`)VALUES('$hospital_id','$package_id','$user_id','$name','$age','$address','$mobile','$date','$time','$total_price','$discount','100','$dueTotal','$status','$method','$txnId','$now')";
    $db->sql($sql);
    $res = $db->getResult();
    
    $testBookingId=$db->getLastInsertedId();
    $responseData['type_id']=$testBookingId;

            
    foreach($billSummary as $bs){
        $bsTitle=$bs['title'];
        $bsAmount=$bs['amount'];
        $bsType=$bs['type'];
        $bsIsFree=$bs['is_free'];
        $sql="INSERT INTO bill_summary(`summary_type`,`type_id`,`title`,`amount`,`type`,`is_free`)VALUES('hospital_package','$testBookingId','$bsTitle','$bsAmount','$bsType','$bsIsFree')";
        
        $db->sql($sql);
    }
}

$db->stopTransaction(true);
$response['success'] = true;
$response['message'] = "Phonepe Order created Successfully";
$response['data']=$responseData;
print_r(json_encode($response));

?>
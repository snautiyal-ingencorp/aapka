<?php
header('Access-Control-Allow-Origin: *');
header("Content-Type: application/json");
header("Expires: 0");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");


include_once('../includes/crud.php');
include_once('../library/class.phpmailer.php');

$db = new Database();
$db->connect();

if ($_POST['user_id']=='') {
    $response['success'] = false;
    $response['message'] = "User Id is Empty";
    print_r(json_encode($response));
    return false;
}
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
$walletBalance=$res[0]['balance'];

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
    
    if($method=='Wallet'){
        $ttotal=$orderTotal+$gstTotal+$delivery_charges-$discount;
        
        if($walletBalance<$ttotal){
            $response['success'] = false;
            $response['message'] = "Insufficient wallet balance";
            print_r(json_encode($response));
            return false;
        }
    }
    
    
    
    $sql = "INSERT INTO orders (`user_id`,`product_id`,`method`,`total`,`quantity`,`address`,`mobile`,`delivery_charges`,`status`,`order_date`,`discount`,`gst_total`,`txn_id`)VALUES('$user_id','-1','$method','$orderTotal','$count','$address','$mobile','$delivery_charges','Ordered','$date','$discount','$gstTotal','-1')";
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
        
        $sql = "DELETE FROM cart WHERE id = '$id'";
        $db->sql($sql);
    }
    
    $sql_query = "SELECT * FROM users WHERE id =" . $user_id;
    $db->sql($sql_query);
    $res = $db->getResult();
    
    if($method == 'Wallet'){
        $ttotal=$orderTotal+$gstTotal+$delivery_charges-$discount;
        $type = 'Upi';
        $sql = "INSERT INTO wallet_transactions(`user_id`,`date`,`amount`,`type`)VALUES('$user_id','$date','$ttotal','$type')";
        $db->sql($sql);
        $sql = "UPDATE users SET balance= balance - $ttotal WHERE id=" . $user_id;
        $db->sql($sql);
        
        if($res[0]['discount_balance'] >= $ttotal){
            $sql = "UPDATE users SET discount_balance= discount_balance - $ttotal WHERE id=" . $user_id;
            $db->sql($sql);
        } else {
            $discount_balance = 0;
            $sql = "UPDATE users SET discount_balance= $discount_balance WHERE id=" . $user_id;
            $db->sql($sql);
        }
        
    
    }
    

    $mail=new PHPMailer();
    
    $mail->Host = 'smtpout.secureserver.net';
    $mail->SMTPAuth = true;
    $mail->Username = 'prabal@smartgram.co';
    $mail->Password = 'Abc123def';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 465;
    
    $mail->setFrom('prabal@smartgram.co', 'SmartGram');
    $mail->addReplyTo('prabal@smartgram.co', 'SmartGram');
    $mail->addAddress($res[0]['email'], $res[0]['name']);
    
    
    $mail->Subject = 'New Order - SmartGram';
    $mail->isHTML(true);
    $mailContent = "<h5>Thanks for choosing SmartGram</h5>
        <p>Your order for orderID #$orderId has successfully been proceeded.</p><br><br><p>SmartGram</p><p>Ghaziabad, India</p>";
    $mail->Body = $mailContent;
    $mail->send();
    
    $response['success'] = true;
    $response['message'] = "Order Placed Successfully ";
    print_r(json_encode($response));

}






?>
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

if ($_POST['coupon_id']=='') {
    $response['success'] = false;
    $response['message'] = "Coupon Id is Empty";
    print_r(json_encode($response));
    return false;
}

$user_id = $db->escapeString($_POST['user_id']);
$coupon_id = $db->escapeString($_POST['coupon_id']);

if($coupon_id != '-1'){
    $sql="SELECT * FROM orders WHERE p_coupon_id='$coupon_id' AND user_id='$user_id' LIMIT 1";
    $db->sql($sql);
    $res=$db->getResult();
    $num = $db->numRows($res);
    
    if($num>0){
        $response['success'] = false;
        $response['message'] = "Oops! You've already used this coupon once.";
        print_r(json_encode($response));
        return false;
    }
}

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
        

        $productTotal+=$row['mrp']*$row['quantity'];
        
        if($row['gst']!=0){
            $gstTotal+= $total-($total*100/(float)(100.00+$row['gst']));
        }
        $orderTotal+=$total;
    }
    
   
    $gstTotal=round($gstTotal,2);
    $orderTotal=$orderTotal-$gstTotal;
    

    $productTotal=round($productTotal,2);
    $productDiscount=round($productTotal-$orderTotal,2);
    
    
    $responseMessage="";
    $isCouponApplied=false;
    $isDeliveryFree=0;
    $delivery_charges=0;
    $discount=0;
    

    $delcsql = "SELECT * FROM delivery_charges where id=1";
    $db->sql($delcsql);
    $delcres = $db->getResult();
    
    if($db->numRows($delcres)>0){
        $delivery_charges=$delcres[0]['delivery_charge'];
    }
    
    if(is_string($delivery_charges)){
        $delivery_charges=round((float)$delivery_charges,2);
    }
    
    
    if($coupon_id>0){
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
        }else{
            if($db->numRows($coures)==0){
               $responseMessage="Invalid coupon code"; 
            }else if($coures[0]['expiry_date']<$date){
                $responseMessage="Coupon code expired";
            }else if($coures[0]['min_amount']>$orderTotal){
                $responseMessage="Minimum order amount should be ".$coures[0]['min_amount'];
            }
            
            $response['success'] = false;
            $response['message'] = $responseMessage;
            $response['data'] = null;
            print_r(json_encode($response));
            return true;  
        }
    }
    
    
    if(($orderTotal+$gstTotal-$discount)>1000){
        $isDeliveryFree=1;
    }
    
    if($isDeliveryFree==1){
       $ttotal=$orderTotal+$gstTotal-$discount; 
    }else{
        $ttotal=$orderTotal+$gstTotal+$delivery_charges-$discount;
    }


    //response data
    $responseData=[];
    $responseData['user_id']=$user_id;
    $responseData['coupon_id']=$coupon_id;
    $responseData['coupon']=$db->numRows($coures)>0?$coures[0]:null;
    $responseData['total_items']=$count;
    $responseData['is_coupon_applied']=$isCouponApplied;
    $responseData['grand_total']=$ttotal;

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
    
    $responseData['bill_summary']=$billSummary;
    
    if($responseMessage==""){
        $responseMessage="Bill summary fetched successfully";
    }

    $response['success'] = true;
    $response['message'] = $responseMessage;
    $response['data'] = $responseData;
    print_r(json_encode($response));
    return true;

}


$response['success'] = false;
$response['message'] = "No products in the cart";
print_r(json_encode($response));
return false;

?>
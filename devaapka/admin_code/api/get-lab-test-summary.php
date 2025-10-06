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

if ($_POST['coupon_id']=='') {
    $response['success'] = false;
    $response['message'] = "Coupon Id is Empty";
    print_r(json_encode($response));
    return false;
}

$user_id = $db->escapeString($_POST['user_id']);
$lab_id = $db->escapeString($_POST['lab_id']);
$test_id = $db->escapeString($_POST['test_id']);
$coupon_id = $db->escapeString($_POST['coupon_id']);
$date = date('Y-m-d');


$sql = "SELECT * FROM users WHERE id='$user_id'";
$db->sql($sql);
$res = $db->getResult();

$userRole=$res[0]['type'];

$sql = "SELECT * FROM lab_tests WHERE lab_id=$lab_id AND test_id=$test_id";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
if($num>=1){
    

    $mrpTotal=0;
    $orderTotal=0;
    foreach($res as $row){
        $count++;
        
        if($userRole=='URBAN-MITRA'){
            $total = $row['umitra_price'];
        }else if($userRole=='RURAL-GRAMIN'){
            $total = $row['rgramin_price'];
        }else{
            $total = $row['price'];
        }
        
        $mrpTotal+=$row['mrp'];
        $orderTotal+=$total;
    }
    
    
    $mrpTotal=round($mrpTotal,2);
    $discountTotal=round($mrpTotal-$orderTotal,2);
    
    
    $responseMessage="";
    $isCouponApplied=false;
    $discount=0;
    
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
            print_r(json_encode($response));
            return false;
            
        }
    }
    
    
    $ttotal=$orderTotal-$discount; 


    //response data
    $responseData=[];
    $responseData['user_id']=$user_id;
    $responseData['coupon_id']=$coupon_id;
    $responseData['coupon']=$db->numRows($coures)>0?$coures[0]:null;
    $responseData['is_coupon_applied']=$isCouponApplied;
    $responseData['grand_total']=$ttotal;

    $billSummary=[];
    
    $subTotalData=[];
    $subTotalData['title']="Test cost";
    $subTotalData['amount']=$mrpTotal;
    $subTotalData['type']="+";
    $subTotalData['is_free']=0;
    
    $billSummary[]=$subTotalData;
    
    if($discountTotal>0){
        $productDiscountData=[];
        $productDiscountData['title']="Lab discount";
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
$response['message'] = "Test not found";
print_r(json_encode($response));
return false;

?>
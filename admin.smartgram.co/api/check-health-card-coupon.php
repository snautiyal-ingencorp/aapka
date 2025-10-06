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
    $response['message'] = "User Id is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['total_charge'])) {
    $response['success'] = false;
    $response['message'] = "Total charge is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['coupon_code'])) {
    $response['success'] = false;
    $response['message'] = "Coupon Code is Empty";
    print_r(json_encode($response));
    return false;
}

$user_id = $db->escapeString($_POST['user_id']);
$total_charge=$db->escapeString($_POST['total_charge']);
$coupon_code = $db->escapeString($_POST['coupon_code']);

$date = date('Y-m-d H:i:s');
$today = date('Y-m-d');

$sql="SELECT * FROM coupons WHERE coupons.coupon_code='$coupon_code' ORDER BY coupons.id LIMIT 1";
$db->sql($sql);
$res=$db->getResult();
$num = $db->numRows($res);

if($num==0){
    $response['success'] = false;
    $response['message'] = "Invalid coupon code";
    print_r(json_encode($response));
    return false;
}else{
    foreach($res as $row){
        if($row['type']=='HEALTH-CARD'&&$row['expiry_date']>=$today){
            
            if($total_charge>=$row['min_amount']){
                $amount=$row['amount'];
                
                if($total_charge<$amount){
                    $amount=$total_charge;
                }

                $grandTotal=number_format((float)($total_charge-$amount), 2, '.', '');
            
    
                $couponData=[];
                $couponData['total_charge']=$total_charge;
                $couponData['coupon_code']=$coupon_code;
                $couponData['coupon_amount']=$amount;
                $couponData['grand_total']=$grandTotal;
    
                $response['success'] = true;
                $response['message'] = "Coupon applied successfully";
                $response['data'] = $couponData;
                print_r(json_encode($response));
            }else{
                $response['success'] = false;
                $response['message'] = "Minimum payment value should be ".$row['min_amount'];
                print_r(json_encode($response));
                return false;
            }
            
        }else{
            $response['success'] = false;
            $response['message'] = "Invalid coupon code";
            print_r(json_encode($response));
            return false;
        }
    }
}


?>
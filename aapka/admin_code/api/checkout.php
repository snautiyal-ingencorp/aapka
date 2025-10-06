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
$user_id = $db->escapeString($_POST['user_id']);

$sql = "SELECT * FROM users WHERE id='$user_id'";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);

if($num==1){
    $response['success'] = true;
    $response['message'] = "Checkout Retrived Successfully";
    $response['name'] = $res[0]['name'];
    $response['mobile'] = $res[0]['mobile'];
    $response['address'] = $res[0]['address'].','.$res[0]['village'].','.$res[0]['district'].'-'.$res[0]['pincode'];
    
    $userRole=$res[0]['type'];

    $sql = "SELECT *,cart.id AS id,products.mrp FROM cart,products WHERE cart.product_id=products.id AND cart.user_id='$user_id'";
    $db->sql($sql);
    $res = $db->getResult();
    $num = $db->numRows($res);
    if($num>=1){
        $sum = 0;
        $gst=0;
        foreach ($res as $row) {
            $temp['id'] = $row['id'];
            $temp['mrp'] = $row['mrp'];
            
            if($userRole=='URBAN-MITRA'){
                $temp['price'] = $row['umitra_price']*$row['quantity'];
            }else if($userRole=='RURAL-GRAMIN'){
                $temp['price'] = $row['rgramin_price']*$row['quantity'];
            }else{
                $temp['price'] = $row['price']*$row['quantity'];
            }
            
            $sum += $temp['price'];
            
            if($row['gst']!=0){
              $gst+=round($temp['price']-($temp['price']*100/(float)(100.00+$row['gst'])),2);  
            }
            
            
            $temp['product_name'] = $row['product_name'];
            $temp['quantity'] = $row['quantity'];
            $temp['brand'] = $row['brand'];
            $temp['description'] = $row['description'];
            $temp['image'] = DOMAIN_URL . $row['image'];
            $rows[] = $temp;
        }
        $sql = "SELECT * FROM `delivery_charges`";
        $db->sql($sql);
        $res = $db->getResult();
        
        $total=$sum-$gst;
        if($sum>1000){
            $deliver_charges=0;
        }else{
            $deliver_charges = $res[0]['delivery_charge'];
        }
        $grand_total = $total + $deliver_charges+$gst;
        $response['sub_total'] = $total;
        $response['gst_total']=$gst;
        $response['delivery_charges'] = $deliver_charges;
        $response['cart_items'] = $rows;
        $response['grand_total'] = $grand_total;
        print_r(json_encode($response));
    }
}
else{
    $response['success'] = false;
    $response['message'] = "User Not Found";
    print_r(json_encode($response));
}


?>
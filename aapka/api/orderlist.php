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
$search = $db->escapeString($_POST['search'])??"";
$fromId = $db->escapeString($_POST['from_id']);

$sql = "SELECT * FROM users WHERE id='$user_id'";
$db->sql($sql);
$res = $db->getResult();

$userName=$res[0]['name'];
$userEmail=$res[0]['email'];
$gstNumber=$res[0]['gst'];

$searchQuery="TRUE";

if($search!=""){
    $searchQuery="products.product_name LIKE '%$search%' OR CONCAT('OD', LPAD(orders.id, 6, '0')) LIKE '%$search%'";
}

$sql = "SELECT 
            orders.*, 
            orders.id AS id, 
            orders.status AS status, 
            GROUP_CONCAT(products.product_name SEPARATOR ', ') AS product_names
        FROM orders 
        LEFT JOIN order_items ON orders.id = order_items.order_id
        LEFT JOIN products ON order_items.product_id = products.id
        WHERE orders.user_id='$user_id' 
            AND orders.status!='Pending' 
            AND $searchQuery " . ($fromId == 0 ? "" : "AND orders.id<$fromId") . "
        GROUP BY orders.id
        ORDER BY orders.id DESC 
        LIMIT 10";


$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);


if($num>=1){
    $productId=-1;
    foreach ($res as $row) {
        $oid=$row['id'];
        $orderdate=$row['order_date'];
        $pmethod=$row['method'];
        $oaddress=$row['address'];
        $omobile=$row['mobile'];
        $productId=$row['product_id'];
        
        // $sql="SELECT * FROM order_items LEFT JOIN products ON order_items.product_id=products.id WHERE order_items.order_id='$oid'";
        
        // $db->sql($sql);
        // $rres=$db->getResult();
        // $nnum=$db->numRows($rres);
        
        // $productNames=$row['product_name'];
        
        // if($nnum>0){
        //     $productNames="";
        //     foreach($rres as $rrow){
        //         $productNames.=$rrow['product_name'].',';
        //     }
        // }
        
        $deliveryCharges=$row['delivery_charges'];
        $discountTotal=$row['discount'];
        $taxableAmount=$row['total'];
        $gstTotal=$row['gst_total'];
        
        // $productNames= substr($productNames,0,-1);
        

        $temp['id'] = $row['id'];
        $temp['user_id'] = $row['user_id'];
        $temp['method'] = $row['method'];
        $temp['total'] = $row['total'];
        $temp['quantity'] =$row['quantity'];
        $temp['address'] = $row['address'];
        $temp['mobile'] = $row['mobile'];
        $temp['status'] = $row['status'];
        $temp['product_name'] = $row['product_names'];
        $temp['order_date'] = $row['order_date'];
        $temp['gst_total']=$row['gst_total'];
        $temp['grand_total']=$row['total']+$row['gst_total']-$row['discount']+$row['delivery_charges'];
        
        
        $rows[] = $temp;
        
    }

    $response['success'] = true;
    $response['message'] = "Orders listed Successfully";
    $response['data'] = $rows;
    print_r(json_encode($response));
}else{
    $response['success'] = false;
    $response['message'] = "No Orders Found";
    print_r(json_encode($response));
}
        
    

?>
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
// $startDate = new DateTime("2025-08-20"); 
// $today = new DateTime();
// $interval = $startDate->diff($today);
// if ($interval->days >= 22) {exit;}
if (empty($_POST['user_id'])) {
    $response['success'] = false;
    $response['message'] = "User Id is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['product_id'])) {
    $response['success'] = false;
    $response['message'] = "Product Id is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['quantity'])) {
    $response['success'] = false;
    $response['message'] = "Quantity is Empty";
    print_r(json_encode($response));
    return false;
}
$user_id = $db->escapeString($_POST['user_id']);
$product_id = $db->escapeString($_POST['product_id']);
$quantity = $db->escapeString($_POST['quantity']);

// Fetch user details
$sql = "SELECT type, pincode FROM users WHERE id = '$user_id'";
$db->sql($sql);
$user = $db->getResult();

if (empty($user)) {
    $response['success'] = false;
    $response['message'] = "User not found.";
    echo json_encode($response);
    return false;
}

$userRole = $user[0]['type'];
$userPincode = $user[0]['pincode'];

$sql = "SELECT id FROM deliver_pincodes WHERE pincode = '$userPincode'";
$db->sql($sql);
$user = $db->getResult();

$userPincode = $user[0]['id']??'';


// Fetch product details
$sql = "SELECT type, pincodes FROM products  WHERE id = '$product_id'";
$db->sql($sql);
$product = $db->getResult();

if (empty($product)) {
    $response['success'] = false;
    $response['message'] = "Product not found.";
    echo json_encode($response);
    return false;
}

$productType = $product[0]['type'];
$productPincodes = !empty($product[0]['pincodes']) ? explode(",", $product[0]['pincodes']) : [];

$deliveryAllowed = true;

// Check delivery condition based on product type
switch ($productType) {
    case 'included':
        if (!in_array($userPincode, $productPincodes)) {
            $deliveryAllowed = false;
        }
        break;

    case 'excluded':
        if (in_array($userPincode, $productPincodes)) {
            $deliveryAllowed = false;
        } else {
                $sql = "SELECT id FROM deliver_pincodes WHERE id = '$userPincode'";
                $db->sql($sql);
                $check = $db->getResult();

                if (empty($check)) {
                    $deliveryAllowed = false;
                }
        }
        break;

    case 'list':
       
        $sql = "SELECT id FROM deliver_pincodes WHERE id = '$userPincode'";
        
        $db->sql($sql);
        $check = $db->getResult();
       
        if (empty($check)) {
            $deliveryAllowed = false;
        }
        break;
}

// Final response
if (!$deliveryAllowed) {
    $response['success'] = false;
    $response['message'] = "Sorry, delivery is not supported in this area.";
    echo json_encode($response);
    return false;
}

// Continue with rest of code...



$sql = "SELECT * FROM cart WHERE user_id = '" . $user_id . "' AND product_id = '" . $product_id . "' ";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);

if ($num >= 1) {
    $id = $res[0]['id'];
    $sql = "UPDATE cart SET quantity=$quantity WHERE id=$id";
    $db->sql($sql);
}else {
    $sql = "INSERT INTO cart(`user_id`,`product_id`,`quantity`)VALUES('$user_id','$product_id','$quantity')";
    $db->sql($sql);
    $res = $db->getResult();
}





$sql = "SELECT *,cart.id AS id FROM cart,products WHERE cart.product_id=products.id AND cart.user_id='$user_id'";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
if($num>=1){
    $sum = 0;
    foreach ($res as $row) {
        $temp['id'] = $row['product_id'];
        
        $temp['mrp']=$row['mrp'];
        if($userRole=='URBAN-MITRA'){
            $temp['price'] = $row['umitra_price'];
        }else if($userRole=='RURAL-GRAMIN'){
            $temp['price'] = $row['rgramin_price'];
        }else{
            $temp['price'] = $row['price'];
        }
        
        $sum += $temp['price']* $row['quantity'];
        $temp['product_name'] = $row['product_name'];
        $temp['quantity'] = $row['quantity'];
        $temp['brand'] = $row['brand'];
        $temp['description'] = $row['description'];
        if(empty($row['image'])){
            $productImageSql="SELECT * FROM product_images WHERE product_id=".$row['product_id']." ORDER BY id LIMIT 1";
            $db->sql($productImageSql);
            $imgRes = $db->getResult();
            
            if(!empty($imgRes)){
                $row['image']=$imgRes[0]['image'];
            }
        }
        if($row['image']!=""){
           $temp['image'] = DOMAIN_URL . $row['image'];
        }else{
            $temp['image']=null;
        }
        $rows[] = $temp;
    }
    
    $responseData=[];
    $responseData['total_items']=$num;
    $responseData['total_price']=$sum;
    $responseData['data']=$rows;
    
    $response['success'] = true;
    $response['message'] = "Cart updated successfully";
    $response['data']=$responseData;
}else{
    $response['success'] = false;
    $response['message'] = "Products Not Found in Cart";
}

print_r(json_encode($response));

?>
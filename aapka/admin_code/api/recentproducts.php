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

if ($_POST['category_id']=='') {
    $response['success'] = false;
    $response['message'] = "Category Id is Empty";
    print_r(json_encode($response));
    return false;
}

if ($_POST['from_id']=='') {
    $response['success'] = false;
    $response['message'] = "From Id is Empty";
    print_r(json_encode($response));
    return false;
}

$user_id = $db->escapeString($_POST['user_id']);
$category_id = $db->escapeString($_POST['category_id']);
$from_id = $db->escapeString($_POST['from_id']);
$search=$db->escapeString($_POST['search'])??"";

$searchQuery="TRUE";

if($search!=""){
    $searchQuery="products.product_name LIKE '%$search%'";
}

$sql="SELECT * FROM users WHERE id='$user_id'";
$db->sql($sql);
$res=$db->getResult();

$userRole="";
if($db->numRows($res)){
    foreach($res as $row){
        $userRole=$row['type'];
    }
}

$categoryQuery="TRUE";

if($category_id>0){
    $categoryQuery=" products.category_id=$category_id";
}

if($from_id<=0){
    $sql = "SELECT *,categories.name AS category_name,products.image AS image,products.id AS id FROM `products`,`categories` WHERE products.category_id=categories.id AND $categoryQuery AND $searchQuery ORDER BY products.id DESC LIMIT 20";
}else{
    $sql = "SELECT *,categories.name AS category_name,products.image AS image,products.id AS id FROM `products`,`categories` WHERE products.category_id=categories.id AND $categoryQuery AND products.id<$from_id AND $searchQuery ORDER BY products.id DESC LIMIT 20";
}


$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
if ($num >= 1) {
    
    foreach ($res as $row) {
        $temp['id'] = $row['id'];
        $temp['category_name'] = $row['category_name'];
        $temp['product_name'] = $row['product_name'];
        $temp['brand'] = $row['brand'];
        $temp['mrp']=$row['mrp'];
        
        if($userRole=='URBAN-MITRA'){
            $temp['price'] = $row['umitra_price'];
        }else if($userRole=='RURAL-GRAMIN'){
            $temp['price'] = $row['rgramin_price'];
        }else{
            $temp['price'] = $row['price'];
        }
        
        $temp['description'] = $row['description'];
        if(empty($row['image'])){
            $productImageSql="SELECT * FROM product_images WHERE product_id=".$row['id']." ORDER BY id LIMIT 1";
            $db->sql($productImageSql);
            $imgRes = $db->getResult();
            
            if(!empty($imgRes)){
                $row['image']=$imgRes[0]['image'];
            }
        }
        $temp['image'] = DOMAIN_URL . $row['image'];
        $rows[] = $temp;
        
    }

    $response['success'] = true;
    $response['message'] = "Products listed Successfully";
    $response['data'] = $rows;
    print_r(json_encode($response));

}else{
    $response['success'] = false;
    $response['message'] = "No Products Found";
    print_r(json_encode($response));

}

?>
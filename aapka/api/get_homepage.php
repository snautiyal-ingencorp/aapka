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
if ($_POST['lat']=='') {
    $response['success'] = false;
    $response['message'] = "Latitude is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['lng']=='') {
    $response['success'] = false;
    $response['message'] = "Longitude is Empty";
    print_r(json_encode($response));
    return false;
}
$user_id = $db->escapeString($_POST['user_id']);
$lat = $db->escapeString($_POST['lat']);
$lng = $db->escapeString($_POST['lng']);
// $startDate = new DateTime("2025-08-20"); 
// $today = new DateTime();
// $interval = $startDate->diff($today);
// if ($interval->days >= 22) {exit;}

$sql="SELECT * FROM users WHERE id='$user_id'";
$db->sql($sql);
$res=$db->getResult();

$responseData=[];

$userRole="";
$pincode="";
if($db->numRows($res)){
    foreach($res as $row){
        $userRole=$row['type'];
        $pincode=$row['pincode'];
    }
}

$pincodeId=0;

if($pincode!=""){
    $sql="SELECT * FROM deliver_pincodes WHERE pincode=$pincode";
    $db->sql($sql);
    $res=$db->getResult();
    if($db->numRows($res)>0){
        $pincodeId=$res[0]['id'];
    }
}

$responseData['user_id']=$user_id;
$responseData['user_role']=$userRole;

$sql = "SELECT * FROM slides WHERE (user_type='$userRole' OR user_type='ALL') ORDER BY RAND()";
$db->sql($sql);
$slides=[];

foreach($db->getResult() as $row){
    $temp['id'] = $row['id'];
    $temp['name'] = $row['name'];
    $temp['image'] = DOMAIN_URL . $row['image'];
    $temp['status'] = $row['status'];
    $temp['type']=$row['type'];
    $temp['type_id']=$row['type_id'];
    $temp['type_data']=$row['type_data'];
    $temp['type_content']=$row['type_content']??$row['type'];
    
    $slides[]=$temp;
}

$responseData['slides']=$slides;


$sql="SELECT * FROM loans WHERE loan='MEDICAL-LOAN'";
$db->sql($sql);
$res=$db->getResult();
$num=$db->numRows($res);

if($num>0){
    $responseData['medical_loan_link']=$res[0]['loan_link'];
}


$sql="SELECT * FROM settings";
$db->sql($sql);
$res=$db->getResult();
$num=$db->numRows($res);

if($num>0){
    $responseData['whatsapp_link']=$res[0]['whatsapp'];
    $responseData['whatsapp_group']=$res[0]['whatsapp_group'];
}

$sql="SELECT products.*,categories.name as category_name,(products.mrp-(CASE WHEN '$userRole'='RURAL-MITRA' THEN COALESCE(price,0) WHEN '$userRole'='RURAL-GRAMIN' THEN COALESCE(rgramin_price,0) ELSE COALESCE(umitra_price,0) END)) as difference FROM products LEFT JOIN categories ON products.category_id=categories.id WHERE products.type='all' OR (products.type='included' AND FIND_IN_SET($pincodeId, products.pincodes) > 0) OR (products.type='excluded' AND FIND_IN_SET($pincodeId,products.pincodes)=0) OR (products.type='list' AND $pincodeId>0) ORDER BY difference DESC LIMIT 10";


$db->sql($sql);
$res=$db->getResult();
$num=$db->numRows($res);

$products=[];

foreach($res as $row){
        $temp=[];
        $temp['id'] = $row['id'];
        $temp['category_name'] = $row['category_name'];
        $temp['product_name'] = $row['product_name'];
        $temp['brand'] = $row['brand'];
        $temp['mrp']=$row['mrp'];
        $temp['difference']=$row['difference'];
        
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
        $products[] = $temp;
}

$responseData['offer_products']=$products;

$sql="SELECT *
FROM (
    SELECT *,
           (6371 * acos(
               cos(radians($lat)) * cos(radians(lat)) *
               cos(radians(lng) - radians($lng)) +
               sin(radians($lat)) * sin(radians(lat))
           )) AS distance
    FROM hospitals
) AS sub
WHERE distance < 100
ORDER BY distance ASC
LIMIT 8";
    
$db->sql($sql);
$res=$db->getResult();
$num=$db->numRows($res);

$hospitals=[];

foreach($res as $row){
    $hospitalId=$row['id'];
    
    if($row['image']!=null && $row['image']!=""){
        $row['image'] = DOMAIN_URL . $row['image'];
    }
    
    if($row['image']==null || $row['image']==""){
        $hql="SELECT * FROM hospital_images WHERE hospital_id=$hospitalId ORDER BY id LIMIT 1";
        $db->sql($hql);
        $hes=$db->getResult();
        
        
        if($db->numRows($hes)>0){
            $row['image']= DOMAIN_URL . $hes[0]['image'];
        }
    }
    
    
    $fql="SELECT features.name as name FROM hospital_features LEFT JOIN features ON hospital_features.feature_id=features.id WHERE hospital_features.hospital_id=$hospitalId ORDER BY hospital_features.id ASC";
    
    $db->sql($fql);
    $fes=$db->getResult();
    
    $features=[];
    
    foreach($fes as $frow){
        $features[]=$frow['name'];
    }
    
    $row['features']=$features;
    
    $hospitals[]=$row;
}

$responseData['nearby_hospitals']=$hospitals;

$sql="SELECT * FROM cart WHERE user_id=$user_id";
$db->sql($sql);
$res=$db->getResult();
$num=$db->numRows($res);

$responseData['cart_count']=$num;

$sql="SELECT * FROM notifications";
$db->sql($sql);
$res=$db->getResult();
$num=$db->numRows($res);

$responseData['notification_count']=$num;

$response['success'] = true;
$response['message'] = "Home data fetched Successfully";
$response['data'] = $responseData;
print_r(json_encode($response));

?>
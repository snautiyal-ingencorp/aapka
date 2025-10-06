<?php
session_start();

// set time for session timeout
$currentTime = time() + 25200;
$expired = 3600;

// if session not set go to login page
if (!isset($_SESSION['username'])) {
    header("location:index.php");
}

// if current time is more than session timeout back to login page
if ($currentTime > $_SESSION['timeout']) {
    session_destroy();
    header("location:index.php");
}

// destroy previous session timeout and create new one
unset($_SESSION['timeout']);
$_SESSION['timeout'] = $currentTime + $expired;

header('Access-Control-Allow-Origin: *');
header("Content-Type: application/json");
header("Expires: 0");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");


include_once('../includes/custom-functions.php');
$fn = new custom_functions;
include_once('../includes/crud.php');
include_once('../includes/variables.php');
$db = new Database();
$db->connect();

// if (isset($config['system_timezone']) && isset($config['system_timezone_gmt'])) {
//     date_default_timezone_set($config['system_timezone']);
//     $db->sql("SET `time_zone` = '" . $config['system_timezone_gmt'] . "'");
// } else {
    // date_default_timezone_set('Asia/Kolkata');
    // $db->sql("SET `time_zone` = '+05:30'");
// }

function addZero($num){
    $count=6-strlen($num);
    
    $zeros="";
    for($i=0;$i<$count;$i++){
        $zeros.="0";
    }
    
    return $zeros.$num;
}

if (isset($_GET['table']) && $_GET['table'] == 'users') {
    $offset = 0;
    $limit = 10;
    $where = '';
    $sort = 'id';
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($fn->xss_clean($_GET['offset']));
    if (isset($_GET['limit']))
        $limit = $db->escapeString($fn->xss_clean($_GET['limit']));

    if (isset($_GET['sort']))
        $sort = $db->escapeString($fn->xss_clean($_GET['sort']));
    if (isset($_GET['order']))
        $order = $db->escapeString($fn->xss_clean($_GET['order']));

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($fn->xss_clean($_GET['search']));
        $where .= "WHERE name like '%" . $search . "%' OR mobile like '%" . $search . "%'  OR pincode like '%" . $search . "%'  OR address like '%" . $search . "%'  OR district like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);

    }        
    $sql = "SELECT COUNT(`id`) as total FROM `users`" . $where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT * FROM users ". $where ." ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . "," . $limit;
    $db->sql($sql);
    $res = $db->getResult();

    $bulkData = array();
    $bulkData['total'] = $total;

    $rows = array();
    $tempRow = array();
    foreach ($res as $row) {

        $operate="";
        if($row['type']=='RURAL-MITRA' && $row['is_verified']==0){
            $operate=' <a href="users.php?uid=' . $row['id'] . '" class="label label-primary" title="Verify">Verify</a>';
        }

        $operate.= ' <button data-toggle="modal" data-target="#exampleModal" data-id="'.$row['id'].'" class="label label-info">Update Balance</button>';
        $operate.= ' <a onclick="delete_user(' . $row['id'] . ')" class="label label-secondary">Delete</a>';
        $tempRow['id'] = 'US'.addZero($row['id']);
        $tempRow['name'] = $row['name'];
        $tempRow['mobile'] = $row['mobile'];
        $tempRow['password'] = $row['password'];
        $tempRow['occupation'] = $row['occupation'];
        $tempRow['gender'] = $row['gender'];
        $tempRow['address'] = $row['address'];
        $tempRow['village'] = $row['village'];
        $tempRow['pincode'] = $row['pincode'];
        $tempRow['district'] = $row['district'];
        $tempRow['gst']=$row['gst'];
        $tempRow['balance'] = $row['balance'];
        $tempRow['type'] = $row['type'];
        $tempRow['registration_date']=$row['created_at'];
        if($row['type']=='RURAL-MITRA'){
            if($row['is_verified']==0){
                $tempRow['verification_status']="<p class='text text-danger'>Not verified</p>";
            }else{
                $tempRow['verification_status']="<p class='text text-success'>Verified</p>";
            }
        }else{
            $tempRow['verification_status']="-";
        }
        $tempRow['operate']=$operate;
        $rows[] = $tempRow;
        }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}

if (isset($_GET['table']) && $_GET['table'] == 'healthcards') {
    $offset = 0;
    $limit = 10;
    $where = ' WHERE health_cards.parent_id=-1';
    $sort = 'id';
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($fn->xss_clean($_GET['offset']));
    if (isset($_GET['limit']))
        $limit = $db->escapeString($fn->xss_clean($_GET['limit']));

    if (isset($_GET['sort']))
        $sort = $db->escapeString($fn->xss_clean($_GET['sort']));
    if (isset($_GET['order']))
        $order = $db->escapeString($fn->xss_clean($_GET['order']));

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($fn->xss_clean($_GET['search']));
        $where .= " AND (health_cards.card_no like '%" . $search . "%' OR health_cards.name like '%" . $search . "%'  OR health_cards.mobile like '%" . $search . "%'  OR health_cards.email like '%" . $search . "%'  OR health_cards.address like '%" . $search . "%') AND health_cards.status='VERIFIED'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);

    }        
    $sql = "SELECT COUNT(`id`) as total FROM `health_cards`" . $where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT health_cards.*,users.name as username FROM health_cards LEFT JOIN users ON health_cards.user_id=users.id ". $where ." ORDER BY " . "health_cards.". $sort . " " .$order . " LIMIT " . $offset . "," . $limit;
    
    $db->sql($sql);
    $res = $db->getResult();

    $bulkData = array();
    $bulkData['total'] = $total;

    $rows = array();
    $tempRow = array();
    foreach ($res as $row) {

        $operate=' <a href="view-healthcard.php?id=' . $row['id'] . '" class="label label-primary" title="View">View</a>';
        $operate.= ' <a onclick="delete_healthcard(' . $row['id'] . ')" class="label label-secondary">Delete</a>';
        $tempRow['id'] = $row['id'];
        $tempRow['username'] = $row['username'];
        $tempRow['card'] = $row['card_no'];
        $tempRow['name'] = $row['name'];
        $tempRow['mobile'] = $row['mobile'];
        $tempRow['email'] = $row['email'];
        $tempRow['address'] = $row['address'];
        $tempRow['registration_date']=$row['created_at'];
        $tempRow['operate']=$operate;
        $rows[] = $tempRow;
        }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}


if (isset($_GET['table']) && $_GET['table'] == 'healthcard-members') {
    $offset = 0;
    $limit = 10;
    $parentId=$_GET['id'];
    $where = "parent_id=$parentId";
    $sort = 'id';
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($fn->xss_clean($_GET['offset']));
    if (isset($_GET['limit']))
        $limit = $db->escapeString($fn->xss_clean($_GET['limit']));

    if (isset($_GET['sort']))
        $sort = $db->escapeString($fn->xss_clean($_GET['sort']));
    if (isset($_GET['order']))
        $order = $db->escapeString($fn->xss_clean($_GET['order']));

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($fn->xss_clean($_GET['search']));
        $where .= " AND WHERE (name like '%" . $search . "%' OR relation like '%" . $search . "%')";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);

    }        

    $sql = "SELECT * FROM health_cards WHERE ". $where ." ORDER BY " . $sort . " " .$order . " LIMIT " . $offset . "," . $limit;
        
    $db->sql($sql);
    $res = $db->getResult();


    $bulkData = array();

    $rows = array();
    $tempRow = array();
    foreach ($res as $row) {

        $tempRow['id'] = $row['id'];
        $tempRow['name'] = $row['name'];
        $tempRow['relation'] = $row['relation'];
        $tempRow['age'] = $row['age'];
        $tempRow['diabetic'] = $row['diabetic'];
        $tempRow['disease'] = $row['disease'];
        $tempRow['coupon_code'] = $row['coupon_code'];
        $tempRow['total_charge'] = $row['total_charge'];
        $tempRow['paid_total'] = $row['paid_total'];
        $tempRow['status'] = $row['status'];
        $tempRow['date_time'] = $row['created_at'];
        $rows[] = $tempRow;
        }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}

if (isset($_GET['table']) && $_GET['table'] == 'addresses') {
    $offset = 0;
    $limit = 10;
    $where = '';
    $sort = 'id';
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($fn->xss_clean($_GET['offset']));
    if (isset($_GET['limit']))
        $limit = $db->escapeString($fn->xss_clean($_GET['limit']));

    if (isset($_GET['sort']))
        $sort = $db->escapeString($fn->xss_clean($_GET['sort']));
    if (isset($_GET['order']))
        $order = $db->escapeString($fn->xss_clean($_GET['order']));

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($fn->xss_clean($_GET['search']));
        $where .= "WHERE name like '%" . $search . "%' OR address like '%" . $search . "%' OR city like '%" . $search . "%' OR pincode like '%" . $search . "%' OR state like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);

    }        
    $sql = "SELECT COUNT(`id`) as total FROM `addresses`" . $where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT * FROM addresses ". $where ." ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . "," . $limit;
    $db->sql($sql);
    $res = $db->getResult();

    $bulkData = array();
    $bulkData['total'] = $total;

    $rows = array();
    $tempRow = array();
    foreach ($res as $row) {

        $operate = '<a href="view-address.php?id=' . $row['id'] . '" class="label label-primary" title="View">View</a>';
        $tempRow['id'] = $row['id'];
        $tempRow['user_id'] = $row['user_id'];
        $tempRow['address'] = $row['address'];
        $tempRow['landmark'] = $row['landmark'];
        $tempRow['city'] = $row['city'];
        $tempRow['district'] = $row['district'];
        $tempRow['pincode'] = $row['pincode'];
        $tempRow['state'] = $row['state'];
        $tempRow['country'] = $row['country'];
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
        }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}
if (isset($_GET['table']) && $_GET['table'] == 'categories') {

    $offset = 0;
    $limit = 10;
    $where = '';
    $sort = 'id';
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($_GET['offset']);
    if (isset($_GET['limit']))
        $limit = $db->escapeString($_GET['limit']);
    if (isset($_GET['sort']))
        $sort = $db->escapeString($_GET['sort']);
    if (isset($_GET['order']))
        $order = $db->escapeString($_GET['order']);

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($_GET['search']);
        $where .= "WHERE name like '%" . $search . "%' OR id like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);
    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }
    $sql = "SELECT COUNT(`id`) as total FROM `categories` ";
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];
   
    $sql = "SELECT * FROM categories " . $where . " ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . ", " . $limit;
    $db->sql($sql);
    $res = $db->getResult();

    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

        
        $operate = ' <a href="edit-category.php?id=' . $row['id'] . '" class="label label-primary">Edit</a>';
        //$operate = ' <a class="btn-xs btn-danger" href="delete-category.php?id=' . $row['id'] . '"><i class="fa fa-trash-o"></i>Delete</a>';

        $tempRow['id'] = $row['id'];
        $tempRow['name'] = $row['name'];
        if(!empty($row['image'])){
            $tempRow['image'] = "<a data-lightbox='category' href='" . $row['image'] . "' data-caption='" . $row['name'] . "'><img src='" . $row['image'] . "' title='" . $row['name'] . "' height='50' /></a>";

        }else{
            $tempRow['image'] = 'No Image';

        }
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}
if (isset($_GET['table']) && $_GET['table'] == 'products') {

    $offset = 0;
    $limit = 10;
    $where = '';
    $sort = 'id';
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($_GET['offset']);
    if (isset($_GET['limit']))
        $limit = $db->escapeString($_GET['limit']);
    if (isset($_GET['sort']))
        $sort = $db->escapeString($_GET['sort']);
    if (isset($_GET['order']))
        $order = $db->escapeString($_GET['order']);

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($_GET['search']);
        $where .= "WHERE product_name like '%" . $search . "%' OR id like '%" . $search . "%'OR category_id like '%" . $search . "%'OR brand like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);
    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }
    $sql = "SELECT COUNT(`id`) as total FROM `products` ";
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];
   
    $sql = "SELECT * FROM products " . $where . " ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . ", " . $limit;
    $db->sql($sql);
    $res = $db->getResult();

    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

        $operate = ' <a href="edit-product.php?id=' . $row['id'] . '" class="label label-primary">Edit</a>';
        $operate .= ' <a onclick="delete_product(' . $row['id'] . ')" class="label label-secondary">Delete</a>';
        $tempRow['id'] = $row['id'];
        $tempRow['category_id'] = $row['category_id'];
        $tempRow['product_name'] = $row['product_name'];
        $tempRow['brand'] = $row['brand'];
        $tempRow['mrp'] = $row['mrp'];
        $tempRow['price'] = $row['price'];
        $tempRow['rgramin_price']=$row['rgramin_price'];
        $tempRow['umitra_price']=$row['umitra_price'];
        $tempRow['description'] = $row['description'];
        $tempRow['gst']=$row['gst'];
        if(empty($row['image'])){
            $productImageSql="SELECT * FROM product_images WHERE product_id=".$row['id']." ORDER BY id LIMIT 1";
            $db->sql($productImageSql);
            $imgRes = $db->getResult();
            
            if(!empty($imgRes)){
                $row['image']=$imgRes[0]['image'];
            }
        }
        if(!empty($row['image'])){
            $tempRow['image'] = "<a data-lightbox='category' href='" . $row['image'] . "' data-caption='" . $row['image'] . "'><img src='" . $row['image'] . "' title='" . $row['image'] . "' height='50' /></a>";

        }else{
            $tempRow['image'] = 'No Image';

        }
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}
if (isset($_GET['table']) && $_GET['table'] == 'slides') {

    $offset = 0;
    $limit = 10;
    $sort = 'id';
    $order = 'DESC';
    $where = '';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($fn->xss_clean($_GET['offset']));
    if (isset($_GET['limit']))
        $limit = $db->escapeString($fn->xss_clean($_GET['limit']));

    if (isset($_GET['sort']))
        $sort = $db->escapeString($fn->xss_clean($_GET['sort']));
    if (isset($_GET['order']))
        $order = $db->escapeString($fn->xss_clean($_GET['order']));

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($fn->xss_clean($_GET['search']));
        $where .= "WHERE name like '%" . $search . "%' OR status like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);

    }
    $sql = "SELECT COUNT(`id`) as total FROM `slides` ";
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT * FROM `slides` ". $where ." ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . "," . $limit;
    $db->sql($sql);
    $res = $db->getResult();

    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {
        $operate = ' <a  href="edit-slide.php?id=' . $row['id'] . '" class="label label-primary">Edit</a>';
        $operate .= ' <a onclick="delete_slide(' . $row['id'] . ')" class="label label-secondary">Delete</a>';
        $tempRow['id'] = $row['id'];
        $tempRow['name'] = $row['name'];
        if(!empty($row['image'])){
            $tempRow['image'] = "<a data-lightbox='category' href='" . $row['image'] . "' data-caption='" . $row['name'] . "'><img src='" . $row['image'] . "' title='" . $row['name'] . "' height='50' /></a>";

        }else{
            $tempRow['image'] = 'No Image';

        }
        $tempRow['status'] = $row['status'];
        if ($row['status'] == 1)
            $tempRow['status'] = "<p class='text text-success'> Active</p>";
        else 
            $tempRow['status'] = "<p class='text text-danger'>Inactive</p>";
        $tempRow['user_type']=$row['user_type'];
       $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}

if (isset($_GET['table']) && $_GET['table'] == 'orders') {

    $offset = 0;
    $limit = 10;
    $sort = 'id';
    $order = 'DESC';
    $where = '';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($fn->xss_clean($_GET['offset']));
    if (isset($_GET['limit']))
        $limit = $db->escapeString($fn->xss_clean($_GET['limit']));

    if (isset($_GET['sort']))
        $sort = $db->escapeString($fn->xss_clean($_GET['sort']));
    if (isset($_GET['order']))
        $order = $db->escapeString($fn->xss_clean($_GET['order']));

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($fn->xss_clean($_GET['search']));
        $where .= "WHERE (p.product_name like '%" . $search . "%' OR p.brand like '%" . $search . "%' OR o.status like '%" . $search . "%' OR u.mobile like '%" . $search . "%' OR u.name like '%" . $search . "%') AND o.status !='Pending'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }

    $join = "LEFT JOIN `users` u ON o.user_id = u.id";

    $sql = "SELECT COUNT(o.id) as `total` FROM `orders` o $join " . $where . "";
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT o.id AS id,o.*,o.status AS status,u.name AS user_name,u.mobile FROM `orders` o  $join 
             $where ORDER BY $sort $order LIMIT $offset, $limit";
    $db->sql($sql);
    $res = $db->getResult();
    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

        if($row['status']=='Ordered'||$row['status']=='0'){
            $operate = ' <a href="orders.php?oid=' . $row['id'] . '&status='.$row['status'].'" class="label label-primary" title="Confirm">Confirm</a>';
        }else if($row['status']=='1'){
            $operate = ' <a href="orders.php?oid=' . $row['id'] . '&status='.$row['status'].'" class="label label-primary" title="Complete">Complete</a>';
        }else{
            $operate="";
        }
        $operate .= ' <a href="view-order.php?id=' . $row['id'] . '" class="label label-primary" title="View">View</a>';
        $operate .=' <a onclick="delete_order(' . $row['id'] . ')" class="label label-secondary" title="Delete">Delete</a>';
        $tempRow['id'] = 'OD'.addZero($row['id']);
        $tempRow['order_date'] = $row['order_date'];
        $tempRow['user_name'] = $row['user_name'];
        $tempRow['mobile'] = $row['mobile'];
        // $tempRow['product_name'] = $row['product_name'];
        // $tempRow['brand'] = $row['brand'];
        $tempRow['total'] = $row['total'];
        $tempRow['delivery_charge']=$row['delivery_charges'];
        $tempRow['discount']=$row['discount'];
        $tempRow['gst_total']=$row['gst_total'];
        $tempRow['grand_total']=ceil($row['total']+$row['delivery_charges']+$row['gst_total']-$row['discount']);
        $tempRow['method'] = $row['method'];
        // if(!empty($row['image'])){
        //     $tempRow['image'] = "<a data-lightbox='category' href='" . $row['image'] . "' data-caption='" . $row['name'] . "'><img src='" . $row['image'] . "' title='" . $row['name'] . "' height='50' /></a>";

        // }else{
        //     $tempRow['image'] = 'No Image';

        // }
        if ($row['status']=='Ordered'||$row['status']=='0')
            $tempRow['status'] = "<p class='text text-info'>Booked</p>";
        else if($row['status'] == 1)
            $tempRow['status'] = "<p class='text text-success'>Confirmed</p>";
        else if($row['status']=='Pending')
            $tempRow['status'] = "<p class='text text-warning'>Pending</p>";
        else if($row['status']==2 || $row['status']=='Completed')
            $tempRow['status'] = "<p class='text text-danger'>Completed</p>";
        else
            $tempRow['status']="";

         $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}

if (isset($_GET['table']) && $_GET['table'] == 'insurances') {

    $offset = 0;
    $limit = 10;
    $sort = 'id';
    $order = 'DESC';
    $where = '';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($fn->xss_clean($_GET['offset']));
    if (isset($_GET['limit']))
        $limit = $db->escapeString($fn->xss_clean($_GET['limit']));

    if (isset($_GET['sort']))
        $sort = $db->escapeString($fn->xss_clean($_GET['sort']));
    if (isset($_GET['order']))
        $order = $db->escapeString($fn->xss_clean($_GET['order']));

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($fn->xss_clean($_GET['search']));
        $where .= "WHERE name like '%" . $search . "%' OR phone like '%" . $search . "%' OR productName like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }
    
    $sql = "SELECT COUNT(`id`) as total FROM `insurance` ".$where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT * FROM `insurance` $where ORDER BY $sort $order LIMIT $offset, $limit";
    $db->sql($sql);
    $res = $db->getResult();
    $bulkData = array();
    $bulkData['total']=$total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

        $tempRow['id'] = $row['id'];
        $tempRow['user_name'] = $row['name'];
        $tempRow['mobile'] = $row['phone'];
        $tempRow['product_name'] = $row['productName'];
        $tempRow['margin'] = $row['vleMargin'];
        $tempRow['amount'] = $row['amount'];
        $tempRow['status'] = $row['lead_status'];
        $tempRow['datetime'] = $row['created_at'];
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}


if (isset($_GET['table']) && $_GET['table'] == 'appointments') {

    $offset = 0;
    $limit = 10;
    $sort = 'id';
    $order = 'DESC';
    $where = '';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($fn->xss_clean($_GET['offset']));
    if (isset($_GET['limit']))
        $limit = $db->escapeString($fn->xss_clean($_GET['limit']));

    if (isset($_GET['sort']))
        $sort = $db->escapeString($fn->xss_clean($_GET['sort']));
    if (isset($_GET['order']))
        $order = $db->escapeString($fn->xss_clean($_GET['order']));

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($fn->xss_clean($_GET['search']));
        $where .= "WHERE (name like '%" . $search . "%' OR doctor_id like '%" . $search . "%' OR mobile like '%" . $search . "%' OR place like '%" . $search . "%' OR disease like '%" . $search . "%') AND stauts='Success'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);

    }
    $sql = "SELECT COUNT(`id`) as total FROM `appointments` ";
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT * FROM `appointments` ". $where ." ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . "," . $limit;
    $db->sql($sql);
    $res = $db->getResult();

        
    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

        if($row['file_link']!=null&&$row['file_link']!=''){
           $fileLink="<a href='".$row['file_link']."' target='_blank' class='label label-primary' title='Download'>Download File</a>"; 
        }else{
            $fileLink="No file";
        }
        

        $tempRow['id'] = 'AP'.addZero($row['id']);
        $tempRow['doctor_id'] = $row['doctor_id'];
        $tempRow['name'] = $row['name'];
        $tempRow['mobile'] = $row['mobile'];
        $tempRow['age'] = $row['age'];
        $tempRow['disease'] = $row['disease'];
        $tempRow['place'] = $row['place'];
        $tempRow['description'] = $row['description'];
        $tempRow['file_link']=$fileLink;
        $tempRow['appointment_date'] = $row['appointment_date'];
        $tempRow['appointment_time'] = $row['appointment_time'];
        $tempRow['fee']=$row['fee'];
        $tempRow['coupon_amount']=$row['coupon_amount'];
        $tempRow['total']=$row['total'];
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}
if (isset($_GET['table']) && $_GET['table'] == 'doctors') {

    $offset = 0;
    $limit = 10;
    $sort = 'id';
    $order = 'DESC';
    $where = '';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($fn->xss_clean($_GET['offset']));
    if (isset($_GET['limit']))
        $limit = $db->escapeString($fn->xss_clean($_GET['limit']));

    if (isset($_GET['sort']))
        $sort = $db->escapeString($fn->xss_clean($_GET['sort']));
    if (isset($_GET['order']))
        $order = $db->escapeString($fn->xss_clean($_GET['order']));

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($fn->xss_clean($_GET['search']));
        $where .= "WHERE name like '%" . $search . "%' OR role like '%" . $search . "%' OR fees like '%" . $search . "%'  OR mobile like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);

    }
    $sql = "SELECT COUNT(`id`) as total FROM `doctors` ";
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT * FROM `doctors` ". $where ." ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . "," . $limit;
    $db->sql($sql);
    $res = $db->getResult();

        
    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

        $operate = ' <a href="edit-doctor.php?id=' . $row['id'] . '" class="label label-primary">Edit</a>';
        $tempRow['id'] = $row['id'];
        $tempRow['name'] = $row['name'];
        $tempRow['role'] = $row['role'];
        $tempRow['mobile'] = $row['mobile'];
        $tempRow['experience'] = $row['experience'];
        $tempRow['mrp']=$row['mrp'];
        $tempRow['fees'] = $row['fees'];
        $tempRow['rgramin_fee']=$row['rgramin_fee'];
        $tempRow['umitra_fee']=$row['umitra_fee'];
        if(!empty($row['image'])){
            $tempRow['image'] = "<a data-lightbox='category' href='" . $row['image'] . "' data-caption='" . $row['name'] . "'><img src='" . $row['image'] . "' title='" . $row['name'] . "' height='50' /></a>";

        }else{
            $tempRow['image'] = 'No Image';

        }
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}

if (isset($_GET['table']) && $_GET['table'] == 'wallet_transactions') {

    $offset = 0;
    $limit = 10;
    $where = '';
    $sort = 'id';
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($_GET['offset']);
    if (isset($_GET['limit']))
        $limit = $db->escapeString($_GET['limit']);
    if (isset($_GET['sort']))
        $sort = $db->escapeString($_GET['sort']);
    if (isset($_GET['order']))
        $order = $db->escapeString($_GET['order']);

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($_GET['search']);
        $where .= "WHERE (user_id like '%" . $search . "%' OR type like '%" . $search . "%'OR amount like '%" . $search . "%'OR date like '%" . $search . "%') AND status!='PENDING'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);
    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }
    $sql = "SELECT COUNT(`id`) as total FROM `wallet_transactions` ";
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];
   
    $sql = "SELECT *,wallet_transactions.id as id FROM wallet_transactions,users WHERE users.id=wallet_transactions.user_id";
    $db->sql($sql);
    $res = $db->getResult();

    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

        
        $tempRow['id'] = $row['id'];
        $tempRow['name'] = $row['name'];
        $tempRow['mobile'] = $row['mobile'];
        $tempRow['date'] = $row['date'];
        $tempRow['amount'] = $row['amount'];
        $tempRow['type'] = $row['type'];
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}
if (isset($_GET['table']) && $_GET['table'] == 'notifications') {
    $offset = 0;
    $limit = 10;
    $sort = 'id';
    $order = 'DESC';
    $where = '';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($fn->xss_clean($_GET['offset']));
    if (isset($_GET['limit']))
        $limit = $db->escapeString($fn->xss_clean($_GET['limit']));

    if (isset($_GET['sort']))
        $sort = $db->escapeString($fn->xss_clean($_GET['sort']));
    if (isset($_GET['order']))
        $order = $db->escapeString($fn->xss_clean($_GET['order']));

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($fn->xss_clean($_GET['search']));
        $where .= "WHERE title like '%" . $search . "%' OR description like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);

    }
    $sql = "SELECT COUNT(`id`) as total FROM `notifications` ";
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT * FROM `notifications` ". $where ." ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . "," . $limit;
    $db->sql($sql);
    $res = $db->getResult();

        
    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();
    foreach ($res as $row) {

        $tempRow['id'] = $row['id'];
        $tempRow['title'] = $row['title'];
        $tempRow['description'] = $row['description'];
        $rows[] = $tempRow;
    }
$bulkData['rows'] = $rows;
print_r(json_encode($bulkData));
}

//pincodes table goes here
if (isset($_GET['table']) && $_GET['table'] == 'pincodes') {

    $offset = 0;
    $limit = 10;
    $where = '';
    $sort = 'id';
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($_GET['offset']);
    if (isset($_GET['limit']))
        $limit = $db->escapeString($_GET['limit']);
    if (isset($_GET['sort']))
        $sort = $db->escapeString($_GET['sort']);
    if (isset($_GET['order']))
        $order = $db->escapeString($_GET['order']);

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($_GET['search']);
        $where .= "WHERE id like '%" . $search . "%' OR pincode like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);
    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }
    $sql = "SELECT COUNT(`id`) as total FROM `deliver_pincodes` ";
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];
   
    $sql = "SELECT * FROM deliver_pincodes " . $where . " ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . ", " . $limit;
    $db->sql($sql);
    $res = $db->getResult();

    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

        
        $operate = ' <a href="edit-pincode.php?id=' . $row['id'] . '" class="label label-primary">Edit</a>';
        $operate .= ' <a onclick="delete_pincode(' . $row['id'] . ')" class="label label-secondary">Delete</a>';
        $tempRow['id'] = $row['id'];
        $tempRow['pincode'] = $row['pincode'];
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}

if (isset($_GET['table']) && $_GET['table'] == 'warranties') {
    $offset = 0;
    $limit = 10;
    $where = '';
    $sort = 'id';
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($fn->xss_clean($_GET['offset']));
    if (isset($_GET['limit']))
        $limit = $db->escapeString($fn->xss_clean($_GET['limit']));

    if (isset($_GET['sort']))
        $sort = $db->escapeString($fn->xss_clean($_GET['sort']));
    if (isset($_GET['order']))
        $order = $db->escapeString($fn->xss_clean($_GET['order']));

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($fn->xss_clean($_GET['search']));
        $where .= "WHERE warranties.product_name like '%" . $search . "%' OR warranties.health_card_number like '%" . $search . "%'  OR warranties.customer_name like '%" . $search . "%'  OR warranties.customer_phone like '%" . $search . "%'  OR warranties.address like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);

    }        
    $sql = "SELECT COUNT(`id`) as total FROM `warranties`" . $where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT warranties.*,users.name as username FROM warranties LEFT JOIN users ON warranties.user_id=users.id". $where ." ORDER BY " . "warranties.". $sort . " " .$order . " LIMIT " . $offset . "," . $limit;
    $db->sql($sql);
    $res = $db->getResult();

    $bulkData = array();
    $bulkData['total'] = $total;

    $rows = array();
    $tempRow = array();
    foreach ($res as $row) {

        if($row['status']=='Applied'){
            $operate = ' <a href="warranties.php?oid=' . $row['id'] . '&status='."Claimed".'" class="label label-primary" title="Claimed">Claimed</a>';
            $operate .= ' <a href="warranties.php?oid=' . $row['id'] . '&status='."Rejected".'" class="label label-primary" title="Rejected">Rejected</a>';
        }else{
            $operate="";
        }
        $operate .= ' <a href="view-warranty.php?id=' . $row['id'] . '" class="label label-primary" title="View">View</a>';
        $operate .= ' <a onclick="delete_warranty(' . $row['id'] . ')" class="label label-secondary">Delete</a>';
        $tempRow['id'] = $row['id'];
        $tempRow['ordernumber']='OD'.addZero($row['order_number']);
        $tempRow['username'] = $row['username'];
        $tempRow['productname'] = $row['product_name'];
        $tempRow['card'] = $row['health_card_number'];
        $tempRow['customername'] = $row['customer_name'];
        $tempRow['customerphone'] = $row['customer_phone'];
        $tempRow['dateofpurchase'] = $row['date_of_purchase'];
        $tempRow['address'] = $row['address'];
        $tempRow['status'] = $row['status'];
        $tempRow['date'] = $row['created_at'];
        $tempRow['operate']=$operate;
        $rows[] = $tempRow;
        }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}


if (isset($_GET['table']) && $_GET['table'] == 'complaints') {
    $offset = 0;
    $limit = 10;
    $where = '';
    $sort = 'id';
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($fn->xss_clean($_GET['offset']));
    if (isset($_GET['limit']))
        $limit = $db->escapeString($fn->xss_clean($_GET['limit']));

    if (isset($_GET['sort']))
        $sort = $db->escapeString($fn->xss_clean($_GET['sort']));
    if (isset($_GET['order']))
        $order = $db->escapeString($fn->xss_clean($_GET['order']));

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($fn->xss_clean($_GET['search']));
        $where .= "WHERE complaints.product_name like '%" . $search . "%' OR complaints.health_card_number like '%" . $search . "%'  OR complaints.customer_name like '%" . $search . "%'  OR complaints.customer_phone like '%" . $search . "%'  OR complaints.address like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);

    }        
    $sql = "SELECT COUNT(`id`) as total FROM `complaints`" . $where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT complaints.*,users.name as username FROM complaints LEFT JOIN users ON complaints.user_id=users.id". $where ." ORDER BY " . "complaints.". $sort . " " .$order . " LIMIT " . $offset . "," . $limit;
    $db->sql($sql);
    $res = $db->getResult();

    $bulkData = array();
    $bulkData['total'] = $total;

    $rows = array();
    $tempRow = array();
    foreach ($res as $row) {

        if($row['status']=='In Process'){
            $operate = ' <a href="complaints.php?oid=' . $row['id'] . '&status='.$row['status'].'" class="label label-primary" title="Resolved">Resolved</a>';
        }else{
            $operate="";
        }
        $operate .= ' <a href="view-complaint.php?id=' . $row['id'] . '" class="label label-primary" title="View">View</a>';
        $operate .= ' <a onclick="delete_complaint(' . $row['id'] . ')" class="label label-secondary">Delete</a>';
        $tempRow['id'] = $row['id'];
        $tempRow['username'] = $row['username'];
        $tempRow['orderno'] = 'OD'.addZero($row['order_number']);
        $tempRow['card'] = $row['health_card_number'];
        $tempRow['productname'] = $row['product_name'];
        $tempRow['customername'] = $row['customer_name'];
        $tempRow['customerphone'] = $row['customer_phone'];
        $tempRow['address'] = $row['address'];
        $tempRow['dateofpurchase'] = $row['date_of_purchase'];
        $tempRow['complaintdetail'] = $row['complaint_details'];
        $tempRow['status'] = $row['status'];
        $tempRow['statusdate'] = $row['status_at'];
        $tempRow['date'] = $row['created_at'];
        $tempRow['operate']=$operate;
        $rows[] = $tempRow;
        }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}

if (isset($_GET['table']) && $_GET['table'] == 'order-products') {

    $order_id=$_GET['id'];
    $offset = 0;
    $limit = 10;
    $sort = 'id';
    $order = 'DESC';
    $where = "WHERE o.order_id='$order_id' ";
    if (isset($_GET['offset']))
        $offset = $db->escapeString($fn->xss_clean($_GET['offset']));
    if (isset($_GET['limit']))
        $limit = $db->escapeString($fn->xss_clean($_GET['limit']));

    if (isset($_GET['sort']))
        $sort = $db->escapeString($fn->xss_clean($_GET['sort']));
    if (isset($_GET['order']))
        $order = $db->escapeString($fn->xss_clean($_GET['order']));

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($fn->xss_clean($_GET['search']));
        $where .= "AND p.product_name like '%" . $search . "%' OR p.brand like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }

    $join = "LEFT JOIN `products` p ON o.product_id = p.id";
    
    $sql = "SELECT COUNT(o.id) as total FROM `order_items` o ".$join.' '.$where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT o.id AS id,o.*,p.product_name,p.price,p.brand,p.image FROM `order_items` o  $join 
             $where ORDER BY $sort $order LIMIT $offset, $limit";
    $db->sql($sql);
    $res = $db->getResult();
    $bulkData = array();
    $bulkData['total']=$total;

    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

        $tempRow['id'] = $row['id'];
        $tempRow['name'] = $row['product_name'];
        $tempRow['brand'] = $row['brand'];
        $tempRow['mobile'] = $row['mobile'];
        $tempRow['mrp'] = $row['mrp'];
        $tempRow['price']=$row['price'];
        $tempRow['quantity']=$row['quantity'];
        $tempRow['gst']=$row['gst'];
        $tempRow['total']=$row['total'];
        $tempRow['gst_total']=$row['gst_amount'];
        $tempRow['grand_total']=$row['total']+$row['gst_amount'];

        if(!empty($row['image'])){
            $tempRow['image'] = "<a data-lightbox='category' href='" . $row['image'] . "' data-caption='" . $row['product_name'] . "'><img src='" . $row['image'] . "' title='" . $row['product_name'] . "' height='50' /></a>";

        }else{
            $tempRow['image'] = 'No Image';

        }
        
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}


if (isset($_GET['table']) && $_GET['table'] == 'coupons') {

    $offset = 0;
    $limit = 10;
    $sort = 'id';
    $order = 'DESC';
    $where = '';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($fn->xss_clean($_GET['offset']));
    if (isset($_GET['limit']))
        $limit = $db->escapeString($fn->xss_clean($_GET['limit']));

    if (isset($_GET['sort']))
        $sort = $db->escapeString($fn->xss_clean($_GET['sort']));
    if (isset($_GET['order']))
        $order = $db->escapeString($fn->xss_clean($_GET['order']));

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($fn->xss_clean($_GET['search']));
        $where .= "WHERE coupon_code like '%" . $search . "%' OR type like '%" . $search . "%' OR expiry_date like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);

    }
    
    $sql = "SELECT COUNT(`id`) as total FROM `coupons` ".$where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT * FROM `coupons` ". $where ." ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . "," . $limit;
    $db->sql($sql);
    $res = $db->getResult();

    $bulkData = array();
    $bulkData['total']=$total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {
        $operate = ' <a  href="edit-coupon.php?id=' . $row['id'] . '" class="label label-primary">Edit</a>';
        $operate .= ' <a onclick="delete_coupon(' . $row['id'] . ')" class="label label-secondary">Delete</a>';
        $tempRow['id'] = $row['id'];
        $tempRow['coupon_code'] = $row['coupon_code'];
        $tempRow['amount'] = $row['amount'];
        $tempRow['min_amount']=$row['min_amount'];
        $tempRow['type'] = $row['type'];
        $tempRow['expiry_date'] = $row['expiry_date'];
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}

if (isset($_GET['table']) && $_GET['table'] == 'labs') {

    $offset = 0;
    $limit = 10;
    $sort = 'id';
    $order = 'DESC';
    $where = '';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($fn->xss_clean($_GET['offset']));
    if (isset($_GET['limit']))
        $limit = $db->escapeString($fn->xss_clean($_GET['limit']));

    if (isset($_GET['sort']))
        $sort = $db->escapeString($fn->xss_clean($_GET['sort']));
    if (isset($_GET['order']))
        $order = $db->escapeString($fn->xss_clean($_GET['order']));

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($fn->xss_clean($_GET['search']));
        $where .= "WHERE name like '%" . $search . "%' OR address like '%" . $search . "%' OR mobile like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);

    }
    
    $sql = "SELECT COUNT(`id`) as total FROM `labs` ".$where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT * FROM `labs` ". $where ." ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . "," . $limit;
    $db->sql($sql);
    $res = $db->getResult();

    $bulkData = array();
    $bulkData['total']=$total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {
        $operate = ' <a  href="edit-lab.php?id=' . $row['id'] . '" class="label label-primary">Edit</a>';
        $operate .= ' <a onclick="delete_lab(' . $row['id'] . ')" class="label label-secondary">Delete</a>';
        $tempRow['id'] = $row['id'];
        $tempRow['name'] = $row['name'];
        $tempRow['address'] = $row['address'];
        $tempRow['mobile']=$row['mobile'];
        
        if(!empty($row['image'])){
            $tempRow['image'] = "<a data-lightbox='category' href='" . $row['image'] . "' data-caption='" . $row['image'] . "'><img src='" . $row['image'] . "' title='" . $row['image'] . "' height='50' /></a>";

        }else{
            $tempRow['image'] = 'No Image';

        }
        $tempRow['created_date'] = $row['created_at'];
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}


if (isset($_GET['table']) && $_GET['table'] == 'tests') {

    $offset = 0;
    $limit = 10;
    $sort = 'id';
    $order = 'DESC';
    $where = '';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($fn->xss_clean($_GET['offset']));
    if (isset($_GET['limit']))
        $limit = $db->escapeString($fn->xss_clean($_GET['limit']));

    if (isset($_GET['sort']))
        $sort = $db->escapeString($fn->xss_clean($_GET['sort']));
    if (isset($_GET['order']))
        $order = $db->escapeString($fn->xss_clean($_GET['order']));

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($fn->xss_clean($_GET['search']));
        $where .= "WHERE name like '%" . $search . "%' OR description like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);

    }

    $sql = "SELECT COUNT(`id`) as total FROM `tests` ".$where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT * FROM `tests` ". $where ." ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . "," . $limit;
    $db->sql($sql);
    $res = $db->getResult();

    $bulkData = array();
    $bulkData['total']=$total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {
        $operate = ' <a  href="edit-test.php?id=' . $row['id'] . '" class="label label-primary">Edit</a>';
        $operate .= ' <a onclick="delete_test(' . $row['id'] . ')" class="label label-secondary">Delete</a>';
        $tempRow['id'] = $row['id'];
        $tempRow['name'] = $row['name'];
        $tempRow['description'] = $row['description'];
        
        if(!empty($row['image'])){
            $tempRow['image'] = "<a data-lightbox='category' href='" . $row['image'] . "' data-caption='" . $row['image'] . "'><img src='" . $row['image'] . "' title='" . $row['image'] . "' height='50' /></a>";

        }else{
            $tempRow['image'] = 'No Image';

        }
        $tempRow['created_date'] = $row['created_at'];
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}

if (isset($_GET['table']) && $_GET['table'] == 'lab-tests') {

    $offset = 0;
    $limit = 10;
    $sort = 'id';
    $order = 'DESC';
    $where = 'WHERE lab_id='.$_GET['lab_id'];
    if (isset($_GET['offset']))
        $offset = $db->escapeString($fn->xss_clean($_GET['offset']));
    if (isset($_GET['limit']))
        $limit = $db->escapeString($fn->xss_clean($_GET['limit']));

    if (isset($_GET['sort']))
        $sort = $db->escapeString($fn->xss_clean($_GET['sort']));
    if (isset($_GET['order']))
        $order = $db->escapeString($fn->xss_clean($_GET['order']));

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($fn->xss_clean($_GET['search']));
        $where .= " AND tests.name like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);

    }
    
    $sql = "SELECT COUNT(lab_tests.id) as total FROM `lab_tests` LEFT JOIN `tests` ON lab_tests.test_id=tests.id ".$where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT tests.name,lab_tests.* FROM `lab_tests` LEFT JOIN `tests` ON lab_tests.test_id=tests.id ". $where ." ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . "," . $limit;
    $db->sql($sql);
    $res = $db->getResult();

    $bulkData = array();
    $bulkData['total']=$total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {
        $operate = ' <a  href="edit-lab-test.php?id=' . $row['id'].'&lab_id='.$row['lab_id'] . '" class="label label-primary">Edit</a>';
        $operate .= ' <a onclick="delete_lab_test(' . $row['id'].','.$row['lab_id'] . ')" class="label label-secondary">Delete</a>';
        $tempRow['id'] = $row['id'];
        $tempRow['test_id']=$row['test_id'];
        $tempRow['name'] = $row['name'];
        $tempRow['mrp']=$row['mrp'];
        $tempRow['price'] = $row['price'];
        $tempRow['rgramin_price']=$row['rgramin_price'];
        $tempRow['umitra_price']=$row['umitra_price'];
        $tempRow['created_date'] = $row['created_at'];
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}


if (isset($_GET['table']) && $_GET['table'] == 'medicine-orders') {

    $offset = 0;
    $limit = 10;
    $sort = 'id';
    $order = 'DESC';
    $where = '';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($fn->xss_clean($_GET['offset']));
    if (isset($_GET['limit']))
        $limit = $db->escapeString($fn->xss_clean($_GET['limit']));

    if (isset($_GET['sort']))
        $sort = $db->escapeString($fn->xss_clean($_GET['sort']));
    if (isset($_GET['order']))
        $order = $db->escapeString($fn->xss_clean($_GET['order']));

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($fn->xss_clean($_GET['search']));
        $where .= "WHERE medicine like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);

    }
    
    $sql = "SELECT COUNT(`id`) as total FROM `medicine_orders` ".$where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT * FROM `medicine_orders` ". $where ." ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . "," . $limit;
    $db->sql($sql);
    $res = $db->getResult();

    $bulkData = array();
    $bulkData['total']=$total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {
        
        if($row['status']=='Ordered'){
            $operate = ' <a href="medicineorders.php?oid=' . $row['id'] . '&status='.$row['status'].'" class="label label-primary" title="Delivered">Mark Delivered</a>';
        }else{
            $operate="";
        }
        $operate .= ' <a onclick="delete_medicine_order(' . $row['id'].')" class="label label-secondary">Delete</a>';
        
        $fileLink="<a href='".$row['file_link']."' target='_blank' class='label label-primary' title='Download'>Download File</a>";
        
        $tempRow['id'] = $row['id'];
        $tempRow['user_id']=$row['user_id'];
        $tempRow['user_name'] = $row['name'];
        $tempRow['address']=$row['address'];
        $tempRow['mobile']=$row['mobile'];
        $tempRow['medicine'] = $row['medicine'];
        $tempRow['file_link']=$fileLink;
        $tempRow['order_date'] = $row['created_at'];
        if ($row['status'] == 'Ordered')
            $tempRow['status'] = "<p class='text text-info'>Ordered</p>";
        else if($row['status'] == 'Delivered')
            $tempRow['status'] = "<p class='text text-success'>Delivered</p>";
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}


if (isset($_GET['table']) && $_GET['table'] == 'test-bookings') {

    $offset = 0;
    $limit = 10;
    $sort = 'id';
    $order = 'DESC';
    $where = '';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($fn->xss_clean($_GET['offset']));
    if (isset($_GET['limit']))
        $limit = $db->escapeString($fn->xss_clean($_GET['limit']));

    if (isset($_GET['sort']))
        $sort = $db->escapeString($fn->xss_clean($_GET['sort']));
    if (isset($_GET['order']))
        $order = $db->escapeString($fn->xss_clean($_GET['order']));

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($fn->xss_clean($_GET['search']));
        $where .= "WHERE (labs.name like '%" . $search . "%' OR tests.name like '%" . $search . "%' OR test_bookings.name like '%" . $search . "%' OR test_bookings.address like '%" . $search . "%' OR test_bookings.mobile like '%" . $search . "%') AND test_bookings.status!='Pending'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);

    }
    
    $sql = "SELECT COUNT(test_bookings.id) as total FROM `test_bookings` LEFT JOIN `labs` ON test_bookings.lab_id=labs.id LEFT JOIN `tests` ON test_bookings.test_id=tests.id ".$where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT labs.name as lab_name,tests.name as test_name,test_bookings.* FROM `test_bookings` LEFT JOIN `labs` ON test_bookings.lab_id=labs.id LEFT JOIN `tests` ON test_bookings.test_id=tests.id ". $where ." ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . "," . $limit;
    $db->sql($sql);
    $res = $db->getResult();

    $bulkData = array();
    $bulkData['total']=$total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {
        
        if($row['status']=='Booked'){
            $operate = ' <a href="testbookings.php?oid=' . $row['id'] . '&status='.$row['status'].'" class="label label-primary" title="Collect Sample">Collect Sample</a>';
        }else if($row['status']=='Sample Collected'){
            $operate = ' <a onclick="upload_report('.$row['id'].')" class="label label-primary" title="Upload Report">Upload Report</a>';
        }else{
            $operate="";
        }
        $operate .= ' <a onclick="delete_testbooking(' . $row['id']. ')" class="label label-secondary">Delete</a>';
        
        if($row['report_file']!=null&&$row['report_file']!=''){
            $fileLink="<a href='".$row['report_file']."' target='_blank' class='label label-primary' title='Download'>Download File</a>";
        }else{
            $fileLink="Not generated";
        }
        
        
        $tempRow['id'] = $row['id'];
        $tempRow['user_id']=$row['user_id'];
        $tempRow['lab_id']=$row['lab_id'];
        $tempRow['lab_name']=$row['lab_name'];
        $tempRow['test_id']=$row['test_id'];
        $tempRow['name']=$row['name'];
        $tempRow['age']=$row['age'];
        $tempRow['address']=$row['address'];
        $tempRow['mobile']=$row['mobile'];
        $tempRow['scheduled_date']=$row['date'].' '.$row['time'];
        $tempRow['file_link']=$fileLink;
        $tempRow['total_price']=$row['total_price'];
        $tempRow['discount']=$row['discount'];
        $tempRow['grand_total']=$row['total_price']-$row['discount'];
        if ($row['status'] == 'Booked')
            $tempRow['status'] = "<p class='text text-info'>Booked</p>";
        else if($row['status'] == 'Sample Collected')
            $tempRow['status'] = "<p class='text .text-primary'>Sample Collected</p>";
        else
            $tempRow['status'] = "<p class='text text-success'>Report Generated</p>";
            
        $tempRow['created_date'] = $row['created_at'];
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}


$db->disconnect();

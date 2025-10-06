<?php
session_start();

// set time for session timeout
$currentTime = time() + 25200;
$expired = 3600;
if (!isset($_SESSION['hospital_id']) && !isset($_SESSION['hospital_id'])) {
    header("location:index.php");
} else {
    $id = $_SESSION['hospital_id'];
}

// if current time is more than session timeout back to login page
if ($currentTime > $_SESSION['timeout']) {
    session_destroy();
    header("location:index.php");
}

// destroy previous session timeout and create new one
unset($_SESSION['timeout']);
$_SESSION['timeout'] = $currentTime + $expired;

header("Content-Type: application/json");
header("Expires: 0");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

function addZero($num){
    $count=6-strlen($num);
    
    $zeros="";
    for($i=0;$i<$count;$i++){
        $zeros.="0";
    }
    
    return $zeros.$num;
}

include_once('../includes/crud.php');

$db = new Database();
$db->connect();
include_once('../includes/custom-functions.php');
$fn = new custom_functions;

if (isset($_GET['table']) && $_GET['table'] == 'appointments') {
    $doctor_id = $_SESSION['doctor_id'];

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
        $where .= "AND name like '%" . $search . "%' OR doctor_id like '%" . $search . "%' OR mobile like '%" . $search . "%' OR place like '%" . $search . "%' OR disease like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);

    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);

    }
    $sql = "SELECT COUNT(`id`) as total FROM `appointments` WHERE doctor_id = '$doctor_id' ";
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT * FROM `appointments` WHERE doctor_id = '$doctor_id' ". $where ." ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . "," . $limit;
    $db->sql($sql);
    $res = $db->getResult();

        
    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {


        $tempRow['id'] = $row['id'];
        $tempRow['doctor_id'] = $row['doctor_id'];
        $tempRow['name'] = $row['name'];
        $tempRow['mobile'] = $row['mobile'];
        $tempRow['age'] = $row['age'];
        $tempRow['disease'] = $row['disease'];
        $tempRow['place'] = $row['place'];
        $tempRow['description'] = $row['description'];
        $tempRow['time_slot_id'] = $row['timeslot_id'];
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}

if (isset($_GET['table']) && $_GET['table'] == 'timeslots') {
    $doctor_id = $_SESSION['doctor_id'];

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
        $where .= "WHERE date like '%" . $search . "%' OR start_time like '%" . $search . "%' OR id like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);
    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }
    $sql = "SELECT COUNT(`id`) as total FROM `timeslots` WHERE doctor_id = '$doctor_id' ";
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];

    $sql = "SELECT * FROM `timeslots` WHERE doctor_id = '$doctor_id' ". $where . " ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . "," . $limit;
    $db->sql($sql);
    $res = $db->getResult();
        
    $bulkData = array();
    $bulkData['total'] = $total;
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {
        if($row['is_active']=='1'){
            $operate = ' <a href="timeslots.php?sid=' . $row['id'] . '&is_active='.$row['is_active'].'" class="label label-info" title="Deactivate">Deactivate</a>';
        }else if($row['is_active']=='0'){
            $operate = ' <a href="timeslots.php?sid=' . $row['id'] . '&is_active='.$row['is_active'].'" class="label label-primary" title="Activate">Activate</a>';
        }
        
        $operate .= ' <a href="delete-timeslot.php?id=' . $row['id'] . '" class="label label-danger">Delete</a>';
        
        $tempRow['id'] = $row['id'];
        if($row['is_active']==1){
            $tempRow['is_active']="<p class='text text-success'> Active</p>";
        }else{
            $tempRow['is_active']="<p class='text text-danger'> Inactive</p>";
        }
        
        if($row['date']==NULL || $row['date']==""){
            if($row['week_days']==NULL || $row['week_days']==""){
                $tempRow['date']="All Day";
            }else{
                $tempRow['date']=$row['week_days'];
            }
        }else{
            $tempRow['date']=$row['date'];
        }
   
        $tempRow['start_time'] = $row['start_time'];
        $tempRow['operate'] = $operate;

        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}

if (isset($_GET['table']) && $_GET['table'] == 'hospital-facilities') {

    $hospitalId=$_GET['id'];
    $offset = 0;
    $limit = 10;
    $where = "WHERE hospital_facilities.hospital_id='$hospitalId' ";
    $sort = 'hospital_facilities.id';
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($_GET['offset']);
    if (isset($_GET['limit']))
        $limit = $db->escapeString($_GET['limit']);
    if (isset($_GET['sort']))
        $sort = $db->escapeString('hospital_facilities.'.$_GET['sort']);
    if (isset($_GET['order']))
        $order = $db->escapeString($_GET['order']);

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($_GET['search']);
        $where .= "AND facilities.title like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString('hospital_facilities.'.$_GET['sort']);
    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }
    
    $join = "LEFT JOIN `facilities` ON hospital_facilities.facility_id = facilities.id";

    $sql = "SELECT COUNT(hospital_facilities.id) as total FROM `hospital_facilities` ".$join.' '.$where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];
   
    $sql = "SELECT hospital_facilities.*,facilities.*,hospital_facilities.id as id FROM hospital_facilities ". $join.' '. $where . " ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . ", " . $limit;
    $db->sql($sql);
    $res = $db->getResult();
    


    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

        
        // $operate = ' <a href="edit-hospital-facilities.php?id=' . $row['id'].'&hid='. $hospitalId . '" class="label label-primary">Edit</a>';
        $operate = '<a onclick="delete_facility(' . $row['id'] . ','.$row['hospital_id'].')" class="label label-danger">Delete</a>';

        $tempRow['id'] = $row['id'];
        $tempRow['title'] = $row['title'];
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}

if (isset($_GET['table']) && $_GET['table'] == 'hospital-features') {

    $hospitalId=$_GET['id'];
    $offset = 0;
    $limit = 10;
    $where = "WHERE hospital_features.hospital_id='$hospitalId' ";
    $sort = 'hospital_features.id';
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($_GET['offset']);
    if (isset($_GET['limit']))
        $limit = $db->escapeString($_GET['limit']);
    if (isset($_GET['sort']))
        $sort = $db->escapeString('hospital_features.'.$_GET['sort']);
    if (isset($_GET['order']))
        $order = $db->escapeString($_GET['order']);

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($_GET['search']);
        $where .= "AND features.name like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString('hospital_features.'.$_GET['sort']);
    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }
    
    $join = "LEFT JOIN `features` ON hospital_features.feature_id = features.id";

    $sql = "SELECT COUNT(hospital_features.id) as total FROM `hospital_features` ".$join.' '.$where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];
   
    $sql = "SELECT hospital_features.*,features.*,hospital_features.id as id FROM hospital_features ". $join.' '. $where . " ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . ", " . $limit;
    $db->sql($sql);
    $res = $db->getResult();
    

    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

        
        // $operate = ' <a href="edit-hospital-features.php?id=' . $row['id'].'&hid='. $hospitalId . '" class="label label-primary">Edit</a>';
        $operate = '<a onclick="delete_feature(' . $row['id'] . ','.$row['hospital_id'].')" class="label label-danger">Delete</a>';

        $tempRow['id'] = $row['id'];
        $tempRow['title'] = $row['name'];
        if(!empty($row['icon'])){
            $tempRow['icon'] = "<a data-lightbox='features' href='../" . $row['icon'] . "' data-caption='" . $row['icon'] . "'><img src='../" . $row['icon'] . "' title='" . $row['icon'] . "' height='50' /></a>";

        }else{
            $tempRow['icon'] = 'No Icon';

        }
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}

if (isset($_GET['table']) && $_GET['table'] == 'hospital-specialities') {

    $hospitalId=$_GET['id'];
    $offset = 0;
    $limit = 10;
    $where = "WHERE hospital_speciality.hospital_id='$hospitalId' ";
    $sort = 'hospital_speciality.id';
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($_GET['offset']);
    if (isset($_GET['limit']))
        $limit = $db->escapeString($_GET['limit']);
    if (isset($_GET['sort']))
        $sort = $db->escapeString('hospital_speciality.'.$_GET['sort']);
    if (isset($_GET['order']))
        $order = $db->escapeString($_GET['order']);

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($_GET['search']);
        $where .= "AND speciality.name like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString('hospital_speciality.'.$_GET['sort']);
    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }
    
    $join = "LEFT JOIN `speciality` ON hospital_speciality.speciality_id = speciality.id";

    $sql = "SELECT COUNT(hospital_speciality.id) as total FROM `hospital_speciality` ".$join.' '.$where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];
   
    $sql = "SELECT hospital_speciality.*,speciality.*,hospital_speciality.id as id FROM hospital_speciality ". $join.' '. $where . " ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . ", " . $limit;
    $db->sql($sql);
    $res = $db->getResult();
    

    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

        
        // $operate = ' <a href="edit-hospital-speciality.php?id=' . $row['id'].'&hid='. $hospitalId . '" class="label label-primary">Edit</a>';
        $operate = '<a onclick="delete_speciality(' . $row['id'] . ','.$row['hospital_id'].')" class="label label-danger">Delete</a>';

        $tempRow['id'] = $row['id'];
        $tempRow['title'] = $row['title'];
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}


if (isset($_GET['table']) && $_GET['table'] == 'hospital-insurances') {

    $hospitalId=$_GET['id'];
    $offset = 0;
    $limit = 10;
    $where = "WHERE hospital_insurances.hospital_id='$hospitalId' ";
    $sort = 'hospital_insurances.id';
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($_GET['offset']);
    if (isset($_GET['limit']))
        $limit = $db->escapeString($_GET['limit']);
    if (isset($_GET['sort']))
        $sort = $db->escapeString('hospital_insurances.'.$_GET['sort']);
    if (isset($_GET['order']))
        $order = $db->escapeString($_GET['order']);

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($_GET['search']);
        $where .= "AND insurance_list.name like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString('hospital_insurances.'.$_GET['sort']);
    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }
    
            file_put_contents('logs.txt', $sort, FILE_APPEND | LOCK_EX);

    $join = "LEFT JOIN `insurance_list` ON hospital_insurances.insurance_id = insurance_list.id";

    $sql = "SELECT COUNT(hospital_insurances.id) as total FROM `hospital_insurances` ".$join.' '.$where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];
   
    $sql = "SELECT hospital_insurances.*,insurance_list.*,hospital_insurances.id as id FROM hospital_insurances ". $join.' '. $where . " ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . ", " . $limit;
        file_put_contents('logs.txt', $sql, FILE_APPEND | LOCK_EX);

    $db->sql($sql);
    $res = $db->getResult();
    

    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

        
        // $operate = ' <a href="edit-hospital-insurance.php?id=' . $row['id'].'&hid='. $hospitalId . '" class="label label-primary">Edit</a>';
        $operate = '<a onclick="delete_insurance(' . $row['id'] . ','.$row['hospital_id'].')" class="label label-danger">Delete</a>';

        $tempRow['id'] = $row['id'];
        $tempRow['title'] = $row['name'];
        if(!empty($row['image'])){
            $tempRow['image'] = "<a data-lightbox='features' href='../" . $row['image'] . "' data-caption='" . $row['image'] . "'><img src='../" . $row['image'] . "' title='" . $row['image'] . "' height='50' /></a>";

        }else{
            $tempRow['image'] = 'No Image';

        }
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}

if (isset($_GET['table']) && $_GET['table'] == 'hospital-beds') {

    $hospitalId=$_GET['id'];
    $offset = 0;
    $limit = 10;
    $where = "WHERE hospital_id='$hospitalId' ";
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
        $where .= "AND bed_name like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);
    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }
    
  

    $sql = "SELECT COUNT(`id`) as total FROM `hospital_beds` ".' '.$where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];
   
    $sql = "SELECT * FROM hospital_beds ". $where . " ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . ", " . $limit;
    $db->sql($sql);
    $res = $db->getResult();
    

    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

        
        $operate = ' <a href="edit-hospital-bed.php?id=' . $row['id'].'&hid='. $hospitalId . '" class="label label-primary">Edit</a>';
        $operate .= '<a onclick="delete_bed(' . $row['id'] . ','.$row['hospital_id'].')" class="label label-danger">Delete</a>';

        $tempRow['id'] = $row['id'];
        $tempRow['name'] = $row['bed_name'];
        $tempRow['total_room']=$row['total_room'];
        $tempRow['available_room']=$row['available_room'];
        $tempRow['charge_per_day']=$row['charge_per_day'];
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}

if (isset($_GET['table']) && $_GET['table'] == 'hospital-images') {
    $hospitalId=$_GET['id'];
    $offset = 0;
    $limit = 10;
    $where = "WHERE hospital_id='$hospitalId' ";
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
        $where .= "AND location like '%" . $search . "%'";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString($_GET['sort']);
    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }
    

    $sql = "SELECT COUNT(`id`) as total FROM `hospital_images` ".' '.$where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];
   
    $sql = "SELECT * FROM hospital_images ". $where . " ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . ", " . $limit;
    $db->sql($sql);
    $res = $db->getResult();
    

    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

        $operate = '<a onclick="delete_image(' . $row['id'] . ','.$row['hospital_id'].')" class="label label-danger">Delete</a>';

        $tempRow['id'] = $row['id'];
        $tempRow['location'] = $row['location'];
        if(!empty($row['image'])){
            $tempRow['image'] = "<a data-lightbox='features' href='../" . $row['image'] . "' data-caption='" . $row['image'] . "'><img src='../" . $row['image'] . "' title='" . $row['image'] . "' height='50' /></a>";

        }else{
            $tempRow['image'] = 'No Image';

        }
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    
    file_put_contents('logs.txt', json_encode($bulkData['rows']), FILE_APPEND | LOCK_EX);
    print_r(json_encode($bulkData));
}


if (isset($_GET['table']) && $_GET['table'] == 'hospital-reviews') {

    $hospitalId=$_GET['id'];
        file_put_contents('logs.txt', $hospitalId, FILE_APPEND | LOCK_EX);

    $offset = 0;
    $limit = 10;
    $where = "WHERE hospital_reviews.hospital_id='$hospitalId' ";
    $sort = 'hospital_reviews.id';
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($_GET['offset']);
    if (isset($_GET['limit']))
        $limit = $db->escapeString($_GET['limit']);
    if (isset($_GET['sort']))
        $sort = $db->escapeString('hospital_reviews.'.$_GET['sort']);
    if (isset($_GET['order']))
        $order = $db->escapeString($_GET['order']);

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($_GET['search']);
        $where .= "AND (hospital_reviews.review like '%" . $search . "%' OR users.name like '%'. $search .'%') ";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString('hospital_reviews.'.$_GET['sort']);
    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }
    
    $join = "LEFT JOIN `users` ON hospital_reviews.user_id = users.id";

    $sql = "SELECT COUNT(hospital_reviews.id) as total FROM `hospital_reviews` ".$join.' '.$where;
    
    file_put_contents('logs.txt', $sql, FILE_APPEND | LOCK_EX);

    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];
   
    $sql = "SELECT hospital_reviews.*,users.name FROM hospital_reviews ". $join.' '. $where . " ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . ", " . $limit;
    $db->sql($sql);
    $res = $db->getResult();
    

    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

        

        $operate = '<a onclick="delete_review(' . $row['id'] . ','.$row['hospital_id'].')" class="label label-danger">Delete</a>';

        $tempRow['id'] = $row['id'];
        $tempRow['user_name'] = $row['name'];
                $tempRow['rating'] = $row['rating'];
        $tempRow['review'] = $row['review'];
        $tempRow['review_type'] = $row['type'];
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}




if (isset($_GET['table']) && $_GET['table'] == 'hospital-doctors') {

    $hospitalId=$_GET['id'];
    $offset = 0;
    $limit = 10;
    $where = "WHERE hospital_doctors.hospital_id=$hospitalId ";
    $sort = 'hospital_doctors.id';
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($_GET['offset']);
    if (isset($_GET['limit']))
        $limit = $db->escapeString($_GET['limit']);
    if (isset($_GET['sort']))
        $sort = $db->escapeString('hospital_doctors.'.$_GET['sort']);
    if (isset($_GET['order']))
        $order = $db->escapeString($_GET['order']);

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($_GET['search']);
        $where .= "AND (hospitals.hospital_name like '%" . $search . "%' OR hospital_doctors.doctor_name like '%'. $search .'%') ";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString('hospital_doctors.'.$_GET['sort']);
    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }
    
    $join = "LEFT JOIN `hospitals` ON hospital_doctors.hospital_id = hospitals.id";

    $sql = "SELECT hospital_doctors.id,COUNT(hospital_doctors.id) as total FROM `hospital_doctors` ".$join.' '.$where;
        file_put_contents('logs.txt', $sql.'', FILE_APPEND | LOCK_EX);
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];
   
    $sql = "SELECT hospital_doctors.*,hospitals.hospital_name FROM hospital_doctors ". $join.' '. $where . " ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . ", " . $limit;
    $db->sql($sql);
    $res = $db->getResult();
    
    file_put_contents('logs.txt', $total.'', FILE_APPEND | LOCK_EX);
    

    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

        
        $operate = ' <a href="hospital-doctor-timeslots.php?did=' . $row['id'] . '" class="label label-info">Timeslots</a>';
        $operate .= ' <a href="edit-hospital-doctor.php?id=' . $row['id'] . '" class="label label-primary">Edit</a>';
        $operate .= '<a onclick="delete_doctor(' . $row['id'] . ','.$row['hospital_id'].')" class="label label-danger">Delete</a>';

        $tempRow['id'] = 'HD'.addZero($row['id']);
        $tempRow['hospital_name'] = $row['hospital_name'];
        $tempRow['doctor_name'] = $row['doctor_name'];
        if(!empty($row['doctor_image'])){
            $tempRow['doctor_image'] = "<a data-lightbox='category' href='../" . $row['doctor_image'] . "' data-caption='" . $row['doctor_image'] . "'><img src='../" . $row['doctor_image'] . "' title='" . $row['doctor_image'] . "' height='50' /></a>";

        }else{
            $tempRow['doctor_image'] = 'No Image';

        }
        $tempRow['doctor_degree'] = $row['doctor_degree'];
        $tempRow['doctor_experience'] = $row['doctor_experience'].' years';
        $tempRow['doctor_specialization']=$row['doctor_specialization'];
        $tempRow['doctor_mrp']=$row['doctor_mrp'];
        $tempRow['doctor_fee']=$row['doctor_fee'];
        $tempRow['created_at']=$row['created_at'];
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}



if (isset($_GET['table']) && $_GET['table'] == 'hospital-packages') {

    $hospitalId=$_GET['id'];
    $offset = 0;
    $limit = 10;
    $where = "WHERE hospital_packages.hospital_id=$hospitalId ";
    $sort = 'hospital_packages.id';
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($_GET['offset']);
    if (isset($_GET['limit']))
        $limit = $db->escapeString($_GET['limit']);
    if (isset($_GET['sort']))
        $sort = $db->escapeString('hospital_packages.'.$_GET['sort']);
    if (isset($_GET['order']))
        $order = $db->escapeString($_GET['order']);

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($_GET['search']);
        $where .= "AND (hospitals.hospital_name like '%" . $search . "%' OR hospital_packages.package_name like '%'. $search .'%') ";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString('hospital_packages.'.$_GET['sort']);
    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }
    
    $join = "LEFT JOIN `hospitals` ON hospital_packages.hospital_id = hospitals.id";

    $sql = "SELECT COUNT(hospital_packages.id) as total FROM `hospital_packages` ".$join.' '.$where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];
   
    $sql = "SELECT hospital_packages.*,hospitals.hospital_name FROM hospital_packages ". $join.' '. $where . " ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . ", " . $limit;
    $db->sql($sql);
    $res = $db->getResult();
    
    

    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

         $operate = ' <a href="hospital-package-timeslots.php?pid=' . $row['id'] . '" class="label label-info">Timeslots</a>';
        $operate .= ' <a href="edit-hospital-package.php?id=' . $row['id'] . '" class="label label-primary">Edit</a>';
        $operate .= '<a onclick="delete_package(' . $row['id'] . ','.$row['hospital_id'].')" class="label label-danger">Delete</a>';

        $tempRow['id'] = 'HP'.addZero($row['id']);
        $tempRow['hospital_name'] = $row['hospital_name'];
        $tempRow['package_name'] = $row['package_name'];
        $tempRow['package_description']=$row['package_description'];
        $tempRow['package_mrp'] = $row['package_mrp'];
        $tempRow['package_price'] = $row['package_price'];
        $tempRow['package_duration']=$row['package_duration'].' days';
        $tempRow['created_at']=$row['created_at'];
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}




if (isset($_GET['table']) && $_GET['table'] == 'hospital-doctor-timeslots') {

    $doctorId=$_GET['did'];
    $offset = 0;
    $limit = 10;
    $where = "WHERE hospital_doctor_timeslots.doctor_id=$doctorId ";
    $sort = "CONCAT(hospital_doctor_timeslots.date, ' ', hospital_doctor_timeslots.start_time)";
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($_GET['offset']);
    if (isset($_GET['limit']))
        $limit = $db->escapeString($_GET['limit']);
    if (isset($_GET['sort']))
        $sort = $db->escapeString('hospital_doctor_timeslots.'.$_GET['sort']);
    if (isset($_GET['order']))
        $order = $db->escapeString($_GET['order']);

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($_GET['search']);
        $where .= "AND (hospitals.hospital_name like '%" . $search . "%' OR hospital_doctors.doctor_name like '%'. $search .'%' OR hospital_doctor_timeslots.date like '%'. $search .'%') ";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString('hospital_doctor_timeslots.'.$_GET['sort']);
    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }
    
    $join = "LEFT JOIN `hospitals` ON hospital_doctor_timeslots.hospital_id = hospitals.id LEFT JOIN `hospital_doctors` ON hospital_doctor_timeslots.doctor_id=hospital_doctors.id";

    $sql = "SELECT COUNT(hospital_doctor_timeslots.id) as total FROM `hospital_doctor_timeslots` ".$join.' '.$where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];
   
    $sql = "SELECT hospital_doctor_timeslots.*,hospitals.hospital_name,hospital_doctors.doctor_name FROM hospital_doctor_timeslots ". $join.' '. $where . " ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . ", " . $limit;
    $db->sql($sql);
    $res = $db->getResult();
    
    

    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

        
        
        if($row['is_active']=='1'){
            $operate = ' <a href="hospital-doctor-timeslots.php?ddid=' . $row['id'] . '&is_active='.$row['is_active'].'&did='.$doctorId.'" class="label label-info" title="Deactivate">Deactivate</a>';
        }else if($row['is_active']=='0'){
            $operate = ' <a href="hospital-doctor-timeslots.php?ddid=' . $row['id'] . '&is_active='.$row['is_active'].'&did='.$doctorId.'" class="label label-primary" title="Activate">Activate</a>';
        }
        
        $operate .= '<a onclick="delete_timeslot(' . $row['id'] . ','.$row['doctor_id'].')" class="label label-danger">Delete</a>';

        $tempRow['id'] = $row['id'];
        $tempRow['hospital_name'] = $row['hospital_name'];
        $tempRow['doctor_name'] = $row['doctor_name'];
        if($row['date']==NULL || $row['date']==""){
            if($row['week_days']==NULL || $row['week_days']==""){
                $tempRow['date']="All Day";
            }else{
                $tempRow['date']=$row['week_days'];
            }
        }else{
            $tempRow['date']=$row['date'];
        }
        $tempRow['start_time'] = $row['start_time'];
        $tempRow['end_time']=$row['end_time'];
        if($row['is_active']==1){
            $tempRow['is_active']="<p class='text text-success'> Active</p>";
        }else{
            $tempRow['is_active']="<p class='text text-danger'> Inactive</p>";
        }
        
        $tempRow['created_at']=$row['created_at'];
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}


if (isset($_GET['table']) && $_GET['table'] == 'hospital-package-timeslots') {

    $packageId=$_GET['pid'];
    $offset = 0;
    $limit = 10;
    $where = "WHERE hospital_package_timeslots.package_id=$packageId ";
    $sort = "CONCAT(hospital_package_timeslots.date, ' ', hospital_package_timeslots.start_time)";
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($_GET['offset']);
    if (isset($_GET['limit']))
        $limit = $db->escapeString($_GET['limit']);
    if (isset($_GET['sort']))
        $sort = $db->escapeString('hospital_package_timeslots.'.$_GET['sort']);
    if (isset($_GET['order']))
        $order = $db->escapeString($_GET['order']);

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($_GET['search']);
        $where .= "AND (hospitals.hospital_name like '%" . $search . "%' OR hospital_packages.package_name like '%'. $search .'%' OR hospital_package_timeslots.date like '%'. $search .'%') ";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString('hospital_package_timeslots.'.$_GET['sort']);
    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }
    
    $join = "LEFT JOIN `hospitals` ON hospital_package_timeslots.hospital_id = hospitals.id LEFT JOIN `hospital_packages` ON hospital_package_timeslots.package_id=hospital_packages.id";

    $sql = "SELECT COUNT(hospital_package_timeslots.id) as total FROM `hospital_package_timeslots` ".$join.' '.$where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];
   
    $sql = "SELECT hospital_package_timeslots.*,hospitals.hospital_name,hospital_packages.package_name FROM hospital_package_timeslots ". $join.' '. $where . " ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . ", " . $limit;
    $db->sql($sql);
    $res = $db->getResult();
    
    

    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {

        
        
        if($row['is_active']=='1'){
            $operate = ' <a href="hospital-package-timeslots.php?did=' . $row['id'] . '&is_active='.$row['is_active'].'&pid='.$packageId.'" class="label label-info" title="Deactivate">Deactivate</a>';
        }else if($row['is_active']=='0'){
            $operate = ' <a href="hospital-package-timeslots.php?did=' . $row['id'] . '&is_active='.$row['is_active'].'&pid='.$packageId.'" class="label label-primary" title="Activate">Activate</a>';
        }
        
        $operate .= '<a onclick="delete_timeslot(' . $row['id'] . ','.$row['package_id'].')" class="label label-danger">Delete</a>';

        $tempRow['id'] = $row['id'];
        $tempRow['hospital_name'] = $row['hospital_name'];
        $tempRow['package_name'] = $row['package_name'];
        if($row['date']==NULL || $row['date']==""){
            if($row['week_days']==NULL || $row['week_days']==""){
                $tempRow['date']="All Day";
            }else{
                $tempRow['date']=$row['week_days'];
            }
        }else{
            $tempRow['date']=$row['date'];
        }
        $tempRow['start_time'] = $row['start_time'];
        $tempRow['end_time']=$row['end_time'];
        if($row['is_active']==1){
            $tempRow['is_active']="<p class='text text-success'> Active</p>";
        }else{
            $tempRow['is_active']="<p class='text text-danger'> Inactive</p>";
        }
        
        $tempRow['created_at']=$row['created_at'];
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}



if (isset($_GET['table']) && $_GET['table'] == 'hospital-package-bookings') {

    $hospitalId=$_GET['hid'];
    $offset = 0;
    $limit = 10;
    $where = "WHERE hospital_package_bookings.hospital_id=$hospitalId ";
    $sort = "CONCAT(hospital_package_bookings.date, ' ', hospital_package_bookings.time)";
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($_GET['offset']);
    if (isset($_GET['limit']))
        $limit = $db->escapeString($_GET['limit']);
    if (isset($_GET['sort']))
        $sort = $db->escapeString('hospital_package_bookings.'.$_GET['sort']);
    if (isset($_GET['order']))
        $order = $db->escapeString($_GET['order']);

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($_GET['search']);
        $where .= "AND (hospitals.hospital_name like '%" . $search . "%' OR hospital_packages.package_name like '%'. $search .'%' OR hospital_package_bookings.name like '%'. $search .'%') ";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString('hospital_package_bookings.'.$_GET['sort']);
    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }
    
    $join = "LEFT JOIN `hospitals` ON hospital_package_bookings.hospital_id = hospitals.id LEFT JOIN `hospital_packages` ON hospital_package_bookings.package_id=hospital_packages.id";

    $sql = "SELECT COUNT(hospital_package_bookings.id) as total FROM `hospital_package_bookings` ".$join.' '.$where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];
   
    $sql = "SELECT hospital_package_bookings.*,hospitals.hospital_name,hospital_packages.package_name FROM hospital_package_bookings ". $join.' '. $where . " ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . ", " . $limit;
    $db->sql($sql);
    $res = $db->getResult();
    
    
    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {
        
        $operate="";
        if($row['status']=='Booked'){
            $operate = ' <a href="package-bookings.php?sid=' . $row['id'].'&hid='.$hospitalId.'&status=Accepted" class="label label-primary" title="Accept">Accept</a>';
            $operate .= ' <a href="package-bookings.php?sid=' . $row['id'].'&hid='.$hospitalId. '&status=Rejected" class="label label-danger" title="Reject">Reject</a>';
        }else if($row['status']=='Accepted'){
            $operate = ' <a href="package-bookings.php?sid=' . $row['id'].'&hid='.$hospitalId. '&status=Completed" class="label label-success" title="Complete">Complete</a>';
        }
        
        $operate .= ' <a href="view-hospital-package-booking.php?id=' . $row['id'].'" class="label label-info" title="View">View</a>';

        $tempRow['id'] = 'HPB'.addZero($row['id']);
        $tempRow['hospital_name'] = $row['hospital_name'];
        $tempRow['package_name'] = $row['package_name'];
        $tempRow['user_id'] = $row['user_id'];
        $tempRow['name'] = $row['name'];
        $tempRow['date']=$row['date'];
        $tempRow['time'] = $row['time'];
        $tempRow['end_time']=$row['end_time'];
        $tempRow['total_price'] = $row['total_price'];
        if($row['status']=='Booked'){
            $tempRow['status']="<p class='text text-primary'>Booked</p>";
        }else if($row['status']=='Accepted'){
            $tempRow['status']="<p class='text text-info'>Accepted</p>";
        }else if($row['status']=='Rejected'){
            $tempRow['status']="<p class='text text-danger'>Rejected</p>";
        }else if($row['status']=='Completed'){
            $tempRow['status']="<p class='text text-success'>Completed</p>";
        }
        
        $tempRow['created_at']=$row['created_at'];
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}



if (isset($_GET['table']) && $_GET['table'] == 'hospital-doctor-bookings') {

    $hospitalId=$_GET['hid'];
    $offset = 0;
    $limit = 10;
    $where = "WHERE hospital_doctor_bookings.hospital_id=$hospitalId ";
    $sort = "CONCAT(hospital_doctor_bookings.appointment_date, ' ', hospital_doctor_bookings.appointment_time)";
    $order = 'DESC';
    if (isset($_GET['offset']))
        $offset = $db->escapeString($_GET['offset']);
    if (isset($_GET['limit']))
        $limit = $db->escapeString($_GET['limit']);
    if (isset($_GET['sort']))
        $sort = $db->escapeString('hospital_doctor_bookings.'.$_GET['sort']);
    if (isset($_GET['order']))
        $order = $db->escapeString($_GET['order']);

    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $db->escapeString($_GET['search']);
        $where .= "AND (hospitals.hospital_name like '%" . $search . "%' OR hospital_doctors.doctor_name like '%'. $search .'%' OR hospital_doctor_bookings.name like '%'. $search .'%') ";
    }
    if (isset($_GET['sort'])){
        $sort = $db->escapeString('hospital_doctor_bookings.'.$_GET['sort']);
    }
    if (isset($_GET['order'])){
        $order = $db->escapeString($_GET['order']);
    }
    
    $join = "LEFT JOIN `hospitals` ON hospital_doctor_bookings.hospital_id = hospitals.id LEFT JOIN `hospital_doctors` ON hospital_doctor_bookings.doctor_id=hospital_doctors.id";

    $sql = "SELECT COUNT(hospital_doctor_bookings.id) as total FROM `hospital_doctor_bookings` ".$join.' '.$where;
    $db->sql($sql);
    $res = $db->getResult();
    foreach ($res as $row)
        $total = $row['total'];
   
    $sql = "SELECT hospital_doctor_bookings.*,hospitals.hospital_name,hospital_doctors.doctor_name FROM hospital_doctor_bookings ". $join.' '. $where . " ORDER BY " . $sort . " " . $order . " LIMIT " . $offset . ", " . $limit;
    $db->sql($sql);
    $res = $db->getResult();
    
    
    $bulkData = array();
    $bulkData['total'] = $total;
    
    $rows = array();
    $tempRow = array();

    foreach ($res as $row) {
        
        $operate="";
        if($row['status']=='Booked'){
            $operate = ' <a href="appointments.php?sid=' . $row['id'].'&hid='.$hospitalId.'&status=Accepted" class="label label-primary" title="Accept">Accept</a>';
            $operate .= ' <a href="appointments.php?sid=' . $row['id'].'&hid='.$hospitalId.'&status=Rejected" class="label label-danger" title="Reject">Reject</a>';
        }else if($row['status']=='Accepted'){
            $operate = ' <a href="appointments.php?sid=' . $row['id'].'&hid='.$hospitalId.'&status=Completed" class="label label-success" title="Complete">Complete</a>';
        }
        
        $operate .= ' <a href="view-hospital-doctor-booking.php?id=' . $row['id'].'" class="label label-info" title="View">View</a>';

        $tempRow['id'] = 'HDB'.addZero($row['id']);
        $tempRow['hospital_name'] = $row['hospital_name'];
        $tempRow['doctor_name'] = $row['doctor_name'];
        $tempRow['user_id'] = $row['user_id'];
        $tempRow['name'] = $row['name'];
        $tempRow['appointment_date']=$row['appointment_date'];
        $tempRow['appointment_time'] = $row['appointment_time'];
        $tempRow['end_time']=$row['end_time'];
        if($row['need_ambulance']=='0'){
            $tempRow['need_ambulance'] = "<p class='text text-info'>Not needed</p>";
        }else{
            $tempRow['need_ambulance'] = "<p class='text text-success'>Needed</p>";
        }
        $tempRow['total'] = $row['total'];
        if($row['status']=='Booked'){
            $tempRow['status']="<p class='text text-primary'>Booked</p>";
        }else if($row['status']=='Accepted'){
            $tempRow['status']="<p class='text text-info'>Accepted</p>";
        }else if($row['status']=='Rejected'){
            $tempRow['status']="<p class='text text-danger'>Rejected</p>";
        }else if($row['status']=='Completed'){
            $tempRow['status']="<p class='text text-success'>Completed</p>";
        }
        
        $tempRow['created_at']=$row['created_at'];
        $tempRow['operate'] = $operate;
        $rows[] = $tempRow;
    }
    $bulkData['rows'] = $rows;
    print_r(json_encode($bulkData));
}

$db->disconnect();

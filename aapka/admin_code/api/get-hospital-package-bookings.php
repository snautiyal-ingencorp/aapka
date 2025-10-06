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
  
$searchQuery="TRUE";

if($search!=""){
    $searchQuery="hospital_packages.package_name LIKE '%$search%' OR hospitals.hospital_name LIKE '%$search%' OR CONCAT('HPB', LPAD(hospital_package_bookings.id, 6, '0')) LIKE '%$search%'";
}
  
if($fromId==0){
    $sql = "SELECT hospital_package_bookings.*,hospitals.hospital_name,hospitals.hospital_address,hospitals.lat,hospitals.lng,hospital_packages.package_name,hospital_packages.package_description,hospital_packages.package_duration FROM hospital_package_bookings LEFT JOIN `hospital_packages` ON hospital_package_bookings.package_id=hospital_packages.id LEFT JOIN hospitals ON hospital_package_bookings.hospital_id=hospitals.id WHERE hospital_package_bookings.user_id=$user_id AND hospital_package_bookings.status='Booked' AND $searchQuery ORDER BY hospital_package_bookings.created_at DESC LIMIT 10";
}else{
    $sql = "SELECT hospital_package_bookings.*,hospitals.hospital_name,hospitals.hospital_address,hospitals.lat,hospitals.lng,hospital_packages.package_name,hospital_packages.package_description,hospital_packages.package_duration FROM hospital_package_bookings LEFT JOIN `hospital_packages` ON hospital_package_bookings.package_id=hospital_packages.id LEFT JOIN hospitals ON hospital_package_bookings.hospital_id=hospitals.id WHERE hospital_package_bookings.user_id=$user_id AND hospital_package_bookings.status='Booked' AND $searchQuery AND hospital_package_bookings.id<$fromId ORDER BY hospital_package_bookings.created_at DESC LIMIT 10";
}
  

$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);


if ($num >0) {
    foreach ($res as $row) {
        $appointmentId=$row['id'];
        $hospitalId=$row['hospital_id'];
        
        $temp=$row;
        
        
        $sql="SELECT * FROM hospital_reviews WHERE type_id=$appointmentId AND review_type='PACKAGE'";
        $db->sql($sql);
        $rev=$db->getResult();
        
        $temp['rating']=0;
        $temp['is_rated']=false;
        if($db->numRows($rev)>0){
            
            $temp['rating']=$rev[0]['rating'];
            $temp['is_rated']=true;
        }

        $sql="SELECT * FROM bill_summary WHERE summary_type='hospital_package' AND type_id=$appointmentId";
        $db->sql($sql);
        $bes=$db->getResult();
        
        $billSummary=[];
        foreach($bes as $brow){
            $billSummary[]=$brow;
        }
        
        $temp['bill_summary']=$billSummary;
        
        $rows[] = $temp;
    }
    
    $response['success'] = true;
    $response['message'] = "Hospital Packages listed Successfully";
    $response['data'] = $rows;
    print_r(json_encode($response));
    

}else{
    $response['success'] = false;
    $response['message'] = "Hospital Packages Not Found";
    print_r(json_encode($response));

}

?>
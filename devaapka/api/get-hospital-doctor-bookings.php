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
$search=$db->escapeString($_POST['search'])??"";
$fromId=$db->escapeString($_POST['from_id']);

$searchQuery="TRUE";

if($search!=""){
    $searchQuery="hospital_doctors.doctor_name LIKE '%$search%' OR hospitals.hospital_name LIKE '%$search%' OR CONCAT('HDB', LPAD(hospital_doctor_bookings.id, 6, '0')) LIKE '%$search%'";
}

if($fromId==0){
    $sql = "SELECT hospital_doctor_bookings.*,hospital_doctors.doctor_name,hospital_doctors.doctor_image,hospital_doctors.doctor_degree,hospital_doctors.doctor_experience,hospital_doctors.doctor_specialization,hospitals.hospital_name,hospitals.hospital_address,hospitals.lat,hospitals.lng FROM hospital_doctor_bookings LEFT JOIN `hospital_doctors` ON hospital_doctor_bookings.doctor_id=hospital_doctors.id LEFT JOIN `hospitals` ON hospital_doctor_bookings.hospital_id=hospitals.id WHERE hospital_doctor_bookings.user_id=$user_id AND hospital_doctor_bookings.status='Booked' AND $searchQuery ORDER BY hospital_doctor_bookings.created_at DESC LIMIT 10";
}else{
    $sql = "SELECT hospital_doctor_bookings.*,hospital_doctors.doctor_name,hospital_doctors.doctor_image,hospital_doctors.doctor_degree,hospital_doctors.doctor_experience,hospital_doctors.doctor_specialization,hospitals.hospital_name,hospitals.hospital_address,hospitals.lat,hospitals.lng FROM hospital_doctor_bookings LEFT JOIN `hospital_doctors` ON hospital_doctor_bookings.doctor_id=hospital_doctors.id LEFT JOIN `hospitals` ON hospital_doctor_bookings.hospital_id=hospitals.id WHERE hospital_doctor_bookings.user_id=$user_id AND hospital_doctor_bookings.status='Booked' AND hospital_doctor_bookings.id<$fromId AND $searchQuery ORDER BY hospital_doctor_bookings.created_at DESC LIMIT 10";
}
  

$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);


if ($num >0) {
    foreach ($res as $row) {
        $appointmentId=$row['id'];
        $hospitalId=$row['hospital_id'];
        
        $temp=$row;
        $temp['doctor_image'] = DOMAIN_URL . $row['doctor_image'];
        
        $sql="SELECT * FROM hospital_reviews WHERE type_id=$appointmentId AND review_type='APPOINTMENT'";
        $db->sql($sql);
        $rev=$db->getResult();
        
        $temp['rating']=0;
        $temp['is_rated']=false;
        if(($db->numRows($rev))>0){
            $temp['rating']=$rev[0]['rating'];
            $temp['is_rated']=true;
        }
        
        $sql="SELECT * FROM bill_summary WHERE summary_type='hospital_appointment' AND type_id=$appointmentId";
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
    $response['message'] = "Hospital Appointments listed Successfully";
    $response['data'] = $rows;
    print_r(json_encode($response));
    

}else{
    $response['success'] = false;
    $response['message'] = "Hospital Appointments Not Found";
    print_r(json_encode($response));

}

?>
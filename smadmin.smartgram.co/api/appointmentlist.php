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
  
$sql = "SELECT appointments.id,appointments.description,appointments.appointment_date,appointments.appointment_time,appointments.total,doctors.name,doctors.role,doctors.experience,doctors.image FROM appointments LEFT JOIN `doctors` ON appointments.doctor_id=doctors.id WHERE appointments.user_id=$user_id AND appointments.status='Success'";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);


if ($num >0) {
    foreach ($res as $row) {
        $temp['id'] = $row['id'];
        $temp['name'] = $row['name'];
        $temp['role'] = $row['role'];
        $temp['experience'] = $row['experience'];
        $temp['description']=$row['description'];
        $temp['date']=$row['appointment_date'];
        $temp['time']=$row['appointment_time'];
        $temp['total']=$row['total'];
        $temp['image'] = DOMAIN_URL . $row['image'];
        $rows[] = $temp;
        
    }
    
    $response['success'] = true;
    $response['message'] = "Appointments listed Successfully";
    $response['data'] = $rows;
    print_r(json_encode($response));
    

}else{
    $response['success'] = false;
    $response['message'] = "Appointments Not Found";
    print_r(json_encode($response));

}

?>
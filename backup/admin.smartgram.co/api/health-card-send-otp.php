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
if (empty($_POST['mobile'])) {
    $response['success'] = false;
    $response['message'] = "Mobile is Empty";
    print_r(json_encode($response));
    return false;
}

$user_id = $db->escapeString($_POST['user_id']);
$mobile = $db->escapeString($_POST['mobile']);

$sql="SELECT * FROM health_cards WHERE health_cards.mobile=$mobile ORDER BY health_cards.mobile LIMIT 1";
$db->sql($sql);
$res=$db->getResult();
$num = $db->numRows($res);


$date = date('Y-m-d H:i:s');

echo $date;

$apiKey="OnhD3PoR0UCJmT9yKSiN1eWwaVul2z5bdA4kprQvBIE7q8xYjZB1Zqhprd5IGKlEAD9kWtyxTYcuS2fw";
$dltSenderId="SPRISP";
$messageId="164689";

$curl = curl_init();

if($num==0){
    $otp=$db->getOtp(4);
    // $otp="1234";
    
    $url=  "https://www.fast2sms.com/dev/bulkV2?authorization=$apiKey&sender_id=$dltSenderId&message=$messageId&variables_values=$otp&route=dlt&numbers=$mobile";
        
    curl_setopt_array($curl, array(
      CURLOPT_URL => $url,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'GET',
    ));
    
    $ress = curl_exec($curl);
    curl_close($curl);

    $sql="INSERT INTO health_cards(`user_id`,`mobile`,`otp`,`created_at`,`updated_at`)VALUES ('$user_id','$mobile','$otp','$date','$date')";
    $db->sql($sql);
}else{
    foreach($res as $row){
        if($row['status']=='VERIFIED'){
            $response['success'] = false;
            $response['message'] = "Mobile already added to other health card.";
            print_r(json_encode($response));
            return false;
        }else{
            $otp=$db->getOtp(4);

            //send otp
            $url="https://www.fast2sms.com/dev/bulkV2?authorization=$apiKey&sender_id=$dltSenderId&message=$messageId&variables_values=$otp&route=dlt&numbers=$mobile";
        
            curl_setopt_array($curl, array(
              CURLOPT_URL => $url,
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => '',
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 0,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => 'GET',
            ));
            
            $ress = curl_exec($curl);
            curl_close($curl);

            $sql="UPDATE health_cards SET health_cards.otp='$otp',health_cards.updated_at='$date' WHERE health_cards.mobile=$mobile";
            $db->sql($sql);
        }
    }
}

$response['success'] = true;
$response['message'] = "Otp sent successfully";
print_r(json_encode($response));

?>
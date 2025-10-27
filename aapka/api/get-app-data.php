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
    $response['message'] = "User ID is Empty";
    print_r(json_encode($response));
    return false;
}


$user_id = $db->escapeString($_POST['user_id']);

$sql = "SELECT * FROM settings";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
if ($num > 0) {
    
    $settingData=[];
    
    $settingData['name']=$res[0]['name'];
    $settingData['mobile']=$res[0]['mobile'];
    $settingData['email']=$res[0]['email'];
    $settingData['address']=$res[0]['address'];
    $settingData['whatsapp']=$res[0]['whatsapp'];
    $settingData['facebook']=$res[0]['facebook'];
    $settingData['twitter']=$res[0]['twitter'];
    $settingData['instagram']=$res[0]['instagram'];
    $settingData['version_number']=$res[0]['version_number'];
    $settingData['phonepe_mid']=$res[0]['phonepe_mid'];
    $settingData['phonepe_index']=$res[0]['phonepe_index'];
    $settingData['whatsapp_group']=$res[0]['whatsapp_group'];
    $settingData['whatsapp_group_link']=$res[0]['whatsapp_group_link'];
    $settingData['homepage_medical_loan']=$res[0]['homepage_medical_loan'];
    $settingData['medical_loan']=$res[0]['medical_loan'];
    $settingData['business_loan']=$res[0]['business_loan'];
    $settingData['personal_loan']=$res[0]['personal_loan'];
    $settingData['home_loan']=$res[0]['home_loan'];
    $settingData['used_car_loan']=$res[0]['used_car_loan'];
    $settingData['education_loan']=$res[0]['education_loan'];
    $settingData['blogs_link']=$res[0]['blogs_link'];
    
    $sql="SELECT * FROM users WHERE id=$user_id";
    $db->sql($sql);
    $res=$db->getResult();
    
    $mobile="";
    $gramMitraId="";
    
    if($db->numRows($res)>0){
        
        
        $userData=[];
        $userData['id']=$res[0]['id'];
        $userData['name']=$res[0]['name'];
        $userData['mobile']=$res[0]['mobile'];
        $mobile=$res[0]['mobile'];
        $userData['occupation']=$res[0]['occupation'];
        $userData['gender']=$res[0]['gender'];
        $userData['email']=$res[0]['email'];
        $userData['pincode']=$res[0]['pincode'];
        $userData['address']=$res[0]['address'];
        $userData['village']=$res[0]['village'];
        $userData['district']=$res[0]['district'];
        $userData['balance']=$res[0]['balance'];
        $userData['discount_balance']= $res[0]['discount_balance'];

        $userData['type']=$res[0]['type'];
        $userData['is_verified']=$res[0]['is_verified'];
        $userData['referral_code']=$res[0]['referral_code'];
        $userData['dob']=$res[0]['dob'];
        $userData['beneficiary_id']=$res[0]['beneficiary_id'];
        $userData['profile']=DOMAIN_URL .$res[0]['profile'];
        $gramMitraId=$res[0]['gram_mitra_id'];
        
        $beneId=$res[0]['beneficiary_id'];
        
        $settingData['user']=$userData;
        
        $sql="SELECT * FROM user_banks WHERE user_id=$user_id AND beneficiary_id='$beneId'";
        $db->sql($sql);
        $res=$db->getResult();
        
        if($db->numRows($res)>0){
            $userBank=[];
            $userBank['account_name']=$res[0]['account_name'];
            $userBank['account_number']=$res[0]['account_number'];
            $userBank['ifsc_code']=$res[0]['ifsc_code'];
            $userBank['beneficiary_id']=$res[0]['beneficiary_id'];
            $userBank['status']=$res[0]['status'];

            $settingData['user_bank']=$userBank;
        }
    }
    
    if($mobile!=""){
        $sql="SELECT health_cards.*,users.profile FROM health_cards LEFT JOIN users ON health_cards.card_no=users.mobile WHERE health_cards.card_no=$mobile AND health_cards.parent_id=-1";
        $db->sql($sql);
        $res=$db->getResult();
        
        if($db->numRows($res)>0){
            $res[0]['profile']=DOMAIN_URL .$res[0]['profile'];
            
            if (!empty($res[0]['dob']) && $res[0]['dob'] !== '0000-00-00' && $res[0]['dob'] !== null) {
                $cdob = new DateTime($res[0]['dob']);
                $now = new DateTime();
                $cage = $cdob->diff($now)->y;
                $res[0]['age'] = $cage;
            }
            
            $settingData['health_card']=$res[0];
            
            $hid=$res[0]['id'];
            
            $sql="SELECT * FROM health_cards WHERE parent_id=$hid";
            $db->sql($sql);
            $res=$db->getResult();
            
            $members=[];
            foreach ($res as $row) {
                if (!empty($row['dob']) && $row['dob'] !== '0000-00-00' && $row['dob'] !== null) {
                    $cdob = new DateTime($row['dob']);
                    $now = new DateTime();
                    $cage = $cdob->diff($now)->y;
                    $row['age'] = $cage;
                }
                $members[]=$row;
            }
            
            $settingData['health_card']['members']=$members;
        }
    }
    
    if($gramMitraId!=""){
            $sql="SELECT * FROM users WHERE mobile ='$gramMitraId' ORDER BY id LIMIT 1";
            $db->sql($sql);
            $res=$db->getResult();
            
            if($db->numRows($res)>0){
                $temp=[];
                $temp['id']=$res[0]['id'];
                $temp['name']=$res[0]['name'];
                $temp['mobile']=$res[0]['mobile'];
                $temp['profile']=DOMAIN_URL . $res[0]['profile'];
                
                $settingData['gram_mitra']=$temp;
            }
    }

    $response['success'] = true;
    $response['message'] = "Data fetched Successfully";
    $response['data'] = $settingData;
    print_r(json_encode($response));

}else{
    $response['success'] = false;
    $response['message'] = "No Data Found";
    print_r(json_encode($response));

}

?>
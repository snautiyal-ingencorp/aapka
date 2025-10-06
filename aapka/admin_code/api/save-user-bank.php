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
if (empty($_POST['account_name'])) {
    $response['success'] = false;
    $response['message'] = "Account name is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['account_number'])) {
    $response['success'] = false;
    $response['message'] = "Account number is Empty";
    print_r(json_encode($response));
    return false;
}
if (empty($_POST['ifsc_code'])) {
    $response['success'] = false;
    $response['message'] = "Ifsc code is Empty";
    print_r(json_encode($response));
    return false;
}

$user_id = $db->escapeString($_POST['user_id']);
$accountName = $db->escapeString($_POST['account_name']);
$accountNumber = $db->escapeString($_POST['account_number']);
$ifscCode = $db->escapeString($_POST['ifsc_code']);


$sql="SELECT * FROM wallet_transactions WHERE user_id=$user_id AND type='withdraw' AND status='PENDING'";
$db->sql($sql);
$res=$db->getResult();
$num=$db->numRows($res);

if($num>0){
    $response['success'] = false;
    $response['message'] ="Cannot change the bank details while withdrawal is in progress";
    print_r(json_encode($response));
    return true;
}

$sql="SELECT * FROM settings";
$db->sql($sql);
$res=$db->getResult();

$cashfree_key_id=$res[0]['payout_client_id'];
$cashfree_secret_key=$res[0]['payout_secret_id'];

$sql="SELECT * FROM users WHERE id=$user_id";
$db->sql($sql);
$user=$db->getResult();

$beneficiaryId=$user[0]['beneficiary_id'];

$sql = "SELECT * FROM user_banks WHERE beneficiary_id='$beneficiaryId' ORDER BY id DESC LIMIT 1";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);

if($num==1){
    if($res[0]['account_name']==$accountName && $res[0]['account_number']==$accountNumber && $res[0]['ifsc_code']==$ifscCode && $res[0]['status']=="VERIFIED"){
        
        $sql="SELECT * FROM user_banks WHERE beneficiary_id='$beneficiaryId'";
        $db->sql($sql);
        $res=$db->getResult();
        
        $response['success'] = true;
        $response['message'] ="User Bank already there";
        $response['data']=$res[0];
        print_r(json_encode($response));
        return true;
    }
}

if ($num == 1 && $beneficiaryId!="") {
    
    //Delete beneficiary and create new beneficiary and map it to the user.
    
    $curl = curl_init();

    curl_setopt_array($curl, [
      CURLOPT_URL => "https://api.cashfree.com/payout/beneficiary?beneficiary_id=$beneficiaryId",
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => "",
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 30,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => "DELETE",
      CURLOPT_HTTPHEADER => [
        "x-api-version: 2024-01-01",
        "x-client-id: $cashfree_key_id",
        "x-client-secret: $cashfree_secret_key"
      ],
    ]);
    
    $responseObj = json_decode(curl_exec($curl),true);
    $err = curl_error($curl);
    

    curl_close($curl);
    
    if(isset($responseObj) && isset($responseObj['beneficiary_status'])){
        $beneStatus=$responseObj['beneficiary_status'];
        
        $db->startTransaction();
        
        $sql = "UPDATE user_banks SET status='$beneStatus' WHERE beneficiary_id='$beneficiaryId'";
        $db->sql($sql);
        
        $sql="UPDATE users SET beneficiary_id=NULL WHERE id=$user_id";
        $db->sql($sql);
        
        
        $beneficiaryId='USER' . time() . rand(1000, 9999);
        
        $data = [
            "beneficiary_id" => $beneficiaryId,
            "beneficiary_name" => $user[0]['name'],
            "beneficiary_instrument_details" => [
                "bank_account_number" => $accountNumber,
                "bank_ifsc" => $ifscCode,
                "customer_email" => $res[0]['email']
            ],
            "beneficiary_contact_details" => [
                "beneficiary_email" => $user[0]['email'],
                "beneficiary_phone" => $user[0]['mobile'],
                "beneficiary_country_code"=>"+91"
            ]
        ];
        
        $curl = curl_init();
    
        curl_setopt_array($curl, [
          CURLOPT_URL => "https://api.cashfree.com/payout/beneficiary",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "POST",
          CURLOPT_POSTFIELDS => json_encode($data),
          CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "x-api-version: 2024-01-01",
            "x-client-id: $cashfree_key_id",
            "x-client-secret: $cashfree_secret_key"
          ],
        ]);
        
        $responseObj = json_decode(curl_exec($curl),true);
        $err = curl_error($curl);
        

        curl_close($curl);
        
        if($err){
            $db->stopTransaction(false);
        }
         
        if(isset($responseObj) && isset($responseObj['beneficiary_status'])){
            $beneStatus=$responseObj['beneficiary_status'];
            $beneId=$responseObj['beneficiary_id'];
            
            $date=date('Y-m-d H:i:s');
        
            $sql = "INSERT INTO user_banks (`user_id`,`account_name`,`account_number`,`ifsc_code`,`beneficiary_id`,`status`,`created_at`)VALUES('$user_id','$accountName','$accountNumber','$ifscCode','$beneId','$beneStatus','$date')";
            $db->sql($sql);
            
            $sql="UPDATE users SET beneficiary_id='$beneId' WHERE id=$user_id";
            $db->sql($sql);
            
            $sql="SELECT * FROM user_banks WHERE beneficiary_id='$beneId'";
            $db->sql($sql);
            $res=$db->getResult();
            
            $db->stopTransaction(true);
            $response['success'] = true;
            $response['message'] ="User Bank details updated Successfully";
            $response['data']=$res[0];
            print_r(json_encode($response));
            return true;
        }else{
            $db->stopTransaction(false);
            $response['success'] = false;
            $response['message'] ="Failed to save bank details";
            print_r(json_encode($response));
            return true;
        }
    }else{
        $response['success'] = false;
        $response['message'] ="Failed to save bank details";
        print_r(json_encode($response));
        return true;
    }
}else{
    
    //Make call to create beneficiary and map it to the user.
    
    $data = [
        "beneficiary_id" => 'USER' . time() . rand(1000, 9999),
        "beneficiary_name" => $user[0]['name'],
        "beneficiary_instrument_details" => [
            "bank_account_number" => $accountNumber,
            "bank_ifsc" => $ifscCode,
            "customer_email" => $res[0]['email']
        ],
        "beneficiary_contact_details" => [
            "beneficiary_email" => $user[0]['email'],
            "beneficiary_phone" => $user[0]['mobile'],
            "beneficiary_country_code"=>"+91"
        ]
    ];
    
    $curl = curl_init();

    curl_setopt_array($curl, [
      CURLOPT_URL => "https://api.cashfree.com/payout/beneficiary",
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => "",
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 30,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => "POST",
      CURLOPT_POSTFIELDS => json_encode($data),
      CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "x-api-version: 2024-01-01",
        "x-client-id: $cashfree_key_id",
        "x-client-secret: $cashfree_secret_key"
      ],
    ]);
    
    $responseObj = json_decode(curl_exec($curl),true);
    $err = curl_error($curl);
    
    curl_close($curl);
    

    if(isset($responseObj) && isset($responseObj['beneficiary_status'])){
        $beneStatus=$responseObj['beneficiary_status'];
        $beneId=$responseObj['beneficiary_id'];
        
        $date=date('Y-m-d H:i:s');
        
        $db->startTransaction();
    
        $sql = "INSERT INTO user_banks (`user_id`,`account_name`,`account_number`,`ifsc_code`,`beneficiary_id`,`status`,`created_at`)VALUES('$user_id','$accountName','$accountNumber','$ifscCode','$beneId','$beneStatus','$date')";
        $db->sql($sql);
        
        $sql="UPDATE users SET beneficiary_id='$beneId' WHERE id=$user_id";
        $db->sql($sql);
        
        $sql="SELECT * FROM user_banks WHERE beneficiary_id='$beneId'";
        $db->sql($sql);
        $res=$db->getResult();
        
        $db->stopTransaction(true);
        
        $response['success'] = true;
        $response['message'] ="User Bank details updated Successfully";
        $response['data']=$res[0];
        print_r(json_encode($response));
        return true;
    }else{
        $response['success'] = false;
        $response['message'] ="Failed to save bank details";
        print_r(json_encode($response));
        return true;
    }
}

?>
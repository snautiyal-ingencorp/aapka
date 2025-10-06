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

if (empty($_POST['amount'])) {
    $response['success'] = false;
    $response['message'] = "Amount is Empty";
    print_r(json_encode($response));
    return false;
}


$user_id = $db->escapeString($_POST['user_id']);
$amount = $db->escapeString($_POST['amount']);
$amount = round($amount, 2);

$date=date('Y-m-d');

if($amount<20){
    $response['success'] = false;
    $response['message'] ="Minimum withdrawal amount is Rs 20";
    print_r(json_encode($response));
    return true;
}

$sql="SELECT * FROM wallet_transactions WHERE user_id=$user_id AND type='withdraw' AND status='PENDING'";
$db->sql($sql);
$res=$db->getResult();
$num=$db->numRows($res);

if($num>0){
    $response['success'] = false;
    $response['message'] ="Cannot make new withdrawal while another is in progress";
    print_r(json_encode($response));
    return true;
}


$sql="SELECT * FROM settings";
$db->sql($sql);
$res=$db->getResult();

$cashfree_key_id=$res[0]['payout_client_id'];
$cashfree_secret_key=$res[0]['payout_secret_id'];

$sql = "SELECT * FROM users WHERE id=$user_id";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
$user=$res[0];


$beneId=$user['beneficiary_id'];


$sql="SELECT * FROM user_banks WHERE beneficiary_id='$beneId' ORDER BY id LIMIT 1";
$db->sql($sql);
$res=$db->getResult();


if($beneId=="" || $db->numRows($res)==0 || $res[0]['status']!="VERIFIED"){
    $response['success'] = false;
    $response['message'] ="Beneficiary not verified, go to bank details";
    print_r(json_encode($response));
    return true;
}


$account_name = $response['account_name'];
$account_number = $response['account_number'];
$ifsc_code = $response['ifsc_code'];


if ($num >0) {
    if($user['balance']>=$amount){
        $transferId='TRANS' . time() . rand(1000, 9999);
        $merchantTxnId="TXN".$user_id.strval((int)(microtime(true)*1000));
        $now=date('Y-m-d H:i:s');

        $data = [
                  "transfer_id"=>$transferId,
                  "transfer_amount"=> $amount,
                  "beneficiary_details"=> [
                    "beneficiary_id"=> $beneId
                  ]
                ];
                
        $db->startTransaction();

         $sql = "INSERT INTO wallet_transactions(`user_id`,`date`,`amount`,`type`,`status`,`status_message`,`account_number`,`ifsc`,`account_name`,`beneficiary_id`,`cf_order_id`,`txn_id`,`withdrawal_status`,`withdrawal_at`)VALUES('$user_id','$date','$amount','withdraw','PENDING','Withdrawal request under process','$account_number','$ifsc_code','$account_name','$beneId','$transferId','$merchantTxnId','PENDING','$now')";
        $db->sql($sql);
        
        $lastTxnId=$db->getLastInsertedId();

        
        $updatedWalletBalance=$user['balance']-$amount;
        
        $sql="UPDATE users SET balance=$updatedWalletBalance WHERE id=$user_id";
        $db->sql($sql);
        
        
        $curl = curl_init();
    
        curl_setopt_array($curl, [
          CURLOPT_URL => "https://api.cashfree.com/payout/transfers",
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
        
        // echo json_encode($responseObj);
        if(isset($responseObj) && isset($responseObj['status'])){
            $statusMessage="";
            $withdrawalStatus=$responseObj['status'];
            
            if($withdrawalStatus=="SUCCESS"){
                $statusMessage="Withdrawal proceeded successfully";
            }else if($withdrawalStatus=="RECEIVED" || $withdrawalStatus=="PENDING" || $withdrawalStatus=="APPROVAL_PENDING"){
                $statusMessage="Withdrawal under progress";
            }else{
                $statusMessage="Failed to withdraw";
            }
            
              if($responseObj['status']=="SUCCESS"){
                  //success
                  $sql="UPDATE wallet_transactions SET status_message='$statusMessage',status='SUCCESS',withdrawal_status='$withdrawalStatus',withdrawal_at='$now',updated_at='$now' WHERE id=$lastTxnId";
                  $db->sql($sql);
                  
              }else if($responseObj['status']=="RECEIVED" || $responseObj['status']=="PENDING" || $responseObj['status']=="APPROVAL_PENDING"){
                  //Pending
                  $sql="UPDATE wallet_transactions SET status_message='$statusMessage',withdrawal_status='$withdrawalStatus',withdrawal_at='$now',updated_at='$now' WHERE id=$lastTxnId";
                  $db->sql($sql);
              }else{
                  //Failed
                  $sql="UPDATE wallet_transactions SET status_message='$statusMessage',status='FAILED',withdrawal_status='$withdrawalStatus',withdrawal_at='$now',updated_at='$now' WHERE id=$lastTxnId";
                  $db->sql($sql);
                  
                    $sql = "SELECT * FROM users WHERE id=$user_id";
                    $db->sql($sql);
                    $res = $db->getResult();
                    $num = $db->numRows($res);
                    $user=$res[0];
                  
                    $updatedWalletBalance=$user['balance']+$amount;
        
                    $sql="UPDATE users SET balance=$updatedWalletBalance WHERE id=$user_id";
                    $db->sql($sql);
              }
              
            $sql="SELECT * FROM wallet_transactions WHERE id=$lastTxnId";
            $db->sql($sql);
            $res=$db->getResult();
          
            $db->stopTransaction(true);
            $response['success'] = true;
            $response['message'] = $statusMessage;
            $response['data'] = $res[0];
            print_r(json_encode($response));
        }else{
            $db->stopTransaction(false);
            $response['success'] = false;
            $response['message'] = "Failed to withdraw";
            print_r(json_encode($response));
        }
        
    }else{
        $response['success'] = false;
        $response['message'] = "Insufficient wallet balance";
        print_r(json_encode($response));
    }
}else{
    $response['success'] = false;
    $response['message'] = "User Not Found";
    print_r(json_encode($response));

}

?>
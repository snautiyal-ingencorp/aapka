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


$rawInput = file_get_contents("php://input");
$logFile = __DIR__ . "/cashfree_webhook_log.txt"; // Save in same directory
file_put_contents($logFile, "==== [" . date('Y-m-d H:i:s') . "] ====\n" . $rawInput . "\n\n", FILE_APPEND);

$data = json_decode($rawInput, true);

if(!isset($data['data']['transfer_id'])){
    echo json_encode(['status'=>"success",'message'=>'Transfer id not found']);
    return;
}

$transferId=$data['data']['transfer_id'];


$date=date('Y-m-d');


$sql="SELECT * FROM wallet_transactions WHERE cf_order_id='$transferId'";
$db->sql($sql);
$res=$db->getResult();
$num=$db->numRows($res);


if($num>0){
    $amount=$res[0]['amount'];
    $lastTxnId=$res[0]['id'];
    $user_id=$res[0]['user_id'];
    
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
    
    $now=date('Y-m-d H:i:s');

    $curl = curl_init();

    curl_setopt_array($curl, [
      CURLOPT_URL => "https://api.cashfree.com/payout/transfers?transfer_id=".$transferId,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => "",
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 30,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => "GET",
      CURLOPT_HTTPHEADER => [
        "x-api-version: 2024-01-01",
        "x-client-id: $cashfree_key_id",
        "x-client-secret: $cashfree_secret_key"
      ],
    ]);
    
    $responseObj = json_decode(curl_exec($curl),true);
    $err = curl_error($curl);
    
    curl_close($curl);
    
    if($err){
        $response['success'] = false;
        $response['message'] = "Failed to get withdrawal status";
        print_r(json_encode($response));
        return false;
    }
    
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
    }
    
    
}else{
    $response['success'] = false;
    $response['message'] = "No pending withdrawal";
    print_r(json_encode($response));
    return false;
}

?>
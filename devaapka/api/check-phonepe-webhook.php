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

if(!isset($data['data']['order']['order_id'])){
    echo json_encode(['status'=>"success",'message'=>'Order id not found']);
    return;
}

$cfOrderId=$data['data']['order']['order_id'];

$sql = "SELECT * FROM settings";
$db->sql($sql);
$res = $db->getResult();

$cashfreeKeyId=$res[0]['cashfree_app_id'];
$cashfreeSecretKey=$res[0]['cashfree_secret_key'];

$sql = "SELECT * FROM wallet_transactions WHERE cf_order_id='" . $cfOrderId."'";
$db->sql($sql);
$res = $db->getResult();

if($db->numRows($res)==0){
    echo json_encode(['status'=>"success",'message'=>'Transaction not found']);
    return;
}

$merchant_txn_id=$res[0]['txn_id'];

$url="https://api.cashfree.com/pg/orders/$cfOrderId";

$curl = curl_init();

$headers = [
        "X-Client-Secret: $cashfreeSecretKey",
        "X-Client-Id: $cashfreeKeyId",
        "x-api-version: 2023-08-01",
        "Accept: application/json"
    ];
        
curl_setopt_array($curl, array(
  CURLOPT_URL => $url,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_HTTPHEADER => $headers,
));

$responseObj = json_decode(curl_exec($curl),true);
$error = curl_error($ch);
curl_close($curl);



if($responseObj!=''&& isset($responseObj['cf_order_id']) && $responseObj['order_id']==$res[0]['cf_order_id']){
        $txnId=$res[0]['id'];
        $amount=$res[0]['amount'];
        $userId=$res[0]['user_id'];
        $txnType=$res[0]['type'];
        
        if($res[0]['status']=='PENDING'){
            $paymentStatus="PENDING";
            if($responseObj['order_status']=='PAID'){
                $paymentStatus="SUCCESS";
                
                if($txnType=='order'){
                    $sql="UPDATE orders SET status='Ordered' WHERE txn_id=$txnId";
                    $db->sql($sql);
                    
                    $sql = "DELETE FROM cart WHERE user_id = '$userId'";
                    $db->sql($sql);
               }else if($txnType=='appointment'){
                   $sql="UPDATE appointments SET status='Booked' WHERE txn_id=$txnId";
                    $db->sql($sql);
               }else if($txnType=='hospital_appointment'){
                   $sql="UPDATE hospital_doctor_bookings SET status='Booked' WHERE txn_id=$txnId";
                    $db->sql($sql);
               }else if($txnType=='lab_test'){
                   $sql="UPDATE test_bookings SET status='Booked' WHERE txn_id=$txnId";
                    $db->sql($sql);
               }else if($txnType=='hospital_package'){
                   $sql="UPDATE hospital_package_bookings SET status='Booked' WHERE txn_id=$txnId";
                    $db->sql($sql);
               }else if($txnType=='health_card'){
                   $sql="UPDATE health_cards SET status='VERIFIED' WHERE txn_id=$txnId";
                    $db->sql($sql);
               }else if($txnType=='wallet'){
                   $sql = "UPDATE users SET balance= balance + $amount WHERE id=" . $userId;
                    $db->sql($sql);
               }
                
            }else if($responseObj['order_status']!='ACTIVE'){
               $paymentStatus="FAILED";
               
               if($txnType=='order'){
                    $sql="UPDATE orders SET status='Failed' WHERE txn_id=$txnId";
                    $db->sql($sql);
               }else if($txnType=='appointment'){
                   $sql="UPDATE appointments SET status='Failed' WHERE txn_id=$txnId";
                    $db->sql($sql);
               }else if($txnType=='lab_test'){
                   $sql="UPDATE test_bookings SET status='Failed' WHERE txn_id=$txnId";
                    $db->sql($sql);
               }else if($txnType=='hospital_appointment'){
                   $sql="UPDATE hospital_doctor_bookings SET status='Failed' WHERE txn_id=$txnId";
                    $db->sql($sql);
               }else if($txnType=='hospital_package'){
                   $sql="UPDATE hospital_package_bookings SET status='Failed' WHERE txn_id=$txnId";
                    $db->sql($sql);
               }
                
            }
            
            $sql="UPDATE wallet_transactions SET status='$paymentStatus' WHERE txn_id='$merchant_txn_id'";
            $db->sql($sql);
        }
        
        $responseData=[];
        
        $sql = "SELECT * FROM wallet_transactions WHERE txn_id='" . $merchant_txn_id."'";
        $db->sql($sql);
        $res = $db->getResult();
        
        $responseData['txn_id']=$res[0]['txn_id'];
        $responseData['status']=$res[0]['status'];
        $responseData['type']=$txnType;
        
       if($txnType=='wallet'){
            $sql = "SELECT * FROM wallet_transactions WHERE id=" . $txnId;
            $db->sql($sql);
            $res = $db->getResult();
            
            $responseData['type_id']=$res[0]['id'];
            
            $sql="SELECT * FROM users WHERE id=$userId";
            $db->sql($sql);
            $res=$db->getResult();
            
            $responseData['balance']=$res[0]['balance'];
            
        }else if($txnType=='order'){
            $sql="SELECT id FROM orders WHERE txn_id=$txnId";
            $db->sql($sql);
            $res=$db->getResult();
            
            $responseData['type_id']=$res[0]['id'];
       }else if($txnType=='appointment'){
            $sql="SELECT id FROM appointments WHERE txn_id=$txnId";
            $db->sql($sql);
            $res=$db->getResult();
            
            $responseData['type_id']=$res[0]['id'];
       }else if($txnType=='lab_test'){
            $sql="SELECT id FROM test_bookings WHERE txn_id=$txnId";
            $db->sql($sql);
            $res=$db->getResult();
            
            $responseData['type_id']=$res[0]['id'];
       }
        
        $response['success'] = true;
        $response['message'] = "Phonepe Status fetched Successfully";
        $response['data']=$responseData;
        print_r(json_encode($response));
    }else{
        $sql = "SELECT * FROM wallet_transactions WHERE txn_id='" . $merchant_txn_id."'";
        $db->sql($sql);
        $res = $db->getResult();
        
        $txnId=$res[0]['id'];
        $txnType=$res[0]['type'];
        $responseData['txn_id']=$res[0]['txn_id'];
        $responseData['status']=$res[0]['status'];
        $responseData['type']=$txnType;
        
        
        if($txnType=='order'){
            $sql="SELECT id FROM orders WHERE txn_id=$txnId";
            $db->sql($sql);
            $res=$db->getResult();
            
            $responseData['type_id']=$res[0]['id'];
            
       }else if($txnType=='hospital_appointment'){
            $sql="SELECT id FROM hospital_doctor_bookings WHERE txn_id=$txnId";
            $db->sql($sql);
            $res=$db->getResult();
            
            $responseData['type_id']=$res[0]['id'];
            
       }else if($txnType=='hospital_package'){
            $sql="SELECT id FROM hospital_package_bookings WHERE txn_id=$txnId";
            $db->sql($sql);
            $res=$db->getResult();
            
            $responseData['type_id']=$res[0]['id'];
           
       }else if($txnType=='appointment'){
            $sql="SELECT id FROM appointments WHERE txn_id=$txnId";
            $db->sql($sql);
            $res=$db->getResult();
            
            $responseData['type_id']=$res[0]['id'];
            
       }else if($txnType=='lab_test'){
            $sql="SELECT id FROM test_bookings WHERE txn_id=$txnId";
            $db->sql($sql);
            $res=$db->getResult();
            
            $responseData['type_id']=$res[0]['id'];
           
       }else if($txnType=='health_card'){
            $sql="SELECT id FROM health_cards WHERE txn_id=$txnId";
            $db->sql($sql);
            $res=$db->getResult();
            
            $responseData['type_id']=$res[0]['id'];
       }else if($txnType=="wallet"){
           $sql="SELECT id FROM wallet_transactions WHERE txn_id=$txnId";
            $db->sql($sql);
            $res=$db->getResult();
            
            $responseData['type_id']=$res[0]['id'];
       }

        
        $response['success'] = true;
        $response['message'] = "Phonepe Status fetched Successfully";
        $response['data']=$responseData;
        print_r(json_encode($response));
    }

?>


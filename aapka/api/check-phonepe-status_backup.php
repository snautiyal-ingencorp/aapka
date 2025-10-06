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

if ($_POST['user_id']=='') {
    $response['success'] = false;
    $response['message'] = "User Id is Empty";
    print_r(json_encode($response));
    return false;
}
if ($_POST['merchant_txn_id']=='') {
    $response['success'] = false;
    $response['message'] = "Merchant Transaction ID is Empty";
    print_r(json_encode($response));
    return false;
}


$user_id = $db->escapeString($_POST['user_id']);
$merchant_txn_id = $db->escapeString($_POST['merchant_txn_id']);


$sql = "SELECT * FROM settings";
$db->sql($sql);
$res = $db->getResult();

$merchantId=$res[0]['phonepe_mid'];
$key=$res[0]['phonepe_key'];
$index=$res[0]['phonepe_index'];


$xVerify=hash('sha256','/pg/v1/status/'.$merchantId.'/'.$merchant_txn_id.$key).'###'.$index;


$url="https://api.phonepe.com/apis/hermes/pg/v1/status/$merchantId/$merchant_txn_id";

$curl = curl_init();
        
curl_setopt_array($curl, array(
  CURLOPT_URL => $url,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_HTTPHEADER => array(
        "Content-Type:application/json",
        "X-VERIFY:$xVerify",
        "X-MERCHANT-ID:$merchantId"
      ),
));

$responseObj = json_decode(curl_exec($curl),true);
curl_close($curl);


if($responseObj!=''&& $responseObj['success']==true && $responseObj['code']!='INTERNAL_SERVER_ERROR'){
        $merchantTxnId=$responseObj['data']['merchantTransactionId'];
        

        
        $sql = "SELECT * FROM wallet_transactions WHERE txn_id='" . $merchantTxnId."'";
        $db->sql($sql);
        $res = $db->getResult();
        
        $txnId=$res[0]['id'];
        $amount=$res[0]['amount'];
        $userId=$res[0]['user_id'];
        $txnType=$res[0]['type'];
        
        if($res[0]['status']=='PENDING'){
            $transactionId=$responseObj['data']['transactionId'];
            $paymentStatus="";
            if($responseObj['code']=='PAYMENT_SUCCESS'){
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
                
            }else if($responseObj['code']=='PAYMENT_PENDING'){
                $paymentStatus="PENDING";
            }else{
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
            
            $sql="UPDATE wallet_transactions SET phonepe_txn_id='$transactionId',status='$paymentStatus' WHERE txn_id='$merchantTxnId'";
            $db->sql($sql);
        }
        
        $responseData=[];
        
        $sql = "SELECT * FROM wallet_transactions WHERE txn_id='" . $merchantTxnId."'";
        $db->sql($sql);
        $res = $db->getResult();
        

        $responseData['txn_id']=$res[0]['txn_id'];
        $responseData['status']=$res[0]['status'];
        
        if($txnType=='health_card'){
            $sql = "SELECT * FROM health_cards WHERE txn_id='" . $merchantTxnId."'";
            $db->sql($sql);
            $res = $db->getResult();
            
            $responseData['id']=$res[0]['id'];
        }else if($txnType=='wallet'){
            $sql = "SELECT * FROM users WHERE id=" . $userId;
            $db->sql($sql);
            $res = $db->getResult();
            
            $responseData['balance']=$res[0]['balance'];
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
       }

        
        $response['success'] = true;
        $response['message'] = "Phonepe Status fetched Successfully";
        $response['data']=$responseData;
        print_r(json_encode($response));
    }

?>


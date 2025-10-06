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

$sql = "SELECT * FROM users WHERE id='$user_id'";
$db->sql($sql);
$res = $db->getResult();

$userName=$res[0]['name'];
$userEmail=$res[0]['email'];
$gstNumber=$res[0]['gst'];

$sql = "SELECT * FROM orders WHERE user_id='$user_id'";
$db->sql($sql);
$res = $db->getResult();
$num = $db->numRows($res);
if ($num >= 1){
    
        $sql = "SELECT *,orders.id AS id,orders.status AS status,products.product_name FROM orders LEFT JOIN products ON orders.product_id=products.id WHERE orders.user_id='$user_id' AND orders.status!='Pending' ORDER BY orders.id DESC";
        $db->sql($sql);
        $res = $db->getResult();
        $num = $db->numRows($res);
        
        
            $productId=-1;
            foreach ($res as $row) {
                $oid=$row['id'];
                $orderdate=$row['order_date'];
                $pmethod=$row['method'];
                $oaddress=$row['address'];
                $omobile=$row['mobile'];
                $productId=$row['product_id'];
                
                $sql="SELECT * FROM order_items LEFT JOIN products ON order_items.product_id=products.id WHERE order_items.order_id='$oid'";
                
                $db->sql($sql);
                $rres=$db->getResult();
                $nnum=$db->numRows($rres);
                
                $productNames=$row['product_name'];

                $productItems="";
                $i=1;
                
                if($nnum>0){
                    $productNames="";
                    foreach($rres as $rrow){
                        $productNames.=$rrow['product_name'].',';
                        $pname=$rrow['product_name'];
                        $pquantity=$rrow['quantity'];
                        $prate=$rrow['price'];
                        $ptotal=$rrow['total'];
                        $pgst=$rrow['gst_amount'];
                        $pgrandtotal=$ptotal+$pgst;
                        
                        if($productId==-1){
                            $productItems.='<tr>
                                <td style="width: 2%;">'.$i.'</td>
                                <td style="width: 48%;">
                                    <div>'.$pname.'</div>
                                </td>
                                <td style="width: 10%;">'.$pquantity.'</td>
                                <td style="width: 10%;">'.$prate.'</td>
                                <td style="width: 10%;">'.$ptotal.'</td>
                                <td style="width: 10%;">'.$pgst.'</td>
                                <td style="width: 10%;">'.$pgrandtotal.'</td>
                            </tr>';
                        }
                        
                    $i++;
                    }
                }
                
                $deliveryCharges=$row['delivery_charges'];
                $discountTotal=$row['discount'];
                $taxableAmount=$row['total'];
                $gstTotal=$row['gst_total'];
                $subTotal=$taxableAmount+$gstTotal;
                $grandTotal=$taxableAmount+$gstTotal-$discountTotal+$deliveryCharges;
                $ceilGrandTotal=ceil($grandTotal);
                $roundOff=round($ceilGrandTotal-$grandTotal,2);
                $totalInWords=getInWords($ceilGrandTotal);
                
                
                if($productId==-1){
                $receipt='<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reciept</title>

    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            }
            td{
                padding: 12px;
            }
            div{
                font-weight: 400;
                line-height: 24px;
                text-align: start;
            }

            .product td{
                text-align: center;
            }


            .total{
                border: none;
            }

            .total tr{
                border: none;
            }
            .total tr td{
                border: none;
                padding: 4px;
            }
    </style>

</head>
<body>
    <div style="font-weight: 600;text-align: center;">TAX INVOICE</div>
    <table style="width: 100%;">
        <tr>
          <td style="width: 50%;">
            <div style="font-weight: 600;">SP RURAL INDIA SERVVICES PRIVATE LIMITED</div>
            <div>Khasra no.-601, Plot no.-580, G T Road, New, Kot Gaon, Ghaziabad</div>
            <div>Ghaziabad, Uttar Pradesh, 201001,</div>
            <div>Ghaziabad, 201001, Uttar Pradesh</div>
            <div>GSTIN: 09ABLCS4119F1Z7</div>
            <div>PHONE: +919667033044</div>
            <div>EMAIL: admin@smartgram.co</div>
          </td>
          <td>
            <div style="font-weight: 600;">ORDER ID.</div>
            <div>'.$oid.'</div>
          </td>
          <td>
            <div style="font-weight: 600;">ISSUE DATE</div>
            <div>'.$orderdate.'</div>
          </td>
          <td>
            <div style="font-weight: 600;">PAYMENT METHOD</div>
            <div>'.$pmethod.'</div>
          </td>
        </tr>
        <tr>
            <td style="width: 50%;">
                <div style="font-weight: 600;">BILLING DETAILS</div>
                <div style="font-weight: 600;">'.$userName.'</div>
                <div>ADDRESS: '.$oaddress.'</div>
                <div>PHONE: '.$omobile.'</div>
                <div>EMAIL: '.$userEmail.'</div>';
                
                if($gstNumber!=""){
                    $receipt=$receipt.'<div>GST: '.$gstNumber.'</div>'; 
                }
                
                $receipt=$receipt.'</td>
        </tr>
        
      </table>
      <table class="product" style="width: 100%;border-top: none;">
        <tr style="border-top: none;">
            <th style="border-top: none; width: 2%;">#</th>
            <th style="border-top: none; width: 48%;">ITEM DETAILS</th>
            <th style="border-top: none; width: 10%;">QTY</th>
            <th style="border-top: none; width: 10%;">RATE</th>
            <th style="border-top: none; width: 10%;">TOTAL</th>
            <th style="border-top: none; width: 10%;">TAX(GST)</th>
            <th style="border-top: none; width: 10%;">GRAND TOTAL</th>
        </tr>'.$productItems.'
        <tr>
            <td style="width: 2%;"></td>
            <td style="width: 48%;">
            </td>
            <td style="width: 10%;"></td>
            <td style="width: 10%;"></td>
            <td style="width: 10%;"></td>
            <td style="width: 10%;"></td>
            <td style="width: 10%;"></td>
        </tr>
      </table>
      <table class="down" style="width: 100%;border-top: none;" >
        <tr style="border-top: none;">
            <td style="border-top: none;vertical-align: top;width: 50%;">
                <div><span style="font-weight: 600;">Amount in words: </span>'.$totalInWords.'</div>
            </td>
            <td style="border-top: none;width: 50%;">
                <table class="total" style="width: 100%;">
                    <tr>
                        <td>Sub-Total</td>
                        <td style="text-align: end;">Rs '.$subTotal.'</td>
                    </tr>
                    <tr>
                        <td>Discount(-)</td>
                        <td style="text-align: end;">Rs '.$discountTotal.'</td>
                    </tr>
                    <tr>
                        <td>Total Taxable Amount</td>
                        <td style="text-align: end;">Rs '.$taxableAmount.'</td>
                    </tr>
                    <tr>
                        <td>IGST(+)</td>
                        <td style="text-align: end;">Rs '.$gstTotal.'</td>
                    </tr>
                    <tr>
                        <td>Delivery Charges</td>
                        <td style="text-align: end;">Rs '.$deliveryCharges.'</td>
                    </tr>
                    <tr>
                        <td>Rounding off(+)</td>
                        <td style="text-align: end;">Rs '.$roundOff.'</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #000;">
                     
                    </tr>
                    <tr style="font-weight: 600;">
                        <td>Grand Total</td>
                        <td style="text-align: end;">Rs '.$ceilGrandTotal.'</td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr style="border-top: none;">
            <td style="border-top: none;vertical-align: top;width: 50%;">
                <div style="font-weight: 600;">Declaration</div>
                <div>We declare that this TAX INVOICE shows the actual price of goods described and that all particulars are true & correct.</div>
            </td>
            <td style="border-top: none;width: 50%;">
                <div style="text-align: center;">For SP RURAL INDIA SERVICES PRIVATE LIMITED</div>
                <div style="text-align: center;"><img src="images/profile/11706500026.png" alt="" width="120px" height="120px"></div>
                <div style="text-align: center;">Authorized Signatory</div>
            </td>
        </tr>

        <tr style="border-top: none;">
            <td style="border-top: none;vertical-align: top;width: 50%;border-right: none;">
                <div>This is computer generated TAX INVOICE.</div>
            </td>
        </tr>
        
      </table>
</body>
</html>';

}
                
                
                $productNames= substr($productNames,0,-1);
                

                $temp['id'] = $row['id'];
                $temp['user_id'] = $row['user_id'];
                $temp['method'] = $row['method'];
                $temp['total'] = $row['total'];
                $temp['quantity'] =$row['quantity'];
                $temp['address'] = $row['address'];
                $temp['mobile'] = $row['mobile'];
                $temp['delivery_charges'] = $row['delivery_charges'];
                $temp['status'] = $row['status'];
                $temp['product_name'] = $productNames;
                $temp['order_date'] = $row['order_date'];
                $temp['discount']=$row['discount'];
                $temp['gst_total']=$row['gst_total'];
                
                if($productId==-1){
                   $temp['receipt']=$receipt; 
                }
                $rows[] = $temp;
                
            }
        
            $response['success'] = true;
            $response['message'] = "Orders listed Successfully";
            $response['data'] = $rows;
            print_r(json_encode($response));
 }

else {
    $response['success'] = false;
    $response['message'] = "No Orders Found";
    print_r(json_encode($response));

}

function getInWords($number){
    $no = floor($number);
   $point = round($number - $no, 2) * 100;
   $hundred = null;
   $digits_1 = strlen($no);
   $i = 0;
   $str = array();
   $words = array('0' => '', '1' => 'one', '2' => 'two',
    '3' => 'three', '4' => 'four', '5' => 'five', '6' => 'six',
    '7' => 'seven', '8' => 'eight', '9' => 'nine',
    '10' => 'ten', '11' => 'eleven', '12' => 'twelve',
    '13' => 'thirteen', '14' => 'fourteen',
    '15' => 'fifteen', '16' => 'sixteen', '17' => 'seventeen',
    '18' => 'eighteen', '19' =>'nineteen', '20' => 'twenty',
    '30' => 'thirty', '40' => 'forty', '50' => 'fifty',
    '60' => 'sixty', '70' => 'seventy',
    '80' => 'eighty', '90' => 'ninety');
   $digits = array('', 'hundred', 'thousand', 'lakh', 'crore');
   while ($i < $digits_1) {
     $divider = ($i == 2) ? 10 : 100;
     $number = floor($no % $divider);
     $no = floor($no / $divider);
     $i += ($divider == 10) ? 1 : 2;
     if ($number) {
        $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
        $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
        $str [] = ($number < 21) ? $words[$number] .
            " " . $digits[$counter] . $plural . " " . $hundred
            :
            $words[floor($number / 10) * 10]
            . " " . $words[$number % 10] . " "
            . $digits[$counter] . $plural . " " . $hundred;
     } else $str[] = null;
  }
  $str = array_reverse($str);
  $result = implode('', $str);
  $points = ($point) ?
    "." . $words[$point / 10] . " " . 
          $words[$point = $point % 10] : '';
  return $result . "Rupees";
}

?>
<?php
include_once('includes/functions.php');
date_default_timezone_set('Asia/Kolkata');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;
// session_start();
$order_id = $_GET['id'];
$sql = "SELECT *,orders.id AS id,orders.status AS status,orders.gst_total as gst_total,orders.total+orders.gst_total+orders.delivery_charges-orders.discount as grand_total FROM orders,users WHERE users.id=orders.user_id AND orders.id = $order_id";
$db->sql($sql);
$res = $db->getResult();

function addZero($num){
    $count=6-strlen($num);
    
    $zeros="";
    for($i=0;$i<$count;$i++){
        $zeros.="0";
    }
    
    return $zeros.$num;
}

?>
<section class="content-header">
    <h1>View Order</h1>
    <?php echo isset($error['add_menu']) ? $error['add_menu'] : ''; ?>
    <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
    </ol>

</section>
<section class="content">
<div class="row">
            <div class="col-md-4">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Order Detail</h3>
                    </div><!-- /.box-header -->
                    <div class="box-body">
                    <table class="table table-bordered">
                            <tr>
                                <th style="width: 200px">ID</th>
                                <td><?php echo 'OD'.addZero($res[0]['id']) ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Name</th>
                                <td><?php echo $res[0]['name'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Mobile</th>
                                <td><?php echo $res[0]['mobile'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Items</th>
                                <td><?php echo $res[0]['quantity'] ?></td>
                            </tr>
                           
                            <tr>
                                <th style="width: 200px">Address</th>
                                <td><?php echo $res[0]['address'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Village</th>
                                <td><?php echo $res[0]['village'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">PinCode</th>
                                <td><?php echo $res[0]['pincode'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">District</th>
                                <td><?php echo $res[0]['district'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Payment Method</th>
                                <td><?php echo $res[0]['method'] ?></td>
                            </tr>
                             <tr>
                                <th style="width: 200px">Total</th>
                                <td><?php echo $res[0]['total'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">GST Total</th>
                                <td><?php echo $res[0]['gst_total'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Delivery Charges</th>
                                <td><?php echo $res[0]['delivery_charges'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Discount</th>
                                <td><?php echo $res[0]['discount'] ?></td>
                            </tr>
                             <tr>
                                <th style="width: 200px">Grand Total</th>
                                <td><?php echo ceil($res[0]['grand_total']) ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Status</th>
                                <td>
                                    <?php 
                                    if($res[0]['status']==0){ ?>
                                    <p class="text text-info">Booked</p>
                                    <?php
                                    }
                                    else if($res[0]['status']==1){?>
                                    <p class="text text-success">Confirmed</p>
                                    <?php
                                    }
                                    else{
                                        ?>
                                        <p class="text text-danger">Completed</p>
                                <?php
                                    }
                                    ?>

                                </td>
                            </tr>
                         </table>
    
                    </div><!-- /.box-body -->
                    <?php
                    $order_id = $_GET['id'];

                    if (isset($_POST['btnUpdate'])) {
                        
                        $seller_id = $ID;
                        $status = $db->escapeString($_POST['status']);    
                    
                            $sql = "UPDATE orders SET `status` = '$status' WHERE id = '" . $order_id . "'";
                            $db->sql($sql);
                            $order_result = $db->getResult();
                            if (!empty($order_result)) {
                                $order_result = 0;
                            } else {
                                $order_result = 1;
                            }
                            if ($order_result == 1 ) {
                                $error['add_menu'] = "<section class='content-header'>
                                                                    <span id='success' class='label label-success'>Updated Successfully</span>
                                                                    
                                                                     </section>";
                            } else {
                                $error['add_menu'] = " <span class='label label-danger'>Failed</span>";
                            }
                    }
                    $sql_query = "SELECT status FROM orders WHERE id = '" . $order_id . "'";
                    $db->sql($sql_query);
                    
                    $res = $db->getResult();
                    
                    ?>
                    <section class="content-header">
                        <?php echo isset($error['add_menu']) ? $error['add_menu'] : ''; ?>
                    </section>
                <form id='add_product_form' method="post" enctype="multipart/form-data">
                
                    
                    <div class="box-body">
                        <div class="col-md-6">
                            <div class="form-group" >
                                <label for="exampleInputEmail1">Status</label><i class="text-danger asterik">*</i><?php echo isset($error['status']) ? $error['status'] : ''; ?>
                                <select name="status" class="form-control" required>
                                <option value="0" <?php if ($res[0]['status'] == "0") {echo "selected";} ?>>Booked</option>
                                <option value="1" <?php if ($res[0]['status'] == "1") {echo "selected";} ?>>Confirmed</option>         
                                <option value="2" <?php if ($res[0]['status'] == "2") {echo "selected";} ?>>Completed</option>                                                                            
                                </select>
                            </div>
                       </div>
                    </div>
                    <div class="box-footer">
                        <input type="submit" class="btn-primary btn" value="Update" name="btnUpdate" />
                        <!--<div  id="res"></div>-->
                    </div>
                </form>
            </div><!--box--->

            </div>
            
            <div class="col-md-8">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Products</h3>
                    </div><!-- /.box-header -->
                    <div class="box-body">
                    <table id='users_table' class="table table-hover" data-toggle="table" data-url="<?php echo 'api-firebase/get-bootstrap-table-data.php?table=order-products&id='.$order_id; ?>" data-page-list="[5, 10, 20, 50, 100, 200]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
                            "fileName": "order-products-list-<?= date('d-m-Y') ?>",
                            "ignoreColumn": ["operate"] 
                        }'>
                            <thead>
                                <tr>
                                    <th  data-field="id" data-sortable="true">ID</th>
                                    <th  data-field="name" data-sortable="true">Product Name</th>
                                    <th  data-field="image">Product Image</th>
                                    <th  data-field="brand" data-sortable="true">Brand</th>
                                    <th  data-field="mrp" data-sortable="true"> MRP</th>
                                    <th  data-field="price" data-sortable="true">Price</th>
                                    <th  data-field="quantity" data-sortable="true">Quantity</th>
                                    <th  data-field="gst" data-sortable="true">GST(%)</th>
                                    <th  data-field="total" data-sortable="true">Total</th>
                                    <th  data-field="gst_total" data-sortable="true">GST Total</th>
                                    <th  data-field="grand_total" data-sortable="true">Grand Total</th>
                                </tr>
                            </thead>
                        </table>
                    </div><!-- /.box-body -->
                   
            </div><!--box--->

            </div>
            
        </div>
</section>
<div class="separator"> </div>

<script>
    if ($("#success").text() == "Updated Successfully")
    {
        setTimeout(showpanel, 1000);
        
    }
    function showpanel() {     
        window.location.replace("orders.php");
 }
</script>

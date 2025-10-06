<?php
include_once('includes/functions.php');
date_default_timezone_set('Asia/Kolkata');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;
// session_start();
$warranty_id = $_GET['id'];
$sql = "SELECT warranties.*,users.name AS user_name FROM warranties LEFT JOIN users ON warranties.user_id=users.id WHERE  warranties.id = $warranty_id";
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
    <h1>View Warranty</h1>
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
                        <h3 class="box-title">Warranty Detail</h3>
                    </div><!-- /.box-header -->
                    <div class="box-body">
                    <table class="table table-bordered">
                            <tr>
                                <th style="width: 200px">ID</th>
                                <td><?php echo $res[0]['id'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Order Number</th>
                                <td><?php echo 'OD'.addZero($res[0]['order_number']) ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">User Name</th>
                                <td><?php echo $res[0]['user_name'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Product Name</th>
                                <td><?php echo $res[0]['product_name'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Health Card Number</th>
                                <td><?php echo $res[0]['health_card_number'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Customer Name</th>
                                <td><?php echo $res[0]['customer_name'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Customer Phone</th>
                                <td><?php echo $res[0]['customer_phone'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Date Of Purchase</th>
                                <td><?php echo $res[0]['date_of_purchase'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Address</th>
                                <td><?php echo $res[0]['address'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Date Time</th>
                                <td><?php echo $res[0]['created_at'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Status</th>
                                <td>
                                    <?php 
                                    if($res[0]['status']=='Applied'){ ?>
                                    <p class="text text-info">Applied</p>
                                    <?php
                                    }
                                    else if($res[0]['status']=='Claimed'){?>
                                    <p class="text text-success">Claimed</p>
                                    <?php
                                    }
                                    else{
                                        ?>
                                        <p class="text text-danger">Rejected</p>
                                <?php
                                    }
                                    ?>

                                </td>
                            </tr>
                         </table>
    
                    </div><!-- /.box-body -->
                    <?php
                    $warranty_id = $_GET['id'];

                    if (isset($_POST['btnUpdate'])) {
                        
                        $status = $db->escapeString($_POST['status']);    
                    
                            $sql = "UPDATE warranties SET `status` = '$status' WHERE id = '" . $warranty_id . "'";
                            $db->sql($sql);
                            $warranty_result = $db->getResult();
                            if (!empty($warranty_result)) {
                                $warranty_result = 0;
                            } else {
                                $warranty_result = 1;
                            }
                            if ($warranty_result == 1 ) {
                                $error['add_menu'] = "<section class='content-header'>
                                                                    <span id='success' class='label label-success'>Updated Successfully</span>
                                                                    
                                                                     </section>";
                            } else {
                                $error['add_menu'] = " <span class='label label-danger'>Failed</span>";
                            }
                    }
                    $sql_query = "SELECT status FROM warranties WHERE id = '" . $warranty_id . "'";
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
                                <option value="0" <?php if ($res[0]['status'] == "Applied") {echo "selected";} ?>>Applied</option>
                                <option value="1" <?php if ($res[0]['status'] == "Claimed") {echo "selected";} ?>>Claimed</option>         
                                <option value="2" <?php if ($res[0]['status'] == "Rejected") {echo "selected";} ?>>Rejected</option>                                                                            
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
        </div>
</section>
<div class="separator"> </div>

<script>
    if ($("#success").text() == "Updated Successfully")
    {
        setTimeout(showpanel, 1000);
        
    }
    function showpanel() {     
        window.location.replace("warranties.php");
 }
</script>

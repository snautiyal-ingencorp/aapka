<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;

?>
<?php
if (isset($_POST['btnAdd'])) {


        $coupon_title = $db->escapeString(($_POST['coupon_title']));
        $coupon_description = $db->escapeString(($_POST['coupon_description']));
        $coupon_code = $db->escapeString(($_POST['coupon_code']));
        $amount = $db->escapeString(($_POST['amount']));
        $min_amount=$db->escapeString($_POST['min_amount']);
        $type = $db->escapeString(($_POST['type']));
        $expiry_date = $db->escapeString(($_POST['expiry_date']));
    
        
        if ($coupon_title=='') {
            $error['coupon_title'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($coupon_description=='') {
            $error['coupon_description'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($coupon_code=='') {
            $error['coupon_code'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($amount=='') {
            $error['amount'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($min_amount=='') {
            $error['min_amount'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($type=='') {
            $error['type'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($expiry_date=='') {
            $error['expiry_date'] = " <span class='label label-danger'>Required!</span>";
        }
     
       

      

        if ($coupon_title!='' && $coupon_description!='' && $coupon_code!=''&&$amount!=''&&$type!=''&&$expiry_date!=''&&$min_amount!='') {

            $sql_query = "INSERT INTO coupons (coupon_title,coupon_description, coupon_code,amount,type,expiry_date,min_amount)VALUES('$coupon_title','$coupon_description','$coupon_code','$amount','$type','$expiry_date','$min_amount')";
            $db->sql($sql_query);
            $result = $db->getResult();
            if (!empty($result)) {
                $result = 0;
            } else {
                $result = 1;
            }

            if ($result == 1) {
                $error['add_coupon'] = " <section class='content-header'><span class='label label-success'>Coupon Added Successfully</span></section>";
            } else {
                $error['add_coupon'] = " <span class='label label-danger'>Failed add coupon</span>";
            }
            }
        }
?>
<section class="content-header">
    <h1>Add Coupon<small><a href='coupons.php'> <i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Coupons</a></small></h1>

    <?php echo isset($error['add_coupon']) ? $error['add_coupon'] : ''; ?>
    <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
    </ol>
    <hr />
</section>
<section class="content">
    <div class="row">
        <div class="col-md-6">
           
            <!-- general form elements -->
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Add Coupon</h3>

                </div><!-- /.box-header -->
                <!-- form start -->
                <form name="add_slide" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                         <div class="form-group">
                            <label for="exampleInputEmail1"> Coupon Title</label><i class="text-danger asterik">*</i><?php echo isset($error['coupon_title']) ? $error['coupon_title'] : ''; ?>
                            <input type="text" class="form-control" name="coupon_title" required>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1"> Coupon Description</label><i class="text-danger asterik">*</i><?php echo isset($error['coupon_description']) ? $error['coupon_description'] : ''; ?>
                            <input type="text" class="form-control" name="coupon_description" required>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1"> Coupon Code</label><i class="text-danger asterik">*</i><?php echo isset($error['coupon_code']) ? $error['coupon_code'] : ''; ?>
                            <input type="text" class="form-control" name="coupon_code" required>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1"> Amount</label><i class="text-danger asterik">*</i><?php echo isset($error['amount']) ? $error['amount'] : ''; ?>
                            <input type="text" class="form-control" name="amount" required>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1"> Min Amount</label><i class="text-danger asterik">*</i><?php echo isset($error['min_amount']) ? $error['min_amount'] : ''; ?>
                            <input type="text" class="form-control" name="min_amount" required>
                        </div>
                        <div class="form-group">
                            <label class="control-label">Type</label><i class="text-danger asterik">*</i><?php echo isset($error['type']) ? $error['type'] : ''; ?>
                            <div id="type" class="btn-group">
                                <label class="btn btn-default" data-toggle-class="btn-default" data-toggle-passive-class="btn-default">
                                    <input type="radio" name="type" value="ORDERS" checked> Orders
                                </label>
                                <label class="btn btn-default" data-toggle-class="btn-default" data-toggle-passive-class="btn-default">
                                    <input type="radio" name="type" value="HEALTH-CARD" > Health Card
                                </label>
                                <label class="btn btn-default" data-toggle-class="btn-default" data-toggle-passive-class="btn-default">
                                    <input type="radio" name="type" value="APPOINTMENT" > Appointment
                                </label>
                                <label class="btn btn-default" data-toggle-class="btn-default" data-toggle-passive-class="btn-default">
                                    <input type="radio" name="type" value="LAB-TEST" > Lab Test
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1"> Expiry Date</label><i class="text-danger asterik">*</i><?php echo isset($error['expiry_date']) ? $error['expiry_date'] : ''; ?>
                            <input type="date" class="form-control" name="expiry_date" required>
                        </div>
                    </div>
                  
                    <!-- /.box-body -->

                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary" name="btnAdd">Add</button>
                    </div>

                </form>

            </div><!-- /.box -->
        </div>
    </div>
</section>

<div class="separator"> </div>


<!--code for page clear-->
<?php $db->disconnect(); ?>
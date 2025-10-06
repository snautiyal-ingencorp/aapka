<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;
?>
<?php

if (isset($_GET['id'])) {
    $ID = $db->escapeString($_GET['id']);
} else {
    // $ID = "";
    return false;
    exit(0);
}
if (isset($_POST['btnEdit'])) {

		$coupon_title = $db->escapeString(($_POST['coupon_title']));
		$coupon_description = $db->escapeString(($_POST['coupon_description']));
		$coupon_code = $db->escapeString(($_POST['coupon_code']));
		$amount = $db->escapeString(($_POST['amount']));
		$type = $db->escapeString(($_POST['type']));
		$expiry_date = $db->escapeString(($_POST['expiry_date']));
		$min_amount = $db->escapeString(($_POST['min_amount']));

		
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
		if ($type=='') {
			$error['type'] = " <span class='label label-danger'>Required!</span>";
		}
		if ($expiry_date=='') {
			$error['expiry_date'] = " <span class='label label-danger'>Required!</span>";
		}
		if ($min_amount=='') {
			$error['min_amount'] = " <span class='label label-danger'>Required!</span>";
		}
 

		

		if ($coupon_title!='' && $coupon_description!='' && $coupon_code!=''&&$amount!=''&&$type!=''&&$expiry_date!=''&&$min_amount!='') {

             $sql_query = "UPDATE coupons SET coupon_title='$coupon_title',coupon_description='$coupon_description',coupon_code='$coupon_code',amount='$amount',type='$type',expiry_date='$expiry_date',min_amount='$min_amount' WHERE id =  $ID";
			 $db->sql($sql_query);
             $update_result = $db->getResult();
			if (!empty($update_result)) {
				$update_result = 0;
			} else {
				$update_result = 1;
			}

			// check update result
			if ($update_result == 1) {
				$error['update_coupon'] = " <section class='content-header'><span class='label label-success'>Coupon updated Successfully</span></section>";
			} else {
				$error['update_coupon'] = " <span class='label label-danger'>Failed update coupon</span>";
			}
		}
	} 


// create array variable to store previous data
$data = array();

$sql_query = "SELECT * FROM coupons WHERE id =" . $ID;
$db->sql($sql_query);
$res = $db->getResult();

if (isset($_POST['btnCancel'])) { ?>
	<script>
		window.location.href = "coupons.php";
	</script>
<?php } ?>
<section class="content-header">
	<h1>
		Edit Coupon<small><a href='coupons.php'><i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Coupons</a></small></h1>
	<small><?php echo isset($error['update_coupon']) ? $error['update_coupon'] : ''; ?></small>
	<ol class="breadcrumb">
		<li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
	</ol>
</section>
<section class="content">
	<!-- Main row -->

	<div class="row">
		<div class="col-md-6">
		
			<!-- general form elements -->
			<div class="box box-primary">
				<div class="box-header with-border">
					
				</div><!-- /.box-header -->
				<!-- form start -->
				<form id="edit_category_form" method="post" enctype="multipart/form-data">
				<div class="box-body">
				        <div class="form-group">
                            <label for="exampleInputEmail1"> Coupon Title</label><i class="text-danger asterik">*</i><?php echo isset($error['coupon_title']) ? $error['coupon_title'] : ''; ?>
                            <input type="text" class="form-control" name="coupon_title" value="<?php echo $res[0]['coupon_title']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1"> Coupon Description</label><i class="text-danger asterik">*</i><?php echo isset($error['coupon_description']) ? $error['coupon_description'] : ''; ?>
                            <input type="text" class="form-control" name="coupon_description" value="<?php echo $res[0]['coupon_description']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1"> Coupon Code</label><i class="text-danger asterik">*</i><?php echo isset($error['coupon_code']) ? $error['coupon_code'] : ''; ?>
                            <input type="text" class="form-control" name="coupon_code" value="<?php echo $res[0]['coupon_code']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1"> Amount</label><i class="text-danger asterik">*</i><?php echo isset($error['amount']) ? $error['amount'] : ''; ?>
                            <input type="text" class="form-control" name="amount" value="<?php echo $res[0]['amount']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1"> Min Amount</label><i class="text-danger asterik">*</i><?php echo isset($error['min_amount']) ? $error['min_amount'] : ''; ?>
                            <input type="text" class="form-control" name="min_amount" value="<?php echo $res[0]['min_amount']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="control-label">Type</label><i class="text-danger asterik">*</i><?php echo isset($error['type']) ? $error['type'] : ''; ?>
                            <div id="type" class="btn-group">
                                <label class="btn btn-default" data-toggle-class="btn-default" data-toggle-passive-class="btn-default">
                                    <input type="radio" name="type" value="ORDERS" <?php if($res[0]['type']=='ORDERS'){echo 'checked';}; ?>> Orders
                                </label>
                                <label class="btn btn-default" data-toggle-class="btn-default" data-toggle-passive-class="btn-default">
                                    <input type="radio" name="type" value="HEALTH-CARD" <?php if($res[0]['type']=='HEALTH-CARD'){echo 'checked';}; ?>> Health Card
                                </label>
                                <label class="btn btn-default" data-toggle-class="btn-default" data-toggle-passive-class="btn-default">
                                    <input type="radio" name="type" value="APPOINTMENT" <?php if($res[0]['type']=='APPOINTMENT'){echo 'checked';}; ?>> Appointment
                                </label>
                                <label class="btn btn-default" data-toggle-class="btn-default" data-toggle-passive-class="btn-default">
                                    <input type="radio" name="type" value="LAB-TEST" <?php if($res[0]['type']=='LAB-TEST'){echo 'checked';}; ?>> Lab Test
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1"> Expiry Date</label><i class="text-danger asterik">*</i><?php echo isset($error['expiry_date']) ? $error['expiry_date'] : ''; ?>
                            <input type="date" class="form-control" name="expiry_date" value="<?php echo $res[0]['expiry_date']; ?>" required>
                        </div>
                    </div>
					<!-- /.box-body -->

					<div class="box-footer">
						<button type="submit" class="btn btn-primary" name="btnEdit">Update</button>
					
					</div>
				</form>
			</div><!-- /.box -->
		</div>
	</div>
</section>

<div class="separator"> </div>

<?php $db->disconnect(); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.min.js"></script>

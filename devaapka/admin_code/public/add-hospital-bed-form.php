<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;
?>
<?php

if (isset($_GET['hid'])) {
    $hid = $db->escapeString($_GET['hid']);
    
    $sql_query = "SELECT * FROM hospitals WHERE id =" . $hid;
    $db->sql($sql_query);
    $res = $db->getResult();
    $num = $db->numRows($res);
    if($num==0){
        return false;
        exit(0);
    }
} else {
    return false;
    exit(0);
}

if (isset($_POST['btnAdd'])) {

	    $bedName = $db->escapeString(($_POST['bed_name']));
		$totalRoom = $db->escapeString(($_POST['total_room']));
	    $availableRoom = $db->escapeString(($_POST['available_room']));
	    $chargePerDay = $db->escapeString($_POST['charge_per_day']);
		$error = array();
		
		if ($bedName=='') {
            $error['bed_name'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($totalRoom=='') {
            $error['total_room'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($availableRoom=='') {
            $error['available_room'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($chargePerDay=='') {
            $error['charge_per_day'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($availableRoom>$totalRoom) {
            $error['bed_name'] = " <span class='label label-danger'>Available room can't be greater than total room</span>";
        }


		if ($bedName !='' && $totalRoom !='' && $availableRoom !='' && $chargePerDay !='' && $availableRoom<=$totalRoom) 
		{

             $sql="INSERT INTO hospital_beds(hospital_id,bed_name,total_room,available_room,charge_per_day)VALUES('$hid','$bedName','$totalRoom','$availableRoom','$chargePerDay')";
             $db->sql($sql);
             $res=$db->getResult();

             
			if (!empty($res)) {
				$update_result = 0;
			} else {
				$update_result = 1;
			}

			// check update result
			if ($update_result == 1) {
			    $error['add_bed'] = " <section class='content-header'><span class='label label-success'>Bed added successfully</span></section>";
			} else {
				$error['add_bed'] = " <span class='label label-danger'>Failed to add bed</span>";
			}
		}
	} 

if (isset($_POST['btnCancel'])) { ?>
	<script>
		window.location.href = "view-hospital-detail.php?id=<?php echo $hid;?>";
	</script>
<?php } ?>
<section class="content-header">
	<h1>Add Hospital Bed<small><a href='view-hospital-detail.php?id=<?php echo $hid;?>'><i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Hospital Detail</a></small></h1>
	<small><?php echo isset($error['add_bed']) ? $error['add_bed'] : ''; ?></small>
	<ol class="breadcrumb">
		<li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
	</ol>
</section>
<section class="content">
	<!-- Main row -->

	<div class="row">
		<div class="col-md-10">
		
			<!-- general form elements -->
			<div class="box box-primary">
				<div class="box-header with-border">
					
				</div><!-- /.box-header -->
				<!-- form start -->
				<form id="add_product_form" method="post" enctype="multipart/form-data">
					<div class="box-body">
						   <div class="row">
							    <div class="form-group">
									<div class='col-md-6'>
									          <label for="exampleInputEmail1">Bed Name</label> <i class="text-danger asterik">*</i><?php echo isset($error['bed_name']) ? $error['bed_name'] : ''; ?>
											  <input type="text" class="form-control" name="bed_name" value="">
									</div>
									 <div class="col-md-6">
										<label for="exampleInputEmail1">Total Room</label><i class="text-danger asterik">*</i>
										<?php echo isset($error['total_room']) ? $error['total_room'] : ''; ?>
										<input type="number" class="form-control" name="total_room" value="">
									 </div>
								</div>
						   </div>
						   <br>
						   <div class="row">
								<div class="form-group">
								    <div class='col-md-6'>
									          <label for="exampleInputEmail1">Available Room</label> <i class="text-danger asterik">*</i>
									          <?php echo isset($error['available_room']) ? $error['available_room'] : ''; ?>
											  <input type="number" class="form-control" name="available_room" value="">
									</div>
									 <div class="col-md-6">
										<label for="exampleInputEmail1">Charge Per Day</label><i class="text-danger asterik">*</i>
										<?php echo isset($error['charge_per_day']) ? $error['charge_per_day'] : ''; ?>
										<input type="number" class="form-control" name="charge_per_day" value="">
									 </div>
									
								</div>
						   </div>
						   <br>
						</div><!-- /.box-body -->
                       
					<div class="box-footer">
						<button type="submit" class="btn btn-primary" name="btnAdd">Add</button>
					
					</div>
				</form>
			</div><!-- /.box -->
		</div>
	</div>
</section>

<div class="separator"> </div>
<?php $db->disconnect(); ?>



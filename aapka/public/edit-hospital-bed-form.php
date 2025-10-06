<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;
?>
<?php


if (isset($_GET['id'])) {
    $id = $db->escapeString($_GET['id']);
    
    $sql_query = "SELECT * FROM hospital_beds WHERE id =" . $id;
    $db->sql($sql_query);
    $bed = $db->getResult();
    $num = $db->numRows($bed);
    if($num==0){
        return false;
        exit(0);
    }
    $hid=$bed[0]['hospital_id'];
} else {
    return false;
    exit(0);
}

if (isset($_POST['btnEdit'])) {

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

             $sql="UPDATE hospital_beds SET bed_name='$bedName',total_room='$totalRoom',available_room='$availableRoom',charge_per_day='$chargePerDay' WHERE id=$id";
             $db->sql($sql);
             $res=$db->getResult();

             
			if (!empty($res)) {
				$update_result = 0;
			} else {
				$update_result = 1;
			}

			// check update result
			if ($update_result == 1) {
			    $error['update_bed'] = " <section class='content-header'><span class='label label-success'>Bed updated successfully</span></section>";
			} else {
				$error['update_bed'] = " <span class='label label-danger'>Failed to update bed</span>";
			}
		}
	} 

if (isset($_POST['btnCancel'])) { ?>
	<script>
		window.location.href = "view-hospital-detail.php?id=<?php echo $hid;?>";
	</script>
<?php } ?>
<section class="content-header">
	<h1>Update Hospital Bed<small><a href='view-hospital-detail.php?id=<?php echo $hid;?>'><i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Hospital Detail</a></small></h1>
	<small><?php echo isset($error['update_bed']) ? $error['update_bed'] : ''; ?></small>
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
											  <input type="text" class="form-control" name="bed_name" value="<?php echo $bed[0]['bed_name']; ?>">
									</div>
									 <div class="col-md-6">
										<label for="exampleInputEmail1">Total Room</label><i class="text-danger asterik">*</i>
										<?php echo isset($error['total_room']) ? $error['total_room'] : ''; ?>
										<input type="number" class="form-control" name="total_room" value="<?php echo $bed[0]['total_room']; ?>">
									 </div>
								</div>
						   </div>
						   <br>
						   <div class="row">
								<div class="form-group">
								    <div class='col-md-6'>
									          <label for="exampleInputEmail1">Available Room</label> <i class="text-danger asterik">*</i>
									          <?php echo isset($error['available_room']) ? $error['available_room'] : ''; ?>
											  <input type="number" class="form-control" name="available_room" value="<?php echo $bed[0]['available_room']; ?>">
									</div>
									 <div class="col-md-6">
										<label for="exampleInputEmail1">Charge Per Day</label><i class="text-danger asterik">*</i>
										<?php echo isset($error['charge_per_day']) ? $error['charge_per_day'] : ''; ?>
										<input type="number" class="form-control" name="charge_per_day" value="<?php echo $bed[0]['charge_per_day']; ?>">
									 </div>
									
								</div>
						   </div>
						   <br>
						</div><!-- /.box-body -->
                       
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



<?php
include_once('../includes/functions.php');
$function = new functions;
include_once('../includes/custom-functions.php');
$fn = new custom_functions;
?>
<?php

if (isset($_SESSION['hospital_id'])) {
    $hid = $db->escapeString($_SESSION['hospital_id']);
    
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

	    $oldPassword = $db->escapeString(($_POST['old_password']));
		$newPassword = $db->escapeString(($_POST['new_password']));
	    $confirmPassword = $db->escapeString(($_POST['confirm_password']));
		$error = array();
		
		if ($oldPassword=='') {
            $error['old_password'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($newPassword=='') {
            $error['new_password'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($confirmPassword=='') {
            $error['confirm_password'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($newPassword!=$confirmPassword) {
            $error['change_password'] = " <span class='label label-danger'>New password doesn't match!</span>";
        }
        


		if ($oldPassword !='' && $newPassword !='' && $confirmPassword !='') 
		{
		    
		    $sql="SELECT * FROM hospitals WHERE id=$hid AND password=".$oldPassword;
		    $db->sql($sql);
		    $res=$db->getResult();
		    
		    if($db->numRows($res)==0){
		        $error['change_password'] = " <span class='label label-danger'>Incorrect old password!</span>";
		    }else{
		         $sql="UPDATE hospitals SET password='$newPassword' WHERE id=$hid";
                 $db->sql($sql);
                 $res=$db->getResult();
    
                 
    			if (!empty($res)) {
    				$update_result = 0;
    			} else {
    				$update_result = 1;
    			}
    
    			// check update result
    			if ($update_result == 1) {
    			    $error['change_password'] = " <section class='content-header'><span class='label label-success'>Password updated successfully</span></section>";
    			    
    			} else {
    				$error['change_password'] = " <span class='label label-danger'>Failed to update password</span>";
    			}
		    }
		}
	} 

if (isset($_POST['btnCancel'])) { ?>
	<script>
		window.location.href = "change-password.php";
	</script>
<?php } ?>
<section class="content-header">
	<h1>Change Password</h1>
		<small><?php echo isset($error['change_password']) ? $error['change_password'] : ''; ?></small>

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
									          <label for="exampleInputEmail1">Old Password</label> <i class="text-danger asterik">*</i><?php echo isset($error['old_password']) ? $error['old_password'] : ''; ?>
											  <input type="password" class="form-control" name="old_password" value="">
									</div>
									 <div class="col-md-6">
										<label for="exampleInputEmail1">New Password</label><i class="text-danger asterik">*</i>
										<?php echo isset($error['new_password']) ? $error['new_password'] : ''; ?>
										<input type="password" class="form-control" name="new_password" value="">
									 </div>
								</div>
						   </div>
						   <br>
						   <div class="row">
								<div class="form-group">
								    <div class='col-md-6'>
									          <label for="exampleInputEmail1">Confirm Password</label> <i class="text-danger asterik">*</i>
									          <?php echo isset($error['confirm_password']) ? $error['confirm_password'] : ''; ?>
											  <input type="password" class="form-control" name="confirm_password" value="">
									</div>
									
								</div>
						   </div>
						   <br>
						</div><!-- /.box-body -->
                       
					<div class="box-footer">
						<button type="submit" class="btn btn-primary" name="btnAdd">Save</button>
					
					</div>
				</form>
			</div><!-- /.box -->
		</div>
	</div>
</section>

<div class="separator"> </div>
<?php $db->disconnect(); ?>



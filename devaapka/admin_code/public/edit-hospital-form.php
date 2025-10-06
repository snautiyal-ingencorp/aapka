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
    

        $password = $db->escapeString($_POST['password']);
        $hospital_name = $db->escapeString($_POST['hospital_name']);
        $hospital_address = $db->escapeString($_POST['hospital_address']);
        $lat = $db->escapeString($_POST['lat']);
        $lng = $db->escapeString($_POST['lng']);
        $about_hospital = $db->escapeString($_POST['about_hospital']);
        $is_active = $db->escapeString($_POST['is_active']);

        $menu_image = $db->escapeString($_FILES['hospital_image']['name']);
        $image_error = $db->escapeString($_FILES['hospital_image']['error']);
        $image_type = $db->escapeString($_FILES['hospital_image']['type']);

      
        $error = array();
            // common image file extensions
        $allowedExts = array("gif", "jpeg", "jpg", "png");

        // get image file extension
        error_reporting(E_ERROR | E_PARSE);
        $extension = end(explode(".", $_FILES["hospital_image"]["name"]));



        if ($password=='') {
            $error['password'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($hospital_name == '') {
            $error['hospital_name'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($hospital_address=='') {
            $error['hospital_address'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($lat=='') {
            $error['hospital_address'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($lng=='') {
            $error['hospital_address'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($about_hospital=='') {
            $error['about_hospital'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($is_active=='') {
            $error['is_active'] = " <span class='label label-danger'>Required!</span>";
        }
        

		 if ($password!='' && $hospital_name!='' && $hospital_address!='' && $lat!='' && $lng!='' && $about_hospital!='' && $is_active!='') {
		     

			if ($_FILES['hospital_image']['size'] != 0 && $_FILES['hospital_image']['error'] == 0 && !empty($_FILES['hospital_image'])) {
			    
			    
				//image isn't empty and update the image
				$old_image = $db->escapeString($_POST['old_image']);
				$extension = pathinfo($_FILES["hospital_image"]["name"])['extension'];
		
				$result = $fn->validate_image($_FILES["hospital_image"]);
				$target_path = 'upload/mainhospitals/';
				
				$filename = microtime(true) . '.' . strtolower($extension);
				$full_path = $target_path . "" . $filename;
				if (!move_uploaded_file($_FILES["hospital_image"]["tmp_name"], $full_path)) {
					echo '<p class="alert alert-danger">Can not upload image.</p>';
					return false;
					exit();
				}
				if (!empty($old_image)) {
				// 	unlink($old_image);
				}
				$upload_image = 'upload/mainhospitals/' . $filename;
				$sql = "UPDATE hospitals SET `image`='" . $upload_image . "' WHERE `id`=" . $ID;
				$db->sql($sql);
			}
			
             $sql_query = "UPDATE hospitals SET password='$password',hospital_name='$hospital_name',hospital_address='$hospital_address',lat='$lat',lng='$lng',about_hospital='$about_hospital',is_active='$is_active' WHERE id =  $ID";
			 $db->sql($sql_query);
             $update_result = $db->getResult();
			if (!empty($update_result)) {
				$update_result = 0;
			} else {
				$update_result = 1;
			}

			// check update result
			if ($update_result == 1) {
				$error['update_hospital'] = " <section class='content-header'><span class='label label-success'>Hospital updated Successfully</span></section>";
			} else {
				$error['update_hospital'] = " <span class='label label-danger'>Failed update hospital</span>";
			}
		}
	} 


// create array variable to store previous data
$data = array();

$sql_query = "SELECT * FROM hospitals WHERE id =" . $ID;
$db->sql($sql_query);
$res = $db->getResult();

if (isset($_POST['btnCancel'])) { ?>
	<script>
		window.location.href = "hospitals.php";
	</script>
<?php } ?>
<section class="content-header">
	<h1>
		Edit Hospital<small><a href='hospitals.php'><i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Hospitals</a></small></h1>
	<small><?php echo isset($error['update_hospital']) ? $error['update_hospital'] : ''; ?></small>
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
				<form id="edit_hospital_form" method="post" enctype="multipart/form-data">
					<div class="box-body">
					<input type="hidden" id="old_image" name="old_image"  value="<?= $res[0]['image']; ?>">
					
						<div class="form-group">
							<label for="exampleInputEmail1">Username</label>
							<input type="text" class="form-control" name="username" value="<?php echo $res[0]['username']; ?>" disabled>
						</div>
						
						
						<div class="form-group">
							<label for="exampleInputEmail1">Password</label><?php echo isset($error['password']) ? $error['password'] : ''; ?><i class="text-danger asterik">*</i>
							<input type="text" class="form-control" name="password" value="<?php echo $res[0]['password']; ?>">
						</div>
						
						<div class="form-group">
							<label for="exampleInputEmail1">Hospital Name</label><?php echo isset($error['hospital_name']) ? $error['hospital_name'] : ''; ?><i class="text-danger asterik">*</i>
							<input type="text" class="form-control" name="hospital_name" value="<?php echo $res[0]['hospital_name']; ?>">
						</div>
						
						<div class="form-group">
                            <label for="hospital_address">Hospital Address</label><i class="text-danger asterik">*</i>
                            <?php echo isset($error['hospital_address']) ? $error['hospital_address'] : ''; ?>
                            
                            <!-- Address Autocomplete Input -->
                            <input type="text" id="hospital_address" class="form-control" name="hospital_address" value="<?php echo $res[0]['hospital_address']; ?>" required placeholder="Enter hospital address">
                            
                            <!-- Hidden Fields to Store Latitude & Longitude -->
                            <input placeholder="Lat" id="lat" value="<?php echo $res[0]['lat']; ?>" name="lat">
                            <input placeholder="Lng" id="lng" value="<?php echo $res[0]['lng']; ?>" name="lng">
                        </div>
                        
                        
                        <div class="form-group">
                            <label for="exampleInputEmail1">Hospital Description</label> <i class="text-danger asterik">*</i><?php echo isset($error['about_hospital']) ? $error['about_hospital'] : ''; ?>
                            <textarea type="text" class="form-control" rows="5" name="about_hospital" required> <?php echo $res[0]['about_hospital']; ?> </textarea>
                    </div>

                    <div class="form-group">
                        <label for="exampleInputFile">Main Image</label><i class="text-danger asterik">*</i>
                        
                        <input type="file" accept="image/png,  image/jpeg" onchange="readURL(this);"  name="hospital_image" id="hospital_image">
                        <p class="help-block"><img id="blah" src="<?php echo $res[0]['image']; ?>" style="max-width:100%" /></p>
                    </div>
                    

					<div class="form-group">
                                    <label for="is_active">Active</label><i class="text-danger asterik">*</i>
                        <select name="is_active" id="is_active" class="form-control" required>
                            <option value="">Select Option</option>
                            <option value="1" <?php if($res[0]['is_active']=='1'){ echo 'selected';} ?> >Yes</option>
                            <option value="0" <?php if($res[0]['is_active']=='0'){ echo 'selected';} ?>>No</option>
                        </select>
                    </div>
					        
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

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDkTDMXqZFjCYkpa1QPWCsZocpTlPcXvBk&libraries=places"></script>

<script>
    function initAutocomplete() {
        var input = document.getElementById("hospital_address");
        var autocomplete = new google.maps.places.Autocomplete(input, { types: ['geocode','establishment'] });

        autocomplete.addListener("place_changed", function () {
            var place = autocomplete.getPlace();
            
            if (!place.geometry) {
                console.log("No location available for this place.");
                return;
            }

            // Extract latitude and longitude
            document.getElementById("lat").value = place.geometry.location.lat();
            document.getElementById("lng").value = place.geometry.location.lng();
        });
    }

    // Initialize Autocomplete when the page loads
    google.maps.event.addDomListener(window, "load", initAutocomplete);
   
    
</script>

<script>
    function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    $('#blah')
                        .attr('src', e.target.result)
                        .width(150)
                        .height(200);
                };

                reader.readAsDataURL(input.files[0]);
            }
        }
</script>
<?php $db->disconnect(); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.min.js"></script>

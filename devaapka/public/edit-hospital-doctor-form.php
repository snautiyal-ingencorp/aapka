<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;

?>
<?php

if (isset($_GET['id'])) {
    $id = $db->escapeString($_GET['id']);
    
    $sql_query = "SELECT * FROM hospital_doctors WHERE id =" . $id;
    $db->sql($sql_query);
    $doctor = $db->getResult();
    $num = $db->numRows($doctor);
    if($num==0){
        return false;
        exit(0);
    }
    $hid=$doctor[0]['hospital_id'];
} else {
    return false;
    exit(0);
}

if (isset($_POST['btnEdit'])) {

        $name = $db->escapeString(($_POST['name']));
        $degree = $db->escapeString(($_POST['degree']));
        $experience = $db->escapeString(($_POST['experience']));
        $specialization = $db->escapeString($_POST['specialization']);
        $mrp = $db->escapeString($_POST['mrp']);
        $fees = $db->escapeString($_POST['fees']);
        
        // get image info
        $menu_image = $db->escapeString($_FILES['doctor_image']['name']);
        $image_error = $db->escapeString($_FILES['doctor_image']['error']);
        $image_type = $db->escapeString($_FILES['doctor_image']['type']);

        // create array variable to handle error
        $error = array();
            // common image file extensions
        $allowedExts = array("gif", "jpeg", "jpg", "png");

        // get image file extension
        error_reporting(E_ERROR | E_PARSE);
        $extension = end(explode(".", $_FILES["doctor_image"]["name"]));
        
        if ($name=='') {
            $error['name'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($degree=='') {
            $error['degree'] = " <span class='label label-danger'>Required!</span>";
        }
         if ($experience=='') {
            $error['experience'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($specialization=='') {
            $error['specialization'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($mrp=='') {
            $error['mrp'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($fees=='') {
            $error['fees'] = " <span class='label label-danger'>Required!</span>";
        }
       
       
       if ($name!='' && $degree!='' && $experience!='' && $specialization!='' && $mrp!='' && $fees!='') {
           
           if ($_FILES['doctor_image']['size'] != 0 && $_FILES['doctor_image']['error'] == 0 && !empty($_FILES['doctor_image'])) {
				//image isn't empty and update the image
				$old_image = $db->escapeString($_POST['old_image']);
				$extension = pathinfo($_FILES["doctor_image"]["name"])['extension'];
		
				$result = $fn->validate_image($_FILES["doctor_image"]);
				$target_path = 'upload/hospitaldoctors/';
				
				$filename = microtime(true) . '.' . strtolower($extension);
				$full_path = $target_path . "" . $filename;
				if (!move_uploaded_file($_FILES["doctor_image"]["tmp_name"], $full_path)) {
					echo '<p class="alert alert-danger">Can not upload image.</p>';
					return false;
					exit();
				}
				if (!empty($old_image)) {
					unlink($old_image);
				}
				$upload_image = 'upload/hospitaldoctors/' . $filename;
				$sql = "UPDATE hospital_doctors SET `doctor_image`='" . $upload_image . "' WHERE `id`=" . $id;
				$db->sql($sql);
			}

            
           
            $sql_query = "UPDATE hospital_doctors SET doctor_name='$name',doctor_degree='$degree',doctor_experience='$experience',doctor_specialization='$specialization',doctor_mrp='$mrp',doctor_fee='$fees' WHERE id=$id";
            $db->sql($sql_query);
            $result = $db->getResult();
            if (!empty($result)) {
                $result = 0;
            } else {
                $result = 1;
            }

            if ($result == 1) {
                
                $error['edit_doctor'] = "<section class='content-header'>
                                                <span class='label label-success'>Doctor Updated Successfully</span> </section>";
            } else {
                $error['edit_doctor'] = " <span class='label label-danger'>Failed</span>";
            }
        }
    }
?>
<section class="content-header">
    <h1>Edit Hospital Doctor <small><a href='hospital-doctors.php?hid=<?php echo $hid; ?>'> <i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Hospital Doctors</a></small></h1>

    <?php echo isset($error['edit_doctor']) ? $error['edit_doctor'] : ''; ?>
    <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
    </ol>
    <hr />
</section>
<section class="content">
    <div class="row">
        <div class="col-md-10">
           
            <!-- general form elements -->
            <div class="box box-primary">
                <div class="box-header with-border">

                </div>
                <!-- /.box-header -->
                <!-- form start -->
                <form name="edit_doctor_form" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                        <input type="hidden" id="old_image" name="old_image"  value="<?= $doctor[0]['doctor_image']; ?>">
                           <div class="row">
                                <div class="form-group">
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">Name</label> <i class="text-danger asterik">*</i><?php echo isset($error['name']) ? $error['name'] : ''; ?>
                                            <input type="text" class="form-control" name="name" value="<?php echo $doctor[0]['doctor_name']; ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">Doctor Degree</label> <i class="text-danger asterik">*</i><?php echo isset($error['degree']) ? $error['degree'] : ''; ?>
                                            <input type="text" class="form-control" name="degree" value="<?php echo $doctor[0]['doctor_degree']; ?>" required>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="form-group">
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">Doctor Experience (in Years)</label> <i class="text-danger asterik">*</i><?php echo isset($error['experience']) ? $error['experience'] : ''; ?>
                                            <input type="number" class="form-control" name="experience" value="<?php echo $doctor[0]['doctor_experience']; ?>" required>
                                    </div>
                                    
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">Doctor Specialization</label> <i class="text-danger asterik">*</i><?php echo isset($error['specialization']) ? $error['specialization'] : ''; ?>
                                            <input type="text" class="form-control" name="specialization" value="<?php echo $doctor[0]['doctor_specialization']; ?>" required>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="form-group">
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">Appointment Fee</label> <i class="text-danger asterik">*</i><?php echo isset($error['mrp']) ? $error['mrp'] : ''; ?>
                                            <input type="number" class="form-control"  name="mrp" value="<?php echo $doctor[0]['doctor_mrp']; ?>" required/>
                                    </div>
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">Fees</label> <i class="text-danger asterik">*</i><?php echo isset($error['fees']) ? $error['fees'] : ''; ?>
                                            <input type="number" class="form-control"  name="fees" value="<?php echo $doctor[0]['doctor_fee']; ?>" required/>
                                    </div>

                                 </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="form-group">
                                    <div class="col-md-6">
                                         <label for="exampleInputFile">Profile Image</label><?php echo isset($error['doctor_image']) ? $error['doctor_image'] : ''; ?>
                                         
                                        <input type="file" name="doctor_image" onchange="readURL(this);" accept="image/png,  image/jpeg" id="doctor_image" />
                                        
                                        <img id="blah" src="<?php echo $doctor[0]['doctor_image']; ?>" style="height:100px;max-width:100%" alt="" />
                                    </div>
                                </div>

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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.min.js"></script>
<script>
    $('#edit_doctor_form').validate({

        ignore: [],
        debug: false,
        rules: {
            name: "required",
            degree: "required",
            specialization: "required",
            experience:"required",
            mrp:"required",
            fees:"required",
        }
    });
    $('#btnClear').on('click', function() {
        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].setData('');
        }
    });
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

<!--code for page clear-->
<script>
    function refreshPage(){
    window.location.reload();
} 
</script>

<?php $db->disconnect(); ?>
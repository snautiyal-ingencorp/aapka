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

		$name = $db->escapeString(($_POST['name']));
		$type = $db->escapeString(($_POST['type']));
        $status = $db->escapeString(($_POST['status']));
        $link_type=$db->escapeString($_POST['link_type']);
        $link_id=$db->escapeString($_POST['link_id']);
        $link_url=$db->escapeString($_POST['link_url']);
        
		$error = array();

		if ($name=='') {
			$error['name'] = " <span class='label label-danger'>Required!</span>";
		}
		if ($status=='') {
			$error['status'] = " <span class='label label-danger'>Required!</span>";
		}
		if ($type=='') {
			$error['type'] = " <span class='label label-danger'>Required!</span>";
		}

        if($link_type==""){
            $error['link_type'] = " <span class='label label-danger'>Required!</span>";
        }
        
        if($link_type=="URL" && $link_url==""){
            $error['link_url'] = " <span class='label label-danger'>Required!</span>";
        }
        
        if($link_type!="IMAGE" && $link_type!="URL" && ($link_id=="" || $link_id=="-1")){
            $error['link_id'] = " <span class='label label-danger'>Required!</span>";
        }
		

		if ($name!=''&&$status!=''&&$type!='') {
			if ($_FILES['image']['size'] != 0 && $_FILES['image']['error'] == 0 && !empty($_FILES['image'])) {
				//image isn't empty and update the image
				$old_image = $db->escapeString($_POST['old_image']);
				$extension = pathinfo($_FILES["image"]["name"])['extension'];
		
				$result = $fn->validate_image($_FILES["image"]);
				$target_path = 'upload/slides/';
				
				$filename = microtime(true) . '.' . strtolower($extension);
				$full_path = $target_path . "" . $filename;
				if (!move_uploaded_file($_FILES["image"]["tmp_name"], $full_path)) {
					echo '<p class="alert alert-danger">Can not upload image.</p>';
					return false;
					exit();
				}
				if (!empty($old_image)) {
					unlink($old_image);
				}
				$upload_image = 'upload/slides/' . $filename;
				$sql = "UPDATE slides SET `image`='" . $upload_image . "' WHERE `id`=" . $ID;
				$db->sql($sql);
			}
			
             $sql_query = "UPDATE slides SET name='$name',status='$status',user_type='$type',type='$link_type',type_id='$link_id',type_data='$link_url' WHERE id =  $ID";
			 $db->sql($sql_query);
             $update_result = $db->getResult();
			if (!empty($update_result)) {
				$update_result = 0;
			} else {
				$update_result = 1;
			}

			// check update result
			if ($update_result == 1) {
				$error['update_slide'] = " <section class='content-header'><span class='label label-success'>Slide updated Successfully</span></section>";
			} else {
				$error['update_slide'] = " <span class='label label-danger'>Failed update slide</span>";
			}
		}
	} 


// create array variable to store previous data
$data = array();

$sql_query = "SELECT * FROM slides WHERE id =" . $ID;
$db->sql($sql_query);
$res = $db->getResult();



if (isset($_POST['btnCancel'])) { ?>
	<script>
		window.location.href = "slides.php";
	</script>
<?php } ?>
<section class="content-header">
	<h1>
		Edit Slide<small><a href='slides.php'><i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Slides</a></small></h1>
	<small><?php echo isset($error['update_slide']) ? $error['update_slide'] : ''; ?></small>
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
					<input type="hidden" id="old_image" name="old_image"  value="<?= $res[0]['image']; ?>">
						<div class="form-group">
							<label for="exampleInputEmail1">Name</label><?php echo isset($error['name']) ? $error['name'] : ''; ?><i class="text-danger asterik">*</i>
							<input type="text" class="form-control" name="name" value="<?php echo $res[0]['name']; ?>">
						</div>
						
						
						<div class="form-group">
                            <label for="link_type">Link Type</label><i class="text-danger asterik">*</i><?php echo isset($error['link_type']) ? $error['link_type'] : ''; ?>
                            <select name="link_type" id="link_type" class="form-control">
                                <option value="" <?php if($res[0]['type']==''){ echo 'selected'; } ?> >Select Link Type</option>
                                <option value="IMAGE" <?php if($res[0]['type']=='IMAGE'){ echo 'selected'; } ?> >Image</option>
                                <option value="URL" <?php if($res[0]['type']=='URL'){ echo 'selected'; } ?> >Url</option>
                                <option value="PRODUCT" <?php if($res[0]['type']=='PRODUCT'){ echo 'selected'; } ?> >Product</option>
                                <option value="CATEGORY" <?php if($res[0]['type']=='CATEGORY'){ echo 'selected'; } ?> >Category</option>
                                <option value="HOSPITAL" <?php if($res[0]['type']=='HOSPITAL'){ echo 'selected'; } ?> >Hospital</option>
                                <option value="TEST" <?php if($res[0]['type']=='TEST'){ echo 'selected'; } ?> >Test</option>
                                <option value="DOCTOR" <?php if($res[0]['type']=='DOCTOR'){ echo 'selected'; } ?> >Doctor</option>
                            </select>
                        </div>
                        
                        <div class="form-group" id="link_id_wrapper" style="display:none;">
                            <label for="link_id">Select Link</label><i class="text-danger asterik">*</i><?php echo isset($error['link_id']) ? $error['link_id'] : ''; ?>
                            <select name="link_id" id="link_id" class="form-control">
                                <option value="">Select</option>
                            </select>
                        </div>

                        
                        <div class="form-group" id="link_url_wrapper" style="display:none;">
                            <label for="link_url">Enter URL</label><i class="text-danger asterik">*</i><?php echo isset($error['link_url']) ? $error['link_url'] : ''; ?>
                            <input type="text" name="link_url" value="<?php echo $res[0]['type_data']; ?>" id="link_url" class="form-control" placeholder="https://example.com">
                        </div>
						
						<div class="form-group">
                            <label class="control-label">Type</label><i class="text-danger asterik">*</i><?php echo isset($error['type']) ? $error['type'] : ''; ?>
                            <div id="type" class="btn-group">
                                <label class="btn btn-default" data-toggle-class="btn-default" data-toggle-passive-class="btn-default">
                                    <input type="radio" name="type" value="ALL" <?php if($res[0]['user_type']=='ALL'){echo 'checked';}; ?>> All
                                </label>
                                <label class="btn btn-default" data-toggle-class="btn-default" data-toggle-passive-class="btn-default">
                                    <input type="radio" name="type" value="RURAL-MITRA" <?php if($res[0]['user_type']=='RURAL-MITRA'){echo 'checked';}; ?>> Rural Mitra
                                </label>
                                <label class="btn btn-default" data-toggle-class="btn-default" data-toggle-passive-class="btn-default">
                                    <input type="radio" name="type" value="RURAL-GRAMIN" <?php if($res[0]['user_type']=='RURAL-GRAMIN'){echo 'checked';}; ?>> Rural Gramin
                                </label>
                                <label class="btn btn-default" data-toggle-class="btn-default" data-toggle-passive-class="btn-default">
                                    <input type="radio" name="type" value="URBAN-MITRA" <?php if($res[0]['user_type']=='URBAN-MITRA'){echo 'checked';}; ?>> Urban Mitra
                                </label>
                            </div>
                        </div>

					<div class="form-group">
						<label class="control-label">Status</label><i class="text-danger asterik">*</i>
						<div id="status" class="btn-group">
							<label class="btn btn-default" data-toggle-class="btn-default" data-toggle-passive-class="btn-default">
								<input type="radio" name="status" value="0" <?= ($res[0]['status'] == 0) ? 'checked' : ''; ?>> Inactive
							</label>
							<label class="btn btn-primary" data-toggle-class="btn-primary" data-toggle-passive-class="btn-default">
								<input type="radio" name="status" value="1" <?= ($res[0]['status'] == 1) ? 'checked' : ''; ?>> Active
							</label>
						</div>
					</div>
					        <div class="row">
                                <div class="form-group col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputFile">Image</label><i class="text-danger asterik">*</i>
                                        
                                        <input type="file" accept="image/png,  image/jpeg" onchange="readURL(this);"  name="image" id="image">
                                        <p class="help-block"><img id="blah" src="<?php echo $res[0]['image']; ?>" style="max-width:100%" /></p>
                                    </div>
                                </div>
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

<?php


if($res[0]['type']=='' || $res[0]['type']=="IMAGE"){
    ?>
    <script>
        $('#link_id_wrapper, #link_url_wrapper').hide();
    </script>
    <?php
}else if($res[0]['type']=='URL'){
    ?>
    <script>
        $('#link_id_wrapper').hide(); 
        $('#link_url_wrapper').show(); 

    </script>
    <?php
}else{
    ?>
    
    <script>
        $('#link_id_wrapper').show(); 
        $('#link_url_wrapper').hide(); 
        $.ajax({
            url: 'api/get_link_data.php',
            method: 'POST',
            dataType: 'html',
            data: { link_type: "<?php echo $res[0]['type']; ?>",selected_id: "<?php echo $res[0]['type_id']; ?>" },
            success: function (data) {
                console.log("Response:", data);
                $('#link_id').html(data); // Populate dropdown
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", error);
            }
        });
    </script>
    
    <?php
}

?>

<div class="separator"> </div>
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
        
        
        $('#link_type').on('change', function () {
            var type = $(this).val();
            $('#link_id_wrapper, #link_url_wrapper').hide(); // Hide all by default
        
            if (type === 'URL') {
                $('#link_url_wrapper').show();
            } else if (type === 'IMAGE') {
                // Do nothing, just hide both input areas and handle -1 in PHP
            } else if (type !== '') {
                $('#link_id_wrapper').show();
                $.ajax({
                    url: 'api/get_link_data.php',
                    method: 'POST',
                    dataType: 'html',
                    data: { link_type: type,selected_id:-1 },
                    success: function (data) {
                        console.log("Response:", data);
                        $('#link_id').html(data); // Populate dropdown
                    },
                    error: function (xhr, status, error) {
                        console.error("AJAX Error:", error);
                    }
                });
            }
        });
</script>
<?php $db->disconnect(); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.min.js"></script>

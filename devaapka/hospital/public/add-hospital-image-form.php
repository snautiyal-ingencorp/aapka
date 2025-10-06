<?php
include_once('../includes/functions.php');
$function = new functions;
include_once('../includes/custom-functions.php');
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

        $location = $db->escapeString(($_POST['location']));
        
        $menu_image = $db->escapeString($_FILES['image']['name']);
        $image_error = $db->escapeString($_FILES['image']['error']);
        $image_type = $db->escapeString($_FILES['image']['type']);
    
        
        if ($location=='') {
            $error['location'] = " <span class='label label-danger'>Required!</span>";
        }
        
        $error = array();
            // common image file extensions
        $allowedExts = array("gif", "jpeg", "jpg", "png");

        // get image file extension
        error_reporting(E_ERROR | E_PARSE);
        $extension = end(explode(".", $_FILES["image"]["name"]));
      

        if ($location!='') {
            
            $result = $fn->validate_image($_FILES["image"]);
            // create random image file name
            $string = '0123456789';
            $file = preg_replace("/\s+/", "_", $_FILES['image']['name']);
            $menu_image = $function->get_random_string($string, 4) . "-" . date("Y-m-d") . "." . $extension;
    
            // upload new image
            $upload = move_uploaded_file($_FILES['image']['tmp_name'], '../upload/hospitalimages/' . $menu_image);
    
            // insert new data to menu table
            $upload_image = 'upload/hospitalimages/' . $menu_image;

            $sql_query = "INSERT INTO hospital_images (hospital_id,image,location) VALUES ('$hid','$upload_image','$location')";
            $db->sql($sql_query);
            $result = $db->getResult();
            if (!empty($result)) {
                $result = 0;
            } else {
                $result = 1;
            }

            if ($result == 1) {
                $error['add_image'] = " <section class='content-header'><span class='label label-success'>Image added successfully</span></section>";
            } else {
                $error['add_image'] = " <span class='label label-danger'>Failed to add image</span>";
            }
            }
        }
?>
<section class="content-header">
    <h1>Add Hospital Image<small><a href='hospital-detail.php?id=<?php echo $hid;?>'> <i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Hospital Detail</a></small></h1>

    <?php echo isset($error['add_image']) ? $error['add_image'] : ''; ?>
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
                    <h3 class="box-title">Add Hospital Image</h3>

                </div><!-- /.box-header -->
                <!-- form start -->
                <form name="add_feature" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">Location</label><i class="text-danger asterik">*</i><?php echo isset($error['location']) ? $error['location'] : ''; ?>
                            <input type="text" class="form-control" name="location" required>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputFile">Image</label><i class="text-danger asterik">*</i><?php echo isset($error['image']) ? $error['image'] : ''; ?>
                            <input type="file" name="image" onchange="readURL(this);" accept="image/png,  image/jpeg" id="image" />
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
<?php $db->disconnect(); ?>
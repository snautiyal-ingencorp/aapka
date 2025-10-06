<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;

?>
<?php
if (isset($_POST['btnAdd'])) {


        $name = $db->escapeString(($_POST['name']));
        
        $menu_image = $db->escapeString($_FILES['image']['name']);
        $image_error = $db->escapeString($_FILES['image']['error']);
        $image_type = $db->escapeString($_FILES['image']['type']);
    
        
        if ($name=='') {
            $error['name'] = " <span class='label label-danger'>Required!</span>";
        }
        
        $error = array();
            // common image file extensions
        $allowedExts = array("gif", "jpeg", "jpg", "png");

        // get image file extension
        error_reporting(E_ERROR | E_PARSE);
        $extension = end(explode(".", $_FILES["image"]["name"]));
      

        if ($name!='') {
            
            $result = $fn->validate_image($_FILES["image"]);
            // create random image file name
            $string = '0123456789';
            $file = preg_replace("/\s+/", "_", $_FILES['image']['name']);
            $menu_image = $function->get_random_string($string, 4) . "-" . date("Y-m-d") . "." . $extension;
    
            // upload new image
            $upload = move_uploaded_file($_FILES['image']['tmp_name'], 'upload/insurances/' . $menu_image);
    
            // insert new data to menu table
            $upload_image = 'upload/insurances/' . $menu_image;

            $sql_query = "INSERT INTO insurance_list (name,image) VALUES ('$name','$upload_image')";
            $db->sql($sql_query);
            $result = $db->getResult();
            if (!empty($result)) {
                $result = 0;
            } else {
                $result = 1;
            }

            if ($result == 1) {
                $error['add_insurance'] = " <section class='content-header'><span class='label label-success'>Insurance added successfully</span></section>";
            } else {
                $error['add_insurance'] = " <span class='label label-danger'>Failed to add insurance</span>";
            }
            }
        }
?>
<section class="content-header">
    <h1>Add Insurance<small><a href='hospital-insurances.php'> <i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Insurance</a></small></h1>

    <?php echo isset($error['add_insurance']) ? $error['add_insurance'] : ''; ?>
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
                    <h3 class="box-title">Add Insurance</h3>

                </div><!-- /.box-header -->
                <!-- form start -->
                <form name="add_insurance" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">Name</label><i class="text-danger asterik">*</i><?php echo isset($error['name']) ? $error['name'] : ''; ?>
                            <input type="text" class="form-control" name="name" required>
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
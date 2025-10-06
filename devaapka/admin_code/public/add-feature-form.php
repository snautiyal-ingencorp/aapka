<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;

?>
<?php
if (isset($_POST['btnAdd'])) {


        $name = $db->escapeString(($_POST['name']));
        
        $menu_image = $db->escapeString($_FILES['icon']['name']);
        $image_error = $db->escapeString($_FILES['icon']['error']);
        $image_type = $db->escapeString($_FILES['icon']['type']);
    
        
        if ($name=='') {
            $error['name'] = " <span class='label label-danger'>Required!</span>";
        }
        
        $error = array();
            // common image file extensions
        $allowedExts = array("gif", "jpeg", "jpg", "png");

        // get image file extension
        error_reporting(E_ERROR | E_PARSE);
        $extension = end(explode(".", $_FILES["icon"]["name"]));
      

        if ($name!='') {
            
            $result = $fn->validate_image($_FILES["icon"]);
            // create random image file name
            $string = '0123456789';
            $file = preg_replace("/\s+/", "_", $_FILES['icon']['name']);
            $menu_image = $function->get_random_string($string, 4) . "-" . date("Y-m-d") . "." . $extension;
    
            // upload new image
            $upload = move_uploaded_file($_FILES['icon']['tmp_name'], 'upload/features/' . $menu_image);
    
            // insert new data to menu table
            $upload_image = 'upload/features/' . $menu_image;

            $sql_query = "INSERT INTO features (name,icon) VALUES ('$name','$upload_image')";
            $db->sql($sql_query);
            $result = $db->getResult();
            if (!empty($result)) {
                $result = 0;
            } else {
                $result = 1;
            }

            if ($result == 1) {
                $error['add_feature'] = " <section class='content-header'><span class='label label-success'>Feature added successfully</span></section>";
            } else {
                $error['add_feature'] = " <span class='label label-danger'>Failed to add feature</span>";
            }
            }
        }
?>
<section class="content-header">
    <h1>Add Feature<small><a href='hospital-features.php'> <i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Features</a></small></h1>

    <?php echo isset($error['add_feature']) ? $error['add_feature'] : ''; ?>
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
                    <h3 class="box-title">Add Feature</h3>

                </div><!-- /.box-header -->
                <!-- form start -->
                <form name="add_feature" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">Title</label><i class="text-danger asterik">*</i><?php echo isset($error['name']) ? $error['name'] : ''; ?>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputFile">Icon</label><i class="text-danger asterik">*</i><?php echo isset($error['icon']) ? $error['icon'] : ''; ?>
                            <input type="file" name="icon" onchange="readURL(this);" accept="image/png,  image/jpeg" id="icon" />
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
<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;

?>
<?php
if (isset($_POST['btnAdd'])) {


        $name = $db->escapeString(($_POST['name']));
        
        // get image info
        $menu_image = $db->escapeString($_FILES['category_image']['name']);
        $image_error = $db->escapeString($_FILES['category_image']['error']);
        $type = $db->escapeString(($_POST['type']));
        $image_type = $db->escapeString($_FILES['category_image']['type']);
        $link_type=$db->escapeString($_POST['link_type']);
        $link_id=$db->escapeString($_POST['link_id']);
        $link_url=$db->escapeString($_POST['link_url']);

        // create array variable to handle error
        $error = array();
            // common image file extensions
        $allowedExts = array("gif", "jpeg", "jpg", "png");

        // get image file extension
        error_reporting(E_ERROR | E_PARSE);
        $extension = end(explode(".", $_FILES["category_image"]["name"]));
        

        if ($name=='') {
            $error['name'] = " <span class='label label-danger'>Required!</span>";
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
       
      

        if ($name!='' && $type!='') {
            $result = $fn->validate_image($_FILES["category_image"]);
                // create random image file name
                $string = '0123456789';
                $file = preg_replace("/\s+/", "_", $_FILES['category_image']['name']);
                $menu_image = $function->get_random_string($string, 4) . "-" . date("Y-m-d") . "." . $extension;
        
                // upload new image
                $upload = move_uploaded_file($_FILES['category_image']['tmp_name'], 'upload/slides/' . $menu_image);
        
                // insert new data to menu table
                $upload_image = 'upload/slides/' . $menu_image;

            
           
            $sql_query = "INSERT INTO slides (name,image,status,user_type,type,type_id,type_data)VALUES('$name','$upload_image',1,'$type','$link_type','$link_id','$link_url')";
            $db->sql($sql_query);
            $result = $db->getResult();
            if (!empty($result)) {
                $result = 0;
            } else {
                $result = 1;
            }

            if ($result == 1) {
                $error['add_slide'] = " <section class='content-header'><span class='label label-success'>Slide Added Successfully</span></section>";
            } else {
                $error['add_slide'] = " <span class='label label-danger'>Failed add slide</span>";
            }
            }
        }
?>
<section class="content-header">
    <h1>Add Slide<small><a href='slides.php'> <i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Slides</a></small></h1>

    <?php echo isset($error['add_slide']) ? $error['add_slide'] : ''; ?>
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
                    <h3 class="box-title">Add Slide</h3>

                </div><!-- /.box-header -->
                <!-- form start -->
                <form name="add_slide" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1"> Name</label><i class="text-danger asterik">*</i><?php echo isset($error['name']) ? $error['name'] : ''; ?>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="link_type">Link Type</label><i class="text-danger asterik">*</i><?php echo isset($error['link_type']) ? $error['link_type'] : ''; ?>
                            <select name="link_type" id="link_type" class="form-control">
                                <option value="">Select Link Type</option>
                                <option value="IMAGE">Image</option>
                                <option value="URL">Url</option>
                                <option value="PRODUCT">Product</option>
                                <option value="CATEGORY">Category</option>
                                <option value="HOSPITAL">Hospital</option>
                                <option value="TEST">Test</option>
                                <option value="DOCTOR">Doctor</option>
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
                            <input type="text" name="link_url" id="link_url" class="form-control" placeholder="https://example.com">
                        </div>
                        
                        <div class="form-group">
                            <label class="control-label">Type</label><i class="text-danger asterik">*</i><?php echo isset($error['type']) ? $error['type'] : ''; ?>
                            <div id="type" class="btn-group">
                                <label class="btn btn-default" data-toggle-class="btn-default" data-toggle-passive-class="btn-default">
                                    <input type="radio" name="type" value="ALL" checked> All
                                </label>
                                <label class="btn btn-default" data-toggle-class="btn-default" data-toggle-passive-class="btn-default">
                                    <input type="radio" name="type" value="RURAL-MITRA" > Rural Mitra
                                </label>
                                <label class="btn btn-default" data-toggle-class="btn-default" data-toggle-passive-class="btn-default">
                                    <input type="radio" name="type" value="RURAL-GRAMIN" > Rural Gramin
                                </label>
                                <label class="btn btn-default" data-toggle-class="btn-default" data-toggle-passive-class="btn-default">
                                    <input type="radio" name="type" value="URBAN-MITRA" > Urban Mitra
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputFile">Image</label><i class="text-danger asterik">*</i><?php echo isset($error['category_image']) ? $error['category_image'] : ''; ?>
                            <input type="file" name="category_image" onchange="readURL(this);" accept="image/png,  image/jpeg" id="category_image" />
                        </div>
                        <div class="form-group">
                            <img id="blah" src="#" alt="" />

                        </div>
                    </div>
                  
                    <!-- /.box-body -->

                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary" name="btnAdd">Add</button>
                        <input type="reset" onClick="refreshPage()" class="btn-warning btn" value="Clear" />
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
                    data: { link_type: type, selected_id:-1},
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

<!--code for page clear-->
<script>
    function refreshPage(){
    window.location.reload();
} 
</script>
<?php $db->disconnect(); ?>
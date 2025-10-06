<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;

?>
<?php
if (isset($_POST['btnAdd'])) {


     $pincode_type = (isset($_POST['product_pincodes']) && $_POST['product_pincodes'] != '') ? $db->escapeString($fn->xss_clean($_POST['product_pincodes'])) : "";
        if ($pincode_type == "all") {
            $pincode_ids = NULL;
        } else {

            if (empty($_POST['pincode_ids_exc'])) {
                $error['pincode_ids_exc'] = "<label class='label label-danger'>Select pincodes!.</label>";
            } else {
                $pincode_ids = $fn->xss_clean_array($_POST['pincode_ids_exc']);
                $pincode_ids = implode(",", $pincode_ids);
            }
        }

        $name = $db->escapeString(($_POST['name']));
        $address = $db->escapeString(($_POST['address']));
        $mobile = $db->escapeString(($_POST['mobile']));
        
        
        // get image info
        $menu_image = $db->escapeString($_FILES['lab_image']['name']);
        $image_error = $db->escapeString($_FILES['lab_image']['error']);
        $image_type = $db->escapeString($_FILES['lab_image']['type']);

        // create array variable to handle error
        $error = array();
            // common image file extensions
        $allowedExts = array("gif", "jpeg", "jpg", "png");

        // get image file extension
        error_reporting(E_ERROR | E_PARSE);
        $extension = end(explode(".", $_FILES["lab_image"]["name"]));
        
        if ($name=='') {
            $error['name'] = " <span class='label label-danger'>Required!</span>";
        }
         if ($address=='') {
            $error['address'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($mobile=='') {
            $error['mobile'] = " <span class='label label-danger'>Required!</span>";
        }
         
       
       
       if ($name!='' && $address!='' && $mobile!='') {
            $result = $fn->validate_image($_FILES["lab_image"]);
                // create random image file name
                $string = '0123456789';
                $file = preg_replace("/\s+/", "_", $_FILES['lab_image']['name']);
                $menu_image = $function->get_random_string($string, 4) . "-" . date("Y-m-d") . "." . $extension;
        
                // upload new image
                $upload = move_uploaded_file($_FILES['lab_image']['tmp_name'], 'upload/labs/' . $menu_image);
        
                // insert new data to menu table
                $upload_image = 'upload/labs/' . $menu_image;

            $date=date('Y-m-d H:i:s');            
           
            $sql_query = "INSERT INTO labs (name,type,pincodes,address,mobile,image,created_at,updated_at)VALUES('$name','$pincode_type','$pincode_ids','$address','$mobile','$upload_image','$date','$date')";
            $db->sql($sql_query);
            $result = $db->getResult();
            if (!empty($result)) {
                $result = 0;
            } else {
                $result = 1;
            }

            if ($result == 1) {
                
                $error['add_lab'] = "<section class='content-header'>
                                                <span class='label label-success'>Lab Added Successfully</span> </section>";
            } else {
                $error['add_lab'] = " <span class='label label-danger'>Failed</span>";
            }
        }
    }
?>
<section class="content-header">
    <h1>Add New Lab <small><a href='labs.php'> <i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Labs</a></small></h1>

    <?php echo isset($error['add_lab']) ? $error['add_lab'] : ''; ?>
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
                <form name="add_lab_form" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                           <div class="row">
                                <div class="form-group">
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">Name</label> <i class="text-danger asterik">*</i><?php echo isset($error['name']) ? $error['name'] : ''; ?>
                                            <input type="text" class="form-control" name="name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="exampleInputEmail1">Address</label> <i class="text-danger asterik">*</i><?php echo isset($error['address']) ? $error['address'] : ''; ?>
                                        <input type="text" class="form-control" name="address" required />
                                    </div>
                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="form-group">
                                   <div class="col-md-6">
                                            <label for="exampleInputEmail1">Mobile Number</label> <i class="text-danger asterik">*</i><?php echo isset($error['mobile']) ? $error['mobile'] : ''; ?>
                                            <input type="number" class="form-control" name="mobile" required>
                                    </div>
                                    <div class="col-md-6">
                                         <label for="exampleInputFile">Lab Image</label> <i class="text-danger asterik">*</i><?php echo isset($error['lab_image']) ? $error['lab_image'] : ''; ?>
                                        <input type="file" name="lab_image" onchange="readURL(this);" accept="image/png,  image/jpeg" id="lab_image" required/>
                                        <img id="blah" src="#" alt="" />
                                    </div>
                                </div>
                            </div>
                            <br>
                             <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="product_pincodes">Delivery Places :</label><i class="text-danger asterik">*</i>
                                            <select name="product_pincodes" id="product_pincodes" class="form-control" required>
                                                <option value="">Select Option</option>
                                                <option value="included">Pincode Included</option>
                                                <option value="excluded">Pincode Excluded</option>
                                                <option value="list">Includes List         </option>
                                                <option value="all">Includes All</option>
                                            </select>
                                            <br />
                                        </div>
                                    </div>
                                    <div class="col-md-4 pincodes">
                                        <div class="form-group ">
                                            <label for='pincode_ids_exc'>Select Pincodes <small>( Ex : 100,205, 360 <comma separated>)</small></label><?php echo isset($error['pincode_ids_exc']) ? $error['pincode_ids_exc'] : ''; ?>
                                            <select name='pincode_ids_exc[]' id='pincode_ids_exc' class='form-control' placeholder='Enter the pincode you want to allow delivery this product' multiple="multiple">
                                                <?php $sql = 'select id,pincode from `deliver_pincodes_lab` order by id desc';
                                                $db->sql($sql);
                                                $result = $db->getResult();
                                                foreach ($result as $value) {
                                                ?>
                                                    <option value='<?= $value['id'] ?>'><?= $value['pincode'] ?></option>
                                                <?php } ?>

                                            </select>
                                        </div>
                                    </div>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.min.js"></script>

<script>
    $('#pincode_ids_exc').prop('disabled', true);

    $('#product_pincodes').on('change', function() {
        var val = $('#product_pincodes').val();
        if (val == "included" || val == "excluded") {
            $('#pincode_ids_exc').prop('disabled', false);
        } else {
            $('#pincode_ids_exc').prop('disabled', true);
        }
    });
    $('#pincode_ids_exc').select2({
        width: 'element',
        placeholder: 'type in pincode name to search',

    });
</script>

<script>
    $('#add_lab_form').validate({

        ignore: [],
        debug: false,
        rules: {
            name: "required",
            role: "required",
            product_image: "required",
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
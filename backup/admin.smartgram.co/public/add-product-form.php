<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;

$sql = "SELECT id, name FROM categories ORDER BY id ASC";
$db->sql($sql);
$res = $db->getResult();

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
        $category = $db->escapeString(($_POST['category']));
        $product_name = $db->escapeString($_POST['product_name']);
        $brand = $db->escapeString($_POST['brand']);
        $mrp = $db->escapeString($_POST['mrp']);
        $price = $db->escapeString($_POST['price']);
        $gst=$db->escapeString($_POST['gst']);
        $rgramin_price = $db->escapeString($_POST['rgramin_price']);
        $umitra_price = $db->escapeString($_POST['umitra_price']);
        $description = $db->escapeString($_POST['description']);
        
        // get image info
        $menu_image = $db->escapeString($_FILES['product_image']['name']);
        $image_error = $db->escapeString($_FILES['product_image']['error']);
        $image_type = $db->escapeString($_FILES['product_image']['type']);

        // create array variable to handle error
        $error = array();
            // common image file extensions
        $allowedExts = array("gif", "jpeg", "jpg", "png");

        // get image file extension
        error_reporting(E_ERROR | E_PARSE);
        $extension = end(explode(".", $_FILES["product_image"]["name"]));
        
        if ($category=='') {
            $error['category'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($product_name=='') {
            $error['product_name'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($brand=='') {
            $error['brand'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($mrp=='') {
            $error['mrp'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($price=='') {
            $error['price'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($gst=='') {
            $error['gst'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($rgramin_price=='') {
            $error['rgramin_price'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($umitra_price=='') {
            $error['umitra_price'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($description=='') {
            $error['description'] = " <span class='label label-danger'>Required!</span>";
        }
       
       
       if ($category!='' && $product_name!='' && $brand!='' && $mrp!='' && $price!='' && $gst!='' && $rgramin_price!='' && $umitra_price!='' &&  $description!='') {
            
 
            $sql_query = "INSERT INTO products (category_id,product_name,brand,price,description,type,pincodes,image,rgramin_price,umitra_price,mrp,gst)VALUES('$category','$product_name','$brand','$price','$description','$pincode_type','$pincode_ids','','$rgramin_price','$umitra_price','$mrp','$gst')";
            $db->sql($sql_query);
            $result = $db->getResult();
            if (!empty($result)) {
                $result = 0;
            } else {
                $result = 1;
                $pid=$db->getLastInsertedId();
                
                if(!empty(array_filter($_FILES['image']['name']))){
                    $total = count($_FILES['product_image']['name']);
                
                    for( $i=0 ; $i < $total ; $i++ ) {
                        // create random image file name
                        $string = '0123456789';
                        $file = preg_replace("/\s+/", "_", $_FILES['product_image']['name'][$i]);
                        $extension = end(explode(".", $_FILES["product_image"]["name"][$i]));
    
                        $menu_image = $function->get_random_string($string, 4) . "-" . date("Y-m-d") . "." . $extension;
                
                        // upload new image
                        $upload = move_uploaded_file($_FILES['product_image']['tmp_name'][$i], 'upload/products/' . $menu_image);
                
                        // insert new data to menu table
                        $upload_image = 'upload/products/' . $menu_image;
                    
    
                        $sqlImage="INSERT INTO product_images(product_id,image)VALUES('$pid','$upload_image')";
                        $db->sql($sqlImage);
                    }
                }
                
            }

            if ($result == 1) {
                
                $error['add_product'] = "<section class='content-header'>
                                                <span class='label label-success'>Product Added Successfully</span> </section>";
            } else {
                $error['add_product'] = " <span class='label label-danger'>Failed</span>";
            }
        }
    }
?>
<section class="content-header">
    <h1>Add Product <small><a href='products.php'> <i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Products</a></small></h1>

    <?php echo isset($error['add_product']) ? $error['add_product'] : ''; ?>
    <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
    </ol>
    <hr />
</section>
<section class="content">
    <div class="row">
        <div class="col-md-12">
           
            <!-- general form elements -->
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Add Product</h3>

                </div>
                <!-- /.box-header -->
                <!-- form start -->
                <form name="add_product" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                           <div class="row">
                                <div class="form-group">
                                <div class="col-md-4">
                                            <label for="exampleInputEmail1">Product Name</label> <i class="text-danger asterik">*</i><?php echo isset($error['product_name']) ? $error['product_name'] : ''; ?>
                                            <input type="text" class="form-control" name="product_name" required>
                                    </div>
                                    <div class='col-md-4'>
                                        <label for="">Category</label> <i class="text-danger asterik">*</i>
                                        <select id='category' name="category" class='form-control' required>
                                        <option value="">Select</option>
                                                <?php
                                                $sql = "SELECT * FROM `categories`WHERE status=1";
                                                $db->sql($sql);
                                                $result = $db->getResult();
                                                foreach ($result as $value) {
                                                ?>
                                                    <option value='<?= $value['id'] ?>'><?= $value['name'] ?></option>
                                            <?php } ?>
                                            </select>
                                    </div>

                                   
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="form-group">
                                   <div class="col-md-6">
                                        <label for="exampleInputEmail1">Brand</label> <i class="text-danger asterik">*</i><?php echo isset($error['brand']) ? $error['brand'] : ''; ?>
                                        <input type="text" class="form-control" name="brand" required />
                                    </div>
                                    <div class="col-md-6">
                                        <label for="exampleInputEmail1">MRP</label> <i class="text-danger asterik">*</i><?php echo isset($error['mrp']) ? $error['mrp'] : ''; ?>
                                        <input type="number" class="form-control" name="mrp" required />
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="form-group">
                                    <div class="col-md-6">
                                        <label for="exampleInputEmail1">GST(%)</label> <i class="text-danger asterik">*</i><?php echo isset($error['gst']) ? $error['gst'] : ''; ?>
                                        <input type="number" class="form-control" name="gst" required />
                                    </div>
                                    <div class="col-md-6">
                                        <label for="exampleInputEmail1">Rural Mitra Price</label> <i class="text-danger asterik">*</i><?php echo isset($error['price']) ? $error['price'] : ''; ?>
                                        <input type="number" class="form-control" name="price" required />
                                    </div>

                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="form-group">
                                   <div class="col-md-4">
                                        <label for="exampleInputEmail1">Rural Gramin Price</label> <i class="text-danger asterik">*</i><?php echo isset($error['rgramin_price']) ? $error['rgramin_price'] : ''; ?>
                                        <input type="text" class="form-control" name="rgramin_price" required />
                                    </div>
                                    <div class="col-md-4">
                                        <label for="exampleInputEmail1">Urbal Mitra Price</label> <i class="text-danger asterik">*</i><?php echo isset($error['umitra_price']) ? $error['umitra_price'] : ''; ?>
                                        <input type="number" class="form-control" name="umitra_price" required />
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
                                                <option value="all">Includes All</option>
                                            </select>
                                            <br />
                                        </div>
                                    </div>
                                    <div class="col-md-4 pincodes">
                                        <div class="form-group ">
                                            <label for='pincode_ids_exc'>Select Pincodes <small>( Ex : 100,205, 360 <comma separated>)</small></label><?php echo isset($error['pincode_ids_exc']) ? $error['pincode_ids_exc'] : ''; ?>
                                            <select name='pincode_ids_exc[]' id='pincode_ids_exc' class='form-control' placeholder='Enter the pincode you want to allow delivery this product' multiple="multiple">
                                                <?php $sql = 'select id,pincode from `deliver_pincodes` order by id desc';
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
                            <div class="row">
                                <div class="form-group">
                                    <div class="col-md-4">
                                            <label for="exampleInputEmail1">Description</label> <i class="text-danger asterik">*</i><?php echo isset($error['description']) ? $error['description'] : ''; ?>
                                            <textarea type="text" class="form-control" rows="5" name="description" required></textarea>
                                    </div>
                                    <div class="col-md-4">
                                         <label for="exampleInputFile">Image</label> <i class="text-danger asterik">*</i><?php echo isset($error['product_image']) ? $error['product_image'] : ''; ?>
                                         
                                        <button  type="button" onclick="document.getElementById('product_image').click();" class="btn btn-primary">Add Image</button>

                                         
                                        <input id="tohideimage" type="text" style="display: none;" class="btn btn-primary" hidden name="to_remove_images"></input>

                                         
                                        <input type="file" style="display: none;" name="product_image[]" accept="image/png,  image/jpeg" id="product_image" required/>
                                        
                                        <div class="row mt-2">
                                            <div id="product_image_holder" style="display:flex;flex-direction:row;">
                                            </div>
                                        </div>
                            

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
    // $('#add_product').validate({

    //     ignore: [],
    //     debug: false,
    //     rules: {
    //         product_name: "required",
    //         brand: "required",
    //         price:"required",
    //         category_image: "required",
    //         pincode_ids_inc: {
    //             empty: {
    //                 depends: function(element) {
    //                     return $("#pincode_ids_exc").is(":blank");
    //                 }
    //             }
    //         }
    //     }
    // });
    $('#btnClear').on('click', function() {
        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].setData('');
        }
    });
    
    
        var selectedFiles=[];
        var filesToRemove=[];
        


        function removeFile(fileId){
            var pos=-1;
            var i=0;
            let list = new DataTransfer();

            selectedFiles.forEach(function(item){
                if(item.id==fileId){
                    if(item.file_type=='link'){
                        filesToRemove.push(item);
                    }

                    var index = selectedFiles.indexOf(item);
                    if (index !== -1) {
                        console.log(index);
                        selectedFiles.splice(index, 1);
                    }
                    $('#'+fileId).remove();
                }

                if(item.file_type=='upload'){
                    list.items.add(item);
                }
            });

            document.getElementById('product_image').files=list.files;
            $('#tohideimage').val(JSON.stringify(filesToRemove));
        }

        $("#product_image").change(function(){
            console.log('opened');
            if (this.files && this.files[0]) {
                console.log('has file');
                var file=this.files[0];
                file.id=Date.now();
                file.file_type='upload';
                selectedFiles.push(file);

                let list = new DataTransfer();

                selectedFiles.forEach(function(item){
                    if(item.file_type=='upload'){
                        list.items.add(item);
                    }
                })
                
                document.getElementById('product_image').files=list.files;

                var reader = new FileReader();

                reader.onload = function (e) {
                    var mid=file.id;
                    console.log(mid);
                    if(('#product_image_holder').innerHTML==''){
                        $('#product_image_holder').html("<div id='"+mid+"' style='position:relative;margin-end:4px;'><img src='"+e.target.result+"' alt='' width='100%' height='120px'><a href='#' onclick='removeFile("+"\""+mid+"\""+"); return false;' style='position:absolute;top:0;right:0;margin-top:0;padding-top:0;' href='#'><i class='fa fa-times text-danger' style='padding-right:4px;font-size:20px;'></i></a></div>");
                    }else{
                        $('#product_image_holder').append("<div id='"+mid+"' style='position:relative;margin-end:4px;'><img src='"+e.target.result+"' alt='' width='100%' height='120px'><a href='#' onclick='removeFile("+"\""+mid+"\""+"); return false;' style='position:absolute;top:0;right:0;margin-top:0;padding-top:0;' href='#'><i class='fa fa-times text-danger' style='padding-right:4px;font-size:20px;'></i></a></div>");
                    }
                }

                reader.readAsDataURL(file);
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
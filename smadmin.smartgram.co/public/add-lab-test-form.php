<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;

?>
<?php

if (isset($_GET['lab_id'])) {
    $labId = $db->escapeString($_GET['lab_id']);
} else {
    return false;
    exit(0);
}

$sql_query = "SELECT * FROM labs WHERE id =" . $labId;
$db->sql($sql_query);
$res = $db->getResult();

if (isset($_POST['btnAdd'])) {

        $test = $db->escapeString(($_POST['test_name']));
        $mrp = $db->escapeString(($_POST['mrp']));
        $price = $db->escapeString(($_POST['price']));
        $rgramin_price = $db->escapeString(($_POST['rgramin_price']));
        $umitra_price = $db->escapeString(($_POST['umitra_price']));

        $error = array();

        if ($test=='') {
            $error['test_name'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($mrp=='') {
            $error['mrp'] = " <span class='label label-danger'>Required!</span>";
        }
         if ($price=='') {
            $error['price'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($rgramin_price=='') {
            $error['rgramin_price'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($umitra_price=='') {
            $error['umitra_price'] = " <span class='label label-danger'>Required!</span>";
        }

       
       
       if ($test!='' && $price!='') {
            
            $date=date('Y-m-d H:i:s');            
           
            $sql_query = "INSERT INTO lab_tests (lab_id,test_id,mrp,price,rgramin_price,umitra_price,created_at,updated_at)VALUES('$labId','$test','$mrp','$price','$rgramin_price','$umitra_price','$date','$date')";
            $db->sql($sql_query);
            $result = $db->getResult();
            if (!empty($result)) {
                $result = 0;
            } else {
                $result = 1;
            }

            if ($result == 1) {
                
                $error['add_lab_test'] = "<section class='content-header'>
                                                <span class='label label-success'>Lab Test Added Successfully</span> </section>";
            } else {
                $error['add_lab_test'] = " <span class='label label-danger'>Failed</span>";
            }
        }
    }
?>
<section class="content-header">
    <h1>Add New Lab Test <small><a href="<?php echo 'edit-lab.php?id='.$labId; ?>"> <i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Lab</a></small></h1>

    <?php echo isset($error['add_lab_test']) ? $error['add_lab_test'] : ''; ?>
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
                <form name="add_lab_test_form" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                           <div class="row">
                               <div class="col-md-6" style="margin-top:5px;">
                                    <label for="exampleInputEmail1">Lab Name</label>
                                    <input type="text" disabled value="<?php echo $res[0]['name']; ?>" class="form-control" name="lab_name" />
                                </div>
                                <div class='col-md-6' style="margin-top:5px;">
                                        <label for="">Test Name</label> <i class="text-danger asterik">*</i>
                                        <select id='test_name' name="test_name" class='form-control' required>
                                        <option value="">Select</option>
                                                <?php
                                                $sql = "SELECT * FROM `tests` WHERE id NOT IN (SELECT test_id FROM lab_tests WHERE lab_id=$labId)";
                                                $db->sql($sql);
                                                $result = $db->getResult();
                                                foreach ($result as $value) {
                                                ?>
                                                    <option value='<?= $value['id'] ?>'><?= $value['name'] ?></option>
                                            <?php } ?>
                                            </select>
                                    </div>
                                    <div class="col-md-6" style="margin-top:5px;">
                                        <label for="exampleInputEmail1">MRP</label> <i class="text-danger asterik">*</i><?php echo isset($error['mrp']) ? $error['mrp'] : ''; ?>
                                        <input type="text" class="form-control" name="mrp" required />
                                    </div>
                                    <div class="col-md-6" style="margin-top:5px;">
                                        <label for="exampleInputEmail1">Rural Mitra</label> <i class="text-danger asterik">*</i><?php echo isset($error['price']) ? $error['price'] : ''; ?>
                                        <input type="text" class="form-control" name="price" required />
                                    </div>
                                    
                                    <div class="col-md-6" style="margin-top:5px;">
                                        <label for="exampleInputEmail1">Rural Gramin</label> <i class="text-danger asterik">*</i><?php echo isset($error['rgramin_price']) ? $error['rgramin_price'] : ''; ?>
                                        <input type="text" class="form-control" name="rgramin_price" required />
                                    </div>
                                    <div class="col-md-6" style="margin-top:5px;">
                                        <label for="exampleInputEmail1">Urban Mitra</label> <i class="text-danger asterik">*</i><?php echo isset($error['umitra_price']) ? $error['umitra_price'] : ''; ?>
                                        <input type="text" class="form-control" name="umitra_price" required />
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
    $('#add_lab_test_form').validate({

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
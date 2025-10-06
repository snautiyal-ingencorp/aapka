<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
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

        $name = $db->escapeString(($_POST['name']));
        $description=$db->escapeString($_POST['description']);
        $mrp = $db->escapeString(($_POST['mrp']));
        $price = $db->escapeString(($_POST['price']));
        $duration = $db->escapeString($_POST['duration']);
        
        if ($name=='') {
            $error['name'] = " <span class='label label-danger'>Required!</span>";
        }
         if ($description=='') {
            $error['description'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($mrp=='') {
            $error['mrp'] = " <span class='label label-danger'>Required!</span>";
        }
         if ($price=='') {
            $error['price'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($duration=='') {
            $error['duration'] = " <span class='label label-danger'>Required!</span>";
        }
       
       
       if ($name!='' && $description!="" && $mrp!='' && $price!='' && $duration!='') {
 
            $sql_query = "INSERT INTO hospital_packages (hospital_id,package_name,package_description,package_mrp,package_price,package_duration)VALUES('$hid','$name','$description','$mrp','$price','$duration')";
            $db->sql($sql_query);
            $result = $db->getResult();
            if (!empty($result)) {
                $result = 0;
            } else {
                $result = 1;
            }

            if ($result == 1) {
                
                $error['add_package'] = "<section class='content-header'>
                                                <span class='label label-success'>Package Added Successfully</span> </section>";
            } else {
                $error['add_package'] = " <span class='label label-danger'>Failed</span>";
            }
        }
    }
?>
<section class="content-header">
    <h1>Add Hospital Package <small><a href='hospital-packages.php?hid=<?php echo $hid; ?>'> <i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Hospital Packages</a></small></h1>

    <?php echo isset($error['add_package']) ? $error['add_package'] : ''; ?>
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
                <form name="add_package_form" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                           <div class="row">
                                <div class="form-group">
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">Name</label> <i class="text-danger asterik">*</i><?php echo isset($error['name']) ? $error['name'] : ''; ?>
                                            <input type="text" class="form-control" name="name" required>
                                    </div>
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">Package Description</label> <i class="text-danger asterik">*</i><?php echo isset($error['description']) ? $error['description'] : ''; ?>
                                            <textarea type="text" class="form-control" rows="2" name="description" required></textarea>
                                    </div>
                                    
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="form-group">
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">MRP</label> <i class="text-danger asterik">*</i><?php echo isset($error['mrp']) ? $error['mrp'] : ''; ?>
                                            <input type="number" class="form-control" name="mrp" required>
                                    </div>
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">Price</label> <i class="text-danger asterik">*</i><?php echo isset($error['price']) ? $error['price'] : ''; ?>
                                            <input type="number" class="form-control" name="price" required>
                                    </div>
                                </div>
                            </div>
                            <br>
                            
                            <div class="row">
                                <div class="form-group">
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">Duration (in Days)</label> <i class="text-danger asterik">*</i><?php echo isset($error['duration']) ? $error['duration'] : ''; ?>
                                            <input type="number" class="form-control" name="duration" required>
                                    </div>
                                </div>
                            </div>
                            <br>
         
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
    $('#add_package_form').validate({

        ignore: [],
        debug: false,
        rules: {
            name: "required",
            mrp: "required",
            price: "required",
            duration:"required",
        }
    });
    $('#btnClear').on('click', function() {
        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].setData('');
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
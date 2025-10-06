<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;

?>
<?php
if (isset($_POST['btnUpdate'])) {

    $name = $db->escapeString(($_POST['name']));
    $email = $db->escapeString(($_POST['email']));
    $mobile = $db->escapeString(($_POST['mobile']));
    $address = $db->escapeString(($_POST['address']));
    $whatsapp = $db->escapeString(($_POST['whatsapp']));
    $facebook = $db->escapeString(($_POST['facebook']));
    $twitter = $db->escapeString(($_POST['twitter']));
    $instagram = $db->escapeString(($_POST['instagram']));
    $version_number = $db->escapeString(($_POST['version_number']));
    $whatsapp_group_link = $db->escapeString(($_POST['whatsapp_group_link']));
    $homepage_medical_loan = $db->escapeString(($_POST['homepage_medical_loan']));
    $medical_loan = $db->escapeString(($_POST['medical_loan']));
    $business_loan = $db->escapeString(($_POST['business_loan']));
    $personal_loan = $db->escapeString(($_POST['personal_loan']));
    $home_loan = $db->escapeString(($_POST['home_loan']));
    $used_car_loan = $db->escapeString(($_POST['used_car_loan']));
    $education_loan = $db->escapeString(($_POST['education_loan']));
    $blogs_link = $db->escapeString(($_POST['blogs_link']));
    
    $error = array();
    
    if ($name=='') {
        $error['name'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($email=='') {
        $error['email'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($mobile=='') {
        $error['mobile'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($address=='') {
        $error['address'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($whatsapp=='') {
        $error['whatsapp'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($facebook=='') {
        $error['facebook'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($twitter=='') {
        $error['twitter'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($instagram=='') {
        $error['instagram'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($version_number=='') {
        $error['version_number'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($whatsapp_group_link=='') {
        $error['whatsapp_group_link'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($homepage_medical_loan=='') {
        $error['homepage_medical_loan'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($medical_loan=='') {
        $error['medical_loan'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($business_loan=='') {
        $error['business_loan'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($personal_loan=='') {
        $error['personal_loan'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($home_loan=='') {
        $error['home_loan'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($used_car_loan=='') {
        $error['used_car_loan'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($education_loan=='') {
        $error['education_loan'] = " <span class='label label-danger'>Required!</span>";
    }
    
    
       if ($name!='' && $mobile!='' && $email!='' && $address!='' && $whatsapp!='' && $twitter!='' && $facebook!='' && $instagram!='' && $version_number!='') {
           
            $sql_query = "UPDATE settings SET name='$name',mobile='$mobile',email='$email',address='$address',whatsapp='$whatsapp',twitter='$twitter',facebook='$facebook',instagram='$instagram',version_number='$version_number',whatsapp_group_link='$whatsapp_group_link',homepage_medical_loan='$homepage_medical_loan',medical_loan='$medical_loan',business_loan='$business_loan',personal_loan='$personal_loan',home_loan='$home_loan',used_car_loan='$used_car_loan',education_loan='$education_loan',blogs_link='$blogs_link' WHERE id=1";
            $db->sql($sql_query);
            $result = $db->getResult();
            if (!empty($result)) {
                $result = 0;
            } else {
                $result = 1;
            }

            if ($result == 1) {
                
                $error['update'] = "<section class='content-header'>
                                                <span class='label label-success'>Details Updated Successfully</span> </section>";
            } else {
                $error['update'] = " <span class='label label-danger'>Failed</span>";
            }
        }
    }

    // create array variable to store previous data
$data = array();

$sql_query = "SELECT * FROM settings WHERE id = 1";
$db->sql($sql_query);
$res = $db->getResult();
?>
<section class="content-header">
    <h1>Profile Details</h1>
    <?php echo isset($error['update']) ? $error['update'] : ''; ?>
    <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
    </ol>
    <hr />
</section>
<section class="content">
    <div class="row">
        <div class="col-md-8">
           
            <!-- general form elements -->
            <div class="box box-primary">
                <div class="box-header with-border">

                </div>
                <!-- /.box-header -->
                <!-- form start -->
                <form name="delivery_charge" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                           <div class="row">
                                <div class="form-group">
                                   <div class="col-md-6">
                                            <label for="exampleInputEmail1">Name</label> <i class="text-danger asterik">*</i><?php echo isset($error['name']) ? $error['name'] : ''; ?>
                                            <input type="text" class="form-control" name="name" value="<?= $res[0]['name']; ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">Mobile Number</label> <i class="text-danger asterik">*</i><?php echo isset($error['mobile']) ? $error['mobile'] : ''; ?>
                                            <input type="number" class="form-control" name="mobile" value="<?= $res[0]['mobile']; ?>" required>
                                    </div>
                                </div>
                           </div>
                           <br>
                           <div class="row">
                                <div class="form-group">
                                   <div class="col-md-6">
                                            <label for="exampleInputEmail1">Email</label> <i class="text-danger asterik">*</i><?php echo isset($error['email']) ? $error['email'] : ''; ?>
                                            <input type="email" class="form-control" name="email" value="<?= $res[0]['email']; ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">Address</label> <i class="text-danger asterik">*</i><?php echo isset($error['address']) ? $error['address'] : ''; ?>
                                            <input type="text" class="form-control"  name="address" value="<?= $res[0]['address']; ?>" required>
                                    </div>
                                </div>
                                
                            </div>
                            <br>
                            <div class="row">
                                <div class="form-group">
                                   <div class="col-md-6">
                                            <label for="exampleInputEmail1">Whatsapp</label> <i class="text-danger asterik">*</i><?php echo isset($error['whatsapp']) ? $error['whatsapp'] : ''; ?>
                                            <input type="text" class="form-control" name="whatsapp" value="<?= $res[0]['whatsapp']; ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">Twitter</label> <i class="text-danger asterik">*</i><?php echo isset($error['twitter']) ? $error['twitter'] : ''; ?>
                                            <input type="text" class="form-control"  name="twitter" value="<?= $res[0]['twitter']; ?>" required>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="form-group">
                                   <div class="col-md-6">
                                            <label for="exampleInputEmail1">Facebook</label> <i class="text-danger asterik">*</i><?php echo isset($error['facebook']) ? $error['facebook'] : ''; ?>
                                            <input type="text" class="form-control" name="facebook" value="<?= $res[0]['facebook']; ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">Instagram</label> <i class="text-danger asterik">*</i><?php echo isset($error['instagram']) ? $error['instgram'] : ''; ?>
                                            <input type="text" class="form-control"  name="instagram" value="<?= $res[0]['instagram']; ?>" required>
                                    </div>
                            
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="form-group">
                                   
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">Version Number</label> <i class="text-danger asterik">*</i><?php echo isset($error['version_number']) ? $error['version_number'] : ''; ?>
                                            <input type="number" class="form-control"  name="version_number" value="<?= $res[0]['version_number']; ?>" required>
                                    </div>
                                    
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">WhatsApp Group</label>
                                            <input type="text" class="form-control"  name="whatsapp_group_link" value="<?= $res[0]['whatsapp_group_link']; ?>" >
                                    </div>
                                </div>
                            </div>
                            
                            <br>
                            <div class="row">
                                <div class="form-group">
                                   
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1"> Homepage Medical Loan</label>
                                            <input type='text' class="form-control"  name="homepage_medical_loan" value="<?= $res[0]['homepage_medical_loan']; ?>">
                                    </div>
                                    
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">Medical Loan</label> 
                                            <input type="text" class="form-control"  name="medical_loan" value="<?= $res[0]['medical_loan']; ?>" >
                                    </div>
                                </div>
                            </div>
                            
                            <br>
                            <div class="row">
                                <div class="form-group">
                                   
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1"> Business Loan</label> 
                                            <input type='text' class="form-control"  name="business_loan" value="<?= $res[0]['business_loan']; ?>" >
                                    </div>
                                    
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">Personal Loan</label> 
                                            <input type="text" class="form-control"  name="personal_loan" value="<?= $res[0]['personal_loan']; ?>" >
                                    </div>
                                </div>
                            </div>
                            
                            <br>
                            <div class="row">
                                <div class="form-group">
                                   
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1"> Home Loan</label> 
                                            <input type='text' class="form-control"  name="home_loan" value="<?= $res[0]['home_loan']; ?>" >
                                    </div>
                                    
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">Used Car Loan</label> 
                                            <input type="text" class="form-control"  name="used_car_loan" value="<?= $res[0]['used_car_loan']; ?>" >
                                    </div>
                                </div>
                            </div>
                            
                            <br>
                            <div class="row">
                                <div class="form-group">
                                   
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1"> Education Loan</label> 
                                            <input type='text' class="form-control"  name="education_loan" value="<?= $res[0]['education_loan']; ?>" >
                                    </div>
                                    
                                    <div class="col-md-6">
                                            <label for="exampleInputEmail1">  Blogs Link</label> 
                                            <input type='text' class="form-control"  name="blogs_link" value="<?= $res[0]['blogs_link']; ?>" >
                                    </div>
                                    
                                </div>
                            </div>
                    </div>
                  
                    <!-- /.box-body -->

                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary" name="btnUpdate">Update</button>
                    </div>

                </form>

            </div><!-- /.box -->
        </div>
    </div>
</section>

<div class="separator"> </div>

<?php $db->disconnect(); ?>
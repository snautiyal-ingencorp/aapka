<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;

?>

<style>
/* Change the background and text color of selected options in the dropdown */
.select2-results__option--selected {
    background-color: #4CAF50 !important; /* Green background */
    color: white !important; /* White text */
}

/* Change the appearance of selected tags in multi-select input box */
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #4CAF50 !important; /* Green background for selected tags */
    color: white !important; /* White text */
    border: none;
    border-radius: 4px;
    padding: 2px 8px;
    margin-right: 5px;
}

/* Change the color of the remove (cross) icon */
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    color: white !important; /* White cross icon */
    margin-left: 5px; /* Adjust spacing */
    cursor: pointer; /* Add a pointer cursor */
}

/* Change the hover effect on the cross icon */
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
    color: #ffcccc !important; /* Light red on hover */
}
</style>

<?php


if (isset($_GET['hid'])) {
    $hid = $db->escapeString($_GET['hid']);
} else {
    return false;
    exit(0);
}

if (isset($_POST['btnAdd'])) {

        $specialities_ids = $fn->xss_clean_array($_POST['specialities_ids']);

        $sql="DELETE FROM hospital_speciality WHERE hospital_id=$hid";
        $db->sql($sql);
        
        foreach($specialities_ids as $fid){
            
            $sql="INSERT INTO hospital_speciality(hospital_id,speciality_id) VALUES('$hid','$fid')";
            $db->sql($sql);
        }
        $result = $db->getResult();
        if (!empty($result)) {
            $result = 0;
        } else {
            $result = 1;
        }
        
        if ($result == 1) {
            $error['add_speciality'] = " <section class='content-header'><span class='label label-success'>Speciality added successfully</span></section>";
        } else {
            $error['add_speciality'] = " <span class='label label-danger'>Failed to add speciality</span>";
        }
    }
        
        
        
$sql_query = "SELECT speciality_id FROM hospital_speciality WHERE hospital_id =" . $hid;
$db->sql($sql_query);
$res = $db->getResult();
$specialities_ids = array_column($res, 'speciality_id');


?>
<section class="content-header">
    <h1>Add Speciality<small><a href='view-hospital-detail.php?id=<?php echo $hid; ?>'> <i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Hospital Detail</a></small></h1>

    <?php echo isset($error['add_speciality']) ? $error['add_speciality'] : ''; ?>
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
                    <h3 class="box-title">Add Speciality</h3>

                </div><!-- /.box-header -->
                <!-- form start -->
                <form name="add_speciality" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12">
									<div class="form-group">
										<label for='specialities_ids'>Selected Specialities</label>
										<select name='specialities_ids[]' id='specialities_ids' class='form-control' placeholder='Search speciality name' multiple="multiple">
											<?php $sql = 'select id,title from `speciality` order by title asc';
											$db->sql($sql);
											$result = $db->getResult();
										
											if (!empty($specialities_ids)) {
												foreach ($result as $value) {
											?>
													<option value='<?= $value['id'] ?>' <?= (in_array($value['id'], $specialities_ids)) ? 'selected' : ''; ?>><?= $value['title']  ?></option>
												<?php }
											} else {
												foreach ($result as $value) { ?>
													<option value='<?= $value['id'] ?>'><?= $value['title']  ?></option>

											<?php }
											} ?>

										</select>
									</div>
								</div>
                        </div>
                    </div>
                  
                    <!-- /.box-body -->

                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary" name="btnAdd">Save</button>
                    </div>

                </form>

            </div><!-- /.box -->
        </div>
    </div>
</section>

<div class="separator"> </div>

<script>
    $('#specialities_ids').select2({
        width: 'element',
        placeholder: 'type in name to search',

    });
</script>


<!--code for page clear-->
<?php $db->disconnect(); ?>
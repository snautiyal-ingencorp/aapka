<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;
?>
<?php

if (isset($_GET['id'])) {
    $ID = $db->escapeString($_GET['id']);
} else {
    // $ID = "";
    return false;
    exit(0);
}

if (isset($_GET['lab_id'])) {
    $labId = $db->escapeString($_GET['lab_id']);
} else {
    return false;
    exit(0);
}

if (isset($_POST['btnEdit'])) {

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
             $sql_query = "UPDATE lab_tests SET test_id='$test',mrp='$mrp',price='$price',rgramin_price='$rgramin_price',umitra_price='$umitra_price' WHERE id =  $ID";
			 $db->sql($sql_query);
             $update_result = $db->getResult();
			if (!empty($update_result)) {
				$update_result = 0;
			} else {
				$update_result = 1;
			}

			// check update result
			if ($update_result == 1) {
				$error['update_lab_test'] = " <section class='content-header'><span class='label label-success'>Lab Test updated Successfully</span></section>";
			} else {
				$error['update_lab_test'] = " <span class='label label-danger'>Failed update lab test</span>";
			}
		}
	} 


// create array variable to store previous data
$data = array();

$sql_query = "SELECT * FROM lab_tests WHERE id =" . $ID;
$db->sql($sql_query);
$res = $db->getResult();

$sql_query = "SELECT * FROM labs WHERE id =" . $labId;
$db->sql($sql_query);
$ress = $db->getResult();

if (isset($_POST['btnCancel'])) { ?>
	<script>
		window.location.href = "<?php echo 'edit-lab.php?id='.$labId; ?>";
	</script>
<?php } ?>
<section class="content-header">
	<h1>
		Edit Lab<small><a href="<?php echo 'edit-lab.php?id='.$labId; ?>"><i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Labs</a></small></h1>
	<small><?php echo isset($error['update_lab_test']) ? $error['update_lab_test'] : ''; ?></small>
	<ol class="breadcrumb">
		<li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
	</ol>
</section>
<section class="content">
	<!-- Main row -->

	<div class="row">
		<div class="col-md-4">
		
			<!-- general form elements -->
			<div class="box box-primary">
			    
				<div class="box-header with-border">
				</div><!-- /.box-header -->
				<!-- form start -->
				<form id="edit_lab_form" method="post" enctype="multipart/form-data">
					<div class="box-body">
					<input type="hidden" id="old_image" name="old_image"  value="<?= $res[0]['image']; ?>">
					    <div class="col-md-6" style="margin-top:5px;">
                            <label for="exampleInputEmail1">Lab Name</label>
                            <input type="text" disabled value="<?php echo $ress[0]['name']; ?>" class="form-control" name="lab_name" />
                        </div>
						<div class='col-md-6' style="margin-top:5px;">
				          <label for="exampleInputEmail1">Test Name</label> <i class="text-danger asterik">*</i>
							<select id='test_name' name="test_name" class='form-control' required>
                            <option value="none">Select</option>
                                        <?php
                                        $testId=$res[0]['test_id'];
                                        $sql = "SELECT * FROM `tests` WHERE (id NOT IN (SELECT test_id FROM lab_tests WHERE lab_id=$labId) OR tests.id=$testId)";
                                        $db->sql($sql);

                                        $result = $db->getResult();
                                        foreach ($result as $value) {
                                        ?>
										 <option value='<?= $value['id'] ?>' <?= $value['id']==$res[0]['test_id'] ? 'selected="selected"' : '';?>><?= $value['name'] ?></option>
                                           
                                        <?php } ?>
                            </select>
				    </div>
				    
			                <div class="col-md-6" style="margin-top:5px;">
                                    <label for="exampleInputEmail1">MRP</label> <i class="text-danger asterik">*</i><?php echo isset($error['mrp']) ? $error['mrp'] : ''; ?>
                                    <input type="text" class="form-control" name="mrp" value="<?php echo $res[0]['mrp']; ?>" required />
                                </div>
                                
                                <div class="col-md-6" style="margin-top:5px;">
                                    <label for="exampleInputEmail1">Price</label> <i class="text-danger asterik">*</i><?php echo isset($error['price']) ? $error['price'] : ''; ?>
                                    <input type="text" class="form-control" name="price" value="<?php echo $res[0]['price']; ?>" required />
                                </div>
                                
                                <div class="col-md-6" style="margin-top:5px;">
                                    <label for="exampleInputEmail1">Rural Gramin Price</label> <i class="text-danger asterik">*</i><?php echo isset($error['rgramin_price']) ? $error['rgramin_price'] : ''; ?>
                                    <input type="text" class="form-control" name="rgramin_price" value="<?php echo $res[0]['rgramin_price']; ?>" required />
                                </div>
                                
                                <div class="col-md-6" style="margin-top:5px;">
                                    <label for="exampleInputEmail1">Urban Mitra Price</label> <i class="text-danger asterik">*</i><?php echo isset($error['umitra_price']) ? $error['umitra_price'] : ''; ?>
                                    <input type="text" class="form-control" name="umitra_price" value="<?php echo $res[0]['umitra_price']; ?>" required />
                                </div>
						
					</div><!-- /.box-body -->

					<div class="box-footer">
						<button type="submit" class="btn btn-primary" name="btnEdit">Update</button>
					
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
<?php $db->disconnect(); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.min.js"></script>

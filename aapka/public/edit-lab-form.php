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
if (isset($_POST['btnEdit'])) {

		$name = $db->escapeString(($_POST['name']));
        $address = $db->escapeString(($_POST['address']));
        $mobile = $db->escapeString(($_POST['mobile']));
		$error = array();

		$pincode_type = (isset($_POST['product_pincodes']) && $_POST['product_pincodes'] != '') ? $db->escapeString($fn->xss_clean($_POST['product_pincodes'])) : "";
			if ($pincode_type == "all") {
				$pincode_ids = NULL;
			} else {
				if (empty($_POST['pincode_ids_exc'])) {
					$error['pincode_ids_exc'] = "<label class='alert alert-danger'>Select pincodes!.</label>";
				} else {
					$pincode_ids = $fn->xss_clean_array($_POST['pincode_ids_exc']);
					$pincode_ids = implode(",", $pincode_ids);
				}
			}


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
			if ($_FILES['lab_image']['size'] != 0 && $_FILES['lab_image']['error'] == 0 && !empty($_FILES['lab_image'])) {
				//image isn't empty and update the image
				$old_image = $db->escapeString($_POST['old_image']);
				$extension = pathinfo($_FILES["lab_image"]["name"])['extension'];
		
				$result = $fn->validate_image($_FILES["lab_image"]);
				$target_path = 'upload/labs/';
				
				$filename = microtime(true) . '.' . strtolower($extension);
				$full_path = $target_path . "" . $filename;
				if (!move_uploaded_file($_FILES["lab_image"]["tmp_name"], $full_path)) {
					echo '<p class="alert alert-danger">Can not upload image.</p>';
					return false;
					exit();
				}
				if (!empty($old_image)) {
					unlink($old_image);
				}
				$upload_image = 'upload/labs/' . $filename;
				$sql = "UPDATE labs SET `image`='" . $upload_image . "' WHERE `id`=" . $ID;
				$db->sql($sql);
			}
			
             $sql_query = "UPDATE labs SET name='$name' ,type= '$pincode_type',pincodes = '$pincode_ids' ,address='$address',mobile='$mobile' WHERE id =  $ID";
			 $db->sql($sql_query);
             $update_result = $db->getResult();
			if (!empty($update_result)) {
				$update_result = 0;
			} else {
				$update_result = 1;
			}

			// check update result
			if ($update_result == 1) {
				$error['update_lab'] = " <section class='content-header'><span class='label label-success'>Lab updated Successfully</span></section>";
			} else {
				$error['update_lab'] = " <span class='label label-danger'>Failed update lab</span>";
			}
		}
	} 


// create array variable to store previous data
$data = array();

$sql_query = "SELECT * FROM labs WHERE id =" . $ID;
$db->sql($sql_query);
$res = $db->getResult();

if (isset($_POST['btnCancel'])) { ?>
	<script>
		window.location.href = "labs.php";
	</script>
<?php } ?>
<section class="content-header">
	<h1>
		Edit Lab<small><a href='labs.php'><i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Labs</a></small></h1>
	<small><?php echo isset($error['update_lab']) ? $error['update_lab'] : ''; ?></small>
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
				<div class="col-md-12" style="margin-top:10px;margin-bottom:10px;">
                         <div class="row">
                            <div class="col-md-6 mb-3">
                                <a class="btn btn-primary" href="labtest-timeslots.php?lid=<?php echo $res[0]['id']; ?>&tid=<?php echo '-1'; ?>">Timeslots</a>
                            </div>
                            
                        </div>
                        
                        <!--<div  id="res"></div>-->
                    </div>
				<!-- form start -->
				<form id="edit_lab_form" method="post" enctype="multipart/form-data">
					<div class="box-body">
					<input type="hidden" id="old_image" name="old_image"  value="<?= $res[0]['image']; ?>">
						<div class="form-group">
							<label for="exampleInputEmail1">Lab Name</label><?php echo isset($error['name']) ? $error['name'] : ''; ?><i class="text-danger asterik">*</i>
							<input type="text" class="form-control" name="name" value="<?php echo $res[0]['name']; ?>">
						</div>
						
						<div class="form-group">
							<label for="exampleInputEmail1">Lab Address</label><?php echo isset($error['address']) ? $error['address'] : ''; ?><i class="text-danger asterik">*</i>
							<input type="text" class="form-control" name="address" value="<?php echo $res[0]['address']; ?>">
						</div>
						
						<div class="form-group">
							<label for="exampleInputEmail1">Mobile</label><?php echo isset($error['mobile']) ? $error['mobile'] : ''; ?><i class="text-danger asterik">*</i>
							<input type="text" class="form-control" name="mobile" value="<?php echo $res[0]['mobile']; ?>">
						</div>

						 
									<div class="form-group">
										<label for="product_pincodes">Delivery Places :</label><i class="text-danger asterik">*</i>
									    	<select name="product_pincodes" id="product_pincodes" class="form-control" required>
											<option value="">Select Option</option>
											<option value="included" <?= (!empty($res[0]['type']) && $res[0]['type'] == "included") ? 'selected' : ''; ?>>Pincode Included</option>
											<option value="excluded" <?= (!empty($res[0]['type']) && $res[0]['type'] == "excluded") ? 'selected' : ''; ?>>Pincode Excluded</option>
											<option value="list" <?= (!empty($res[0]['type']) && $res[0]['type'] == "list") ? 'selected' : ''; ?>>Includes List</option>
											<option value="all" <?= (!empty($res[0]['type']) && $res[0]['type'] == "all") ? 'selected' : ''; ?>>Includes All</option>
										</select>
										<br />
									

								
									<div class="form-group">
										<label for='pincode_ids_exc'>Selected Pincodes <small>( Ex : 100,205, 360 <comma separated>)</small></label>
										<select name='pincode_ids_exc[]' id='pincode_ids_exc' class='form-control' placeholder='Enter the pincode you want to allow delivery this product' multiple="multiple">
											<?php $sql = 'select id,pincode from `deliver_pincodes_lab` order by id desc';
											// echo $sql;
											$db->sql($sql);
											$result = $db->getResult();
											// print_r($result);
											// return false;
											if ($res[0]['pincodes'] != "") {
												$pincodes = explode(",", $res[0]['pincodes']);
												foreach ($result as $value) {
											?>
													<option value='<?= $value['id'] ?>' <?= (in_array($value['id'], $pincodes)) ? 'selected' : ''; ?>><?= $value['pincode']  ?></option>
												<?php }
											} else {
												foreach ($result as $value) { ?>
													<option value='<?= $value['id'] ?>'><?= $value['pincode']  ?></option>

											<?php }
											} ?>

										</select>
									</div>
								

                            </div>

						
					        <div class="row">
                                <div class="form-group col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputFile">Image</label><i class="text-danger asterik">*</i>
                                        
                                        <input type="file" accept="image/png,  image/jpeg" onchange="readURL(this);"  name="lab_image" id="lab_image">
                                        <p class="help-block"><img id="blah" src="<?php echo $res[0]['image']; ?>" style="max-width:100%" /></p>
                                    </div>
                                </div>
                            </div>
					</div><!-- /.box-body -->

					<div class="box-footer">
						<button type="submit" class="btn btn-primary" name="btnEdit">Update</button>
					
					</div>
				</form>
			</div><!-- /.box -->
		</div>
		
		
		<div class="col-md-8">
                <div class="box">
                    <section class="content-header">
                        <h1>Lab Tests</h1>
                            <ol class="breadcrumb">
                        <a class="btn btn-block btn-default" href="<?php echo 'add-lab-test.php?lab_id='.$ID; ?>"><i class="fa fa-plus-square"></i> Add New Test</a>
                        </ol>
                    </section>
                    <div  class="box-body table-responsive">
                    <table id='users_table' class="table table-hover" data-toggle="table" data-url="<?php echo 'api-firebase/get-bootstrap-table-data.php?table=lab-tests&lab_id='.$ID; ?>" data-page-list="[5, 10, 20, 50, 100, 200,500,1000]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
                            "fileName": "labs-list-<?= date('d-m-Y') ?>",
                            "ignoreColumn": ["operate"] 
                        }'>
                            <thead>
                                <tr>
                                    
                                    <th  data-field="id" data-sortable="true">ID</th>
                                    <th data-field="test_id" data-sortable="true">Test ID</th>
                                    <th data-field="name" data-sortable="true">Test Name</th>
                                    <th  data-field="mrp" data-sortable="true">MRP</th>
                                    <th  data-field="price" data-sortable="true">Rural Mitra Price</th>
                                    <th  data-field="rgramin_price" data-sortable="true">Rural Gramin Price</th>
                                    <th  data-field="umitra_price" data-sortable="true">Urban Mitra Price</th>
                                    <th  data-field="created_date" data-sortable="true">Created Date</th>
                                    <th  data-field="operate" data-events="actionEvents">Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
	</div>
</section>

<div class="separator"> </div>
<script>
    $('#seller_id').on('change', function() {
        $('#products_table').bootstrapTable('refresh');
    });
    $('#community').on('change', function() {
        $('#users_table').bootstrapTable('refresh');
    });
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
        
        function delete_lab_test(id,lab_id){
        var ask=confirm("Are you sure want to delete lab test?")
        if(ask){
            window.location="delete-lab-test.php?id="+id+"&lab_id="+lab_id;
        }
    }
    
    function queryParams(p) {
        return {
            "category_id": $('#category_id').val(),
            "seller_id": $('#seller_id').val(),
            "community": $('#community').val(),
            limit: p.limit,
            sort: p.sort,
            order: p.order,
            offset: p.offset,
            search: p.search
        };
    }
</script>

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

<?php $db->disconnect(); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.min.js"></script>

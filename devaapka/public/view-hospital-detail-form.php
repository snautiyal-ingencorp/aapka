<?php
include_once('includes/functions.php');
date_default_timezone_set('Asia/Kolkata');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;
// session_start();
$hospital_id = $_GET['id'];
$sql = "SELECT * FROM hospitals WHERE id = $hospital_id";
$db->sql($sql);
$res = $db->getResult();



function addZero($num){
    $count=6-strlen($num);
    
    $zeros="";
    for($i=0;$i<$count;$i++){
        $zeros.="0";
    }
    
    return $zeros.$num;
}

?>
<section class="content-header">
    <h1>View Hospital /<small><a href="hospitals.php"><i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Hospitals</a></small></h1>
    <?php echo isset($error['add_menu']) ? $error['add_menu'] : ''; ?>
    <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
    </ol>

</section>
<section class="content">
    
    <div class="container">
        
<div class="row">
            <div class="col-md-4">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Hospital Detail</h3>
                    </div><!-- /.box-header -->
                    
                    <div class="col-md-12" style="margin-top:10px;margin-bottom:10px;">
                         <div class="row">
                            <div class="col-md-6 mb-3">
                                <a class="btn btn-primary" href="hospital-doctors.php?hid=<?php echo $hospital_id; ?>">Doctors</a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a class="btn btn-primary" href="hospital-packages.php?hid=<?php echo $hospital_id; ?>">Packages</a>
                            </div>
                            <div class="col-md-6 mb-3" style="margin-top:10px;">
                                <a class="btn btn-primary" href="hospital-doctor-bookings.php?hid=<?php echo $hospital_id; ?>">Doctor Appointments</a>
                            </div>
                            <div class="col-md-6 mb-3"  style="margin-top:10px;">
                                <a class="btn btn-primary" href="hospital-package-bookings.php?hid=<?php echo $hospital_id; ?>">Package Bookings</a>
                            </div>
                        </div>
                        
                        <!--<div  id="res"></div>-->
                    </div>
                    <div class="box-body">
                    <table class="table table-bordered">
                            <tr>
                                <th style="width: 200px">ID</th>
                                <td><?php echo 'HOS'.addZero($res[0]['id']); ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Username</th>
                                <td><?php echo $res[0]['username'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Password</th>
                                <td><?php echo $res[0]['password'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Hospital Name</th>
                                <td><?php echo $res[0]['hospital_name'] ?></td>
                            </tr>
                           
                            <tr>
                                <th style="width: 200px">Hospital Address</th>
                                <td><?php echo '<a href="https://www.google.com/maps?q=' . $res[0]['lat'] . ',' . $res[0]['lng'] . '" target="_blank">'; ?> <?php echo $res[0]['hospital_address']; ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Hospital Description</th>
                                <td><?php echo $res[0]['about_hospital'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Image</th>
                                <td><?php if($res[0]['image']!=""){ echo "<a data-lightbox='category' href='" . $res[0]['image'] . "' data-caption='" . $res[0]['image'] . "'><img src='" . $res[0]['image'] . "' title='" . $res[0]['image'] . "' height='50' /></a>"; }else{ echo 'No Image'; } ?></td>
                            </tr>
                           
                            <tr>
                                <th style="width: 200px">Status</th>
                                <td>
                                    <?php 
                                    if($res[0]['is_active']==1){ ?>
                                    <p class="text text-success">Active</p>
                                    <?php
                                    }
                                    else if($res[0]['is_active']==1){?>
                                    <p class="text text-info">Inactive</p>
                                    <?php
                                    }
                                    ?>

                                </td>
                            </tr>
                         </table>
    
                    </div><!-- /.box-body -->
                    <?php
                    $hospital_id = $_GET['id'];

                    if (isset($_POST['btnUpdate'])) {
                        
                        $is_active = $db->escapeString($_POST['is_active']);    
                        

                            $sql = "UPDATE hospitals SET is_active= '$is_active' WHERE id = '" . $hospital_id . "'";
                            
                            $db->sql($sql);
                            $order_result = $db->getResult();
                            if (!empty($order_result)) {
                                $order_result = 0;
                            } else {
                                $order_result = 1;
                            }
                            if ($order_result == 1 ) {
                                $error['add_menu'] = "<section class='content-header'>
                                                                    <span id='success' class='label label-success'>Updated Successfully</span>
                                                                    
                                                                     </section>";
                            } else {
                                $error['add_menu'] = " <span class='label label-danger'>Failed</span>";
                            }
                    }
                    $sql_query = "SELECT is_active FROM hospitals WHERE id = '" . $hospital_id . "'";
                    $db->sql($sql_query);
                    
                    $res = $db->getResult();
                    

                    ?>
                    <section class="content-header">
                        <?php echo isset($error['add_menu']) ? $error['add_menu'] : ''; ?>
                    </section>
                <form id='add_product_form' method="post" enctype="multipart/form-data">
                
                    
                    <div class="box-body">
                        <div class="col-md-6">
                            <div class="form-group" >
                                <label for="exampleInputEmail1">Status</label><i class="text-danger asterik">*</i><?php echo isset($error['is_active']) ? $error['is_active'] : ''; ?>
                                <select name="is_active" class="form-control" required>
                                <option value="1" <?php if ($res[0]['is_active'] == "1") {echo "selected";} ?>>Active</option>
                                <option value="0" <?php if ($res[0]['is_active'] == "0") {echo "selected";} ?>>Inactive</option>                                                                       
                                </select>
                            </div>
                       </div>
                       <div class="col-md-6">
                        <div class="form-group" >
                           <input type="submit" class="btn-primary btn" value="Update" name="btnUpdate" />
                           </div>
                       </div>
                    </div>
                </form>
            </div><!--box--->

            </div>
            
            <div class="col-md-8">
                <div class="container mt-4 col-md-12">
                <!-- Nav Tabs -->
                <ul class="nav nav-tabs">
                    <li class="active"><a href="#facilities-tab" data-toggle="tab">Facilities</a></li>
                    <li><a href="#features-tab" data-toggle="tab">Features</a></li>
                    <li><a href="#speciality-tab" data-toggle="tab">Speciality</a></li>
                    <li><a href="#insurances-tab" data-toggle="tab">Insurances</a></li>
                    <li><a href="#beds-tab" data-toggle="tab">Beds</a></li>
                    <li><a href="#images-tab" data-toggle="tab">Images</a></li>
                    <li><a href="#reviews-tab" data-toggle="tab">Reviews</a></li>
                    
                </ul>
            
                <!-- Tab Content -->
                <div class="tab-content" style="margin-top:20px;">
                    <div class="tab-pane fade in active" id="facilities-tab">
                            <div class="box">
                                <div class="box-header with-border" style="display: flex; align-items: center; justify-content: space-between;">
                                    <h3 class="box-title">Facilities</h3>
                                    <a class="btn btn-default" href="add-hospital-facility.php?hid=<?php echo $hospital_id; ?>">
                                        <i class="fa fa-plus-square"></i> Add New Facility
                                    </a>
                                </div>


                                
                                <div class="box-body">
                                    
                                <table id='users_table' class="table table-hover" data-toggle="table" data-url="<?php echo 'api-firebase/get-bootstrap-table-data.php?table=hospital-facilities&id='.$hospital_id; ?>" data-page-list="[5, 10, 20, 50, 100, 200]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
                                        "fileName": "hospital-facilities-list-<?= date('d-m-Y') ?>",
                                        "ignoreColumn": ["operate"] 
                                    }'>
                                        <thead>
                                            <tr>
                                                <th  data-field="id" data-sortable="true">ID</th>
                                                <th  data-field="title" data-sortable="true">Facility Name</th>
                                        <th data-field="operate">Action</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div><!-- /.box-body -->
                               
                        </div>
                    </div>
                    
                    
                    <div class="tab-pane fade" id="features-tab">
                        <div class="box">
                                <div class="box-header with-border" style="display: flex; align-items: center; justify-content: space-between;">
                                    <h3 class="box-title">Features</h3>
                                    <a class="btn btn-default" href="add-hospital-feature.php?hid=<?php echo $hospital_id; ?>">
                                        <i class="fa fa-plus-square"></i> Add New Feature
                                    </a>
                                </div>
                                <div class="box-body">
                                <table id='users_table' class="table table-hover" data-toggle="table" data-url="<?php echo 'api-firebase/get-bootstrap-table-data.php?table=hospital-features&id='.$hospital_id; ?>" data-page-list="[5, 10, 20, 50, 100, 200]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
                                        "fileName": "hospital-features-list-<?= date('d-m-Y') ?>",
                                        "ignoreColumn": ["operate"] 
                                    }'>
                                        <thead>
                                            <tr>
                                                <th  data-field="id" data-sortable="true">ID</th>
                                                <th  data-field="title" data-sortable="true">Feature Name</th>
                                                <th  data-field="icon" data-sortable="true">Feature Icon</th>
                                        <th data-field="operate">Action</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div><!-- /.box-body -->
                               
                        </div>
                    </div>
                    
                    
                    <div class="tab-pane fade" id="speciality-tab">
                        <div class="box">
                                <div class="box-header with-border" style="display: flex; align-items: center; justify-content: space-between;">
                                    <h3 class="box-title">Specialities</h3>
                                    <a class="btn btn-default" href="add-hospital-speciality.php?hid=<?php echo $hospital_id; ?>">
                                        <i class="fa fa-plus-square"></i> Add New Speciality
                                    </a>
                                </div>
                                <div class="box-body">
                                <table id='users_table' class="table table-hover" data-toggle="table" data-url="<?php echo 'api-firebase/get-bootstrap-table-data.php?table=hospital-specialities&id='.$hospital_id; ?>" data-page-list="[5, 10, 20, 50, 100, 200]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
                                        "fileName": "hospital-specialities-list-<?= date('d-m-Y') ?>",
                                        "ignoreColumn": ["operate"] 
                                    }'>
                                        <thead>
                                            <tr>
                                                <th  data-field="id" data-sortable="true">ID</th>
                                                <th  data-field="title" data-sortable="true">Speciality Name</th>
                                        <th data-field="operate">Action</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div><!-- /.box-body -->
                               
                        </div>
                    </div>
                    
                    
                    <div class="tab-pane fade" id="insurances-tab">
                        <div class="box">
                                <div class="box-header with-border" style="display: flex; align-items: center; justify-content: space-between;">
                                    <h3 class="box-title">Insurances</h3>
                                    <a class="btn btn-default" href="add-hospital-insurance.php?hid=<?php echo $hospital_id; ?>">
                                        <i class="fa fa-plus-square"></i> Add New Insurance
                                    </a>
                                </div>
                                <div class="box-body">
                                <table id='users_table' class="table table-hover" data-toggle="table" data-url="<?php echo 'api-firebase/get-bootstrap-table-data.php?table=hospital-insurances&id='.$hospital_id; ?>" data-page-list="[5, 10, 20, 50, 100, 200]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
                                        "fileName": "hospital-insurances-list-<?= date('d-m-Y') ?>",
                                        "ignoreColumn": ["operate"] 
                                    }'>
                                        <thead>
                                            <tr>
                                                <th  data-field="id" data-sortable="true">ID</th>
                                                <th  data-field="title" data-sortable="true">Insurance Name</th>
                                                <th  data-field="image" data-sortable="true">Insurance Image</th>
                                        <th data-field="operate">Action</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div><!-- /.box-body -->
                               
                        </div>
                    </div>
                    
                    <div class="tab-pane fade" id="beds-tab">
                        <div class="box">
                                <div class="box-header with-border" style="display: flex; align-items: center; justify-content: space-between;">
                                    <h3 class="box-title">Beds</h3>
                                    <a class="btn btn-default" href="add-hospital-bed.php?hid=<?php echo $hospital_id; ?>">
                                        <i class="fa fa-plus-square"></i> Add New Bed
                                    </a>
                                </div>
                                <div class="box-body">
                                <table id='users_table' class="table table-hover" data-toggle="table" data-url="<?php echo 'api-firebase/get-bootstrap-table-data.php?table=hospital-beds&id='.$hospital_id; ?>" data-page-list="[5, 10, 20, 50, 100, 200]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
                                        "fileName": "hospital-beds-list-<?= date('d-m-Y') ?>",
                                        "ignoreColumn": ["operate"] 
                                    }'>
                                        <thead>
                                            <tr>
                                                <th  data-field="id" data-sortable="true">ID</th>
                                                <th  data-field="name" data-sortable="true">Bed Name</th>
                                                <th  data-field="total_room" data-sortable="true">Total Room</th>
                                                <th  data-field="available_room" data-sortable="true">Available Room</th>
                                                <th  data-field="charge_per_day" data-sortable="true">Charge Per Day</th>
                                        <th data-field="operate">Action</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div><!-- /.box-body -->
                               
                        </div>
                    </div>
                    
                    <div class="tab-pane fade" id="images-tab">
                        <div class="box">
                                <div class="box-header with-border" style="display: flex; align-items: center; justify-content: space-between;">
                                    <h3 class="box-title">Images</h3>
                                    <a class="btn btn-default" href="add-hospital-image.php?hid=<?php echo $hospital_id; ?>">
                                        <i class="fa fa-plus-square"></i> Add New Image
                                    </a>
                                </div>
                                <div class="box-body">
                                <table id='users_table' class="table table-hover" data-toggle="table" data-url="<?php echo 'api-firebase/get-bootstrap-table-data.php?table=hospital-images&id='.$hospital_id; ?>" data-page-list="[5, 10, 20, 50, 100, 200]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
                                        "fileName": "hospital-images-list-<?= date('d-m-Y') ?>",
                                        "ignoreColumn": ["operate"] 
                                    }'>
                                        <thead>
                                            <tr>
                                                <th  data-field="id" data-sortable="true">ID</th>
                                                <th  data-field="image" data-sortable="true">Image</th>
                                                <th  data-field="location" data-sortable="true">Location</th>
                                        <th data-field="operate">Action</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div><!-- /.box-body -->
                               
                        </div>
                    </div>
                    
                    <div class="tab-pane fade" id="reviews-tab">
                        <div class="box">
                                <div class="box-header with-border">
                                    <h3 class="box-title">Reviews</h3>
                                </div><!-- /.box-header -->
                                <div class="box-body">
                                <table id='users_table' class="table table-hover" data-toggle="table" data-url="<?php echo 'api-firebase/get-bootstrap-table-data.php?table=hospital-reviews&id='.$hospital_id; ?>" data-page-list="[5, 10, 20, 50, 100, 200]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
                                        "fileName": "hospital-reviews-list-<?= date('d-m-Y') ?>",
                                        "ignoreColumn": ["operate"] 
                                    }'>
                                        <thead>
                                            <tr>
                                                <th  data-field="id" data-sortable="true">ID</th>
                                                <th  data-field="user_name" data-sortable="true">User Name</th>
                                                <th  data-field="rating" data-sortable="true">Rating</th>
                                                <th  data-field="review" data-sortable="true">Review</th>
                                                <th  data-field="review_type" data-sortable="true">Review Type</th>
                                                
                                        <th data-field="operate">Action</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div><!-- /.box-body -->
                               
                        </div>
                    </div>
                </div>
            </div>

            </div>
            
        </div>
        </div>
</section>
<div class="separator"> </div>

<script>

    document.addEventListener('DOMContentLoaded', function () {
        // Get the saved tab from localStorage or sessionStorage
        const savedTab = localStorage.getItem('selectedTab');

        // Find all tab links
        const tabLinks = document.querySelectorAll('.nav-tabs a');

        // If a saved tab exists, make it active; otherwise, select the first tab
        if (savedTab) {
            const activeTab = document.querySelector(`.nav-tabs a[href="${savedTab}"]`);
            if (activeTab) {
                activeTab.click(); // Simulate a click on the saved tab
            } else {
                tabLinks[0].click(); // Fallback to the first tab if saved tab is invalid
            }
        } else {
            tabLinks[0].click(); // Select the first tab by default
        }

        // Add event listener to track tab changes
        tabLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                // Save the currently selected tab in localStorage
                const selectedTab = this.getAttribute('href');
                localStorage.setItem('selectedTab', selectedTab);
            });
        });
    });
</script>

<script>
    if ($("#success").text() == "Updated Successfully")
    {
        // setTimeout(showpanel, 1000);
        
    }
    function showpanel() {     
        window.location.replace("view-hospital-detail.php?id=<?php echo $hospital_id; ?>");
 }
 
    function delete_facility(id,hid){
        var ask=confirm("Are you sure want to delete Facility?")
        if(ask){
            window.location="delete-hospital-facility.php?id="+id+"&hid="+hid;
        }
    }
    
    function delete_feature(id,hid){
        var ask=confirm("Are you sure want to delete Feature?")
        if(ask){
            window.location="delete-hospital-feature.php?id="+id+"&hid="+hid;
        }
    }
    
    function delete_speciality(id,hid){
        var ask=confirm("Are you sure want to delete Speciality?")
        if(ask){
            window.location="delete-hospital-speciality.php?id="+id+"&hid="+hid;
        }
    }
    
    function delete_insurance(id,hid){
        var ask=confirm("Are you sure want to delete Insurance?")
        if(ask){
            window.location="delete-hospital-insurance.php?id="+id+"&hid="+hid;
        }
    }
 
    function delete_bed(id,hid){
        var ask=confirm("Are you sure want to delete Bed?")
        if(ask){
            window.location="delete-hospital-bed.php?id="+id+"&hid="+hid;
        }
    }
    
    function delete_image(id,hid){
        var ask=confirm("Are you sure want to delete Image?")
        if(ask){
            window.location="delete-hospital-image.php?id="+id+"&hid="+hid;
        }
    }
    function delete_review(id,hid){
        var ask=confirm("Are you sure want to delete Review?")
        if(ask){
            window.location="delete-hospital-review.php?id="+id+"&hid="+hid;
        }
    }
</script>

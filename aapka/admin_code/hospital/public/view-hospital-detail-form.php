<?php
include_once('../includes/functions.php');
date_default_timezone_set('Asia/Kolkata');
$function = new functions;
include_once('../includes/custom-functions.php');
$fn = new custom_functions;
// session_start();
$hospital_id = $_SESSION['hospital_id'];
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
    <h1>Hospital Detail</h1>
    <?php echo isset($error['add_menu']) ? $error['add_menu'] : ''; ?>
    <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
    </ol>

</section>
<section class="content">
    
    <div class="container">
        
<div class="row">
            <div class="col-md-6">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Hospital Detail</h3>
                    </div><!-- /.box-header -->
                    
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
                    $hospital_id = $_SESSION['hospital_id'];

                    if (isset($_POST['btnUpdate'])) {
                        ?>
                        <script>
                            window.location="edit-hospital.php?id=<?php echo $hospital_id; ?>";
                        </script>
                        <?php
                    }
                    

                    ?>
                    <section class="content-header">
                        <?php echo isset($error['add_menu']) ? $error['add_menu'] : ''; ?>
                    </section>
                <form id='add_product_form' method="post" enctype="multipart/form-data">
                
                    
                    <div class="box-body">
                       <div class="col-md-6">
                        <div class="form-group" >
                           <input type="submit" class="btn-primary btn" value="Edit" name="btnUpdate" />
                           </div>
                       </div>
                    </div>
                </form>
            </div><!--box--->

            </div>
            
            <div class="col-md-6">
                <div class="container mt-4 col-md-12">
                <!-- Nav Tabs -->
                <ul class="nav nav-tabs">
                    <li><a href="#images-tab" data-toggle="tab">Images</a></li>
                </ul>
            
                <!-- Tab Content -->
                <div class="tab-content" style="margin-top:20px;">
                    <div class="tab-pane fade" id="images-tab">
                        <div class="box">
                                <div class="box-header with-border" style="display: flex; align-items: center; justify-content: space-between;">
                                    <h3 class="box-title">Images</h3>
                                    <a class="btn btn-default" href="add-hospital-image.php?hid=<?php echo $hospital_id; ?>">
                                        <i class="fa fa-plus-square"></i> Add New Image
                                    </a>
                                </div>
                                <div class="box-body">
                                <table id='users_table' class="table table-hover" data-toggle="table" data-url="<?php echo 'get-bootstrap-table-data.php?table=hospital-images&id='.$hospital_id; ?>" data-page-list="[5, 10, 20, 50, 100, 200]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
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
 
    
    function delete_image(id,hid){
        var ask=confirm("Are you sure want to delete Image?")
        if(ask){
            window.location="delete-hospital-image.php?id="+id+"&hid="+hid;
        }
    }
</script>

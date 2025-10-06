<section class="content-header">
    <h1>
        Test Bookings /
        <small><a href="home.php"><i class="fa fa-home"></i> Home</a></small>
</h1>

<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;

?>

<?php
if (isset($_POST['btnAdd'])) {


        $report_id = $db->escapeString($_POST['report_id']);
        
        // get image info
        $menu_image = $db->escapeString($_FILES['report_file']['name']);
        $image_error = $db->escapeString($_FILES['report_file']['error']);
        $image_type = $db->escapeString($_FILES['report_file']['type']);

        // create array variable to handle error
        $error = array();
            // common image file extensions
        // get image file extension
        error_reporting(E_ERROR | E_PARSE);
        $extension = end(explode(".", $_FILES["report_file"]["name"]));

      

        if ($report_id!='') {
            $result = $fn->validate_image($_FILES["report_file"]);
                // create random image file name
                $string = '0123456789';
                $file = preg_replace("/\s+/", "_", $_FILES['report_file']['name']);
                $menu_image = $function->get_random_string($string, 4) . "-" . date("Y-m-d") . "." . $extension;
        
                // upload new image
                $upload = move_uploaded_file($_FILES['report_file']['tmp_name'], 'upload/reports/' . $menu_image);
        
                // insert new data to menu table
                $upload_image = 'upload/reports/' . $menu_image;

            
           
            $sql_query = "UPDATE test_bookings SET report_file='$upload_image', status='Report Generated' WHERE id=$report_id";
            $db->sql($sql_query);
            $result = $db->getResult();
            if (!empty($result)) {
                $result = 0;
            } else {
                $result = 1;
            }

            if ($result == 1) {
                $error['add_category'] = " <section class='content-header'><span class='label label-success'>Category Added Successfully</span></section>";
            } else {
                $error['add_category'] = " <span class='label label-danger'>Failed add category</span>";
            }
            }
        }
?>
    
</section>
    <!-- Main content -->
    <section class="content">
        <!-- Main row -->
        <div class="row">
            <!-- Left col -->
            <div class="col-xs-12">
                <div class="box">
                    
                    <form hidden name="add_report" method="post" enctype="multipart/form-data">
                        <input type="text" name="report_id" id="report_id" required/>
                        <input type="file" name="report_file"  id="report_file" required/>
                        <button type="submit" id="btnUpload" class="btn btn-primary" name="btnAdd">Add</button>
                    </form>


                    <!-- /.box-header -->
                    <div class="box-body table-responsive">
                        <table id='users_table' class="table table-hover" data-toggle="table" data-url="api-firebase/get-bootstrap-table-data.php?table=test-bookings" data-page-list="[5, 10, 20, 50, 100, 200,500,1000]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
                            "fileName": "test-bookings-list-<?= date('d-m-Y') ?>",
                            "ignoreColumn": ["operate"] 
                        }'>
                            <thead>
                                <tr>
                                    <th data-field="id" data-sortable="true">ID</th>
                                    <th data-field="user_id" data-sortable="true">User ID</th>
                                    <th data-field="lab_id" data-sortable="true">Lab ID</th>
                                    <th data-field="lab_name" data-sortable="true">Lab Name</th>
                                    <th data-field="test_id" data-sortable="true">Test ID</th>
                                    <th data-field="test_name" data-sortable="true">Test Name</th>
                                    <th data-field="name" data-sortable="true">Name</th>
                                    <th data-field="age" data-sortable="true">Age</th>
                                    <th data-field="address" data-sortable="true">Address</th>
                                    <th data-field="mobile" data-sortable="true">Mobile</th>
                                    <th data-field="scheduled_date" data-sortable="true">Scheduled Date</th>
                                    <th data-field="start_time" data-sortable="true">Start Time</th>
                                    <th data-field="end_time" data-sortable="true">End Time</th>
                                     <th data-field="file_link" data-sortable="true">File</th>
                                    <th data-field="total_price" data-sortable="true">Total Price</th>
                                    <th data-field="discount" data-sortable="true">Discount</th>
                                    <th data-field="grand_total" data-sortable="true">Grand Total</th>
                                    <th data-field="status">Status</th>
                                    <th data-field="created_date">Created Date</th>
                                    <th  data-field="operate" data-events="actionEvents">Action</th>   
                    
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.box -->
            </div>
            <div class="separator"> </div>
        </div>
        <!-- /.row (main row) -->
    </section>

    <?php
    
    if(isset($_GET['oid'])&&isset($_GET['status'])){
        $oid=$_GET['oid'];
        $status=$_GET['status'];

        $newStatus="Report Generated";
        if($status=='Booked'){
            $newStatus="Sample Collected";
        }else if($status=='Sample Collected'){
            $newStatus="Report Generated";
        }

        $sql_query = "UPDATE test_bookings SET status='$newStatus' WHERE id =  $oid";
        $db->sql($sql_query);
            $update_result = $db->getResult();
        if (!empty($update_result)) {
            $update_result = 0;
        } else {
            $update_result = 1;
        }

        if ($update_result == 1) { ?>
            <script>
                window.location.replace("testbookings.php");
            </script>
       <?php } else { ?>
            <script>
            alert("Failed to change status");
            </script>
        <?php }
    }
    
    ?>


<script>

    $('#seller_id').on('change', function() {
        $('#products_table').bootstrapTable('refresh');
    });
    $('#community').on('change', function() {
        $('#users_table').bootstrapTable('refresh');
    });
    
    var isPageLoaded=false;

    $(document).ready(function () {
        var current_page=localStorage.getItem("testbooking_page");
        
        $("#users_table").on("load-success.bs.table", function () {
            if(!isPageLoaded){
                isPageLoaded=true;
                $('#users_table').bootstrapTable('selectPage',current_page);
            }

        });
        
        $("#users_table").on("page-change.bs.table", function () {
            
            var current_page = $('#users_table').bootstrapTable('getOptions').pageNumber;
        
            localStorage.setItem("testbooking_page",current_page);
        });
    });
    
    
    $("#report_file").change(function(){
        if (this.files && this.files[0]) {
            $('#btnUpload').trigger('click');
        }
    });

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


    function delete_testbooking(id){
        var ask=confirm("Are you sure want to delete test booking?")
        if(ask){
            window.location="delete-testbooking.php?id="+id;
        }
    }
    
    function upload_report(id){
        $('#report_id').val(id);
        $('#report_file').trigger('click');
    }

</script>


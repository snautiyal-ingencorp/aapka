
<section class="content-header">
    <h1>Complaints /<small><a href="home.php"><i class="fa fa-home"></i> Home</a></small></h1>
  
</section>

    <!-- Main content -->
    <section class="content">
        <!-- Main row -->
        <div class="row">
            <!-- Left col -->
            <div class="col-xs-12">
                <div class="box">
                    
                    <div  class="box-body table-responsive">
                    <table id='users_table' class="table table-hover" data-toggle="table" data-url="api-firebase/get-bootstrap-table-data.php?table=complaints" data-page-list="[5, 10, 20, 50, 100, 200,500,1000]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="false" data-export-types='["txt","excel"]' data-export-options='{
                            "fileName": "students-list-<?= date('d-m-Y') ?>",
                            "ignoreColumn": ["operate"] 
                        }'>
                            <thead>
                                <tr>
                                    
                                    <th  data-field="id" data-sortable="true">ID</th>
                                    <th data-field="username" data-sortable="true">Username</th>
                                    <th  data-field="orderno" data-sortable="true">Order Number</th>
                                    <th  data-field="card" data-sortable="true">Health Card Number</th>
                                    <th  data-field="productname" data-sortable="true">Product Name</th>
                                    <th  data-field="customername" data-sortable="true">Customer Name</th>
                                    <th  data-field="customerphone" data-sortable="true">Customer Phone</th>
                                    <th  data-field="address" data-sortable="true">Address</th>
                                    <th  data-field="dateofpurchase" data-sortable="true">Date of Purchase</th>
                                    <th  data-field="complaintdetail" data-sortable="true">Complaint Details</th>
                                    <th  data-field="status" data-sortable="true">Status</th>
                                    <th  data-field="statusdate" data-sortable="true">Status Date</th>
                                    <th  data-field="date" data-sortable="true">Date Time</th>
                                    <th  data-field="operate" data-events="actionEvents">Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
            <div class="separator"> </div>
        </div>
    </section>

    <?php
    
    if(isset($_GET['oid'])&&isset($_GET['status'])){
        $oid=$_GET['oid'];
        $status=$_GET['status'];

        $newStatus="Resolved";
        if($status=='In Process'){
            $newStatus="Resolved";
        }

        $sql_query = "UPDATE complaints SET status='$newStatus' WHERE id =  $oid";
        $db->sql($sql_query);
            $update_result = $db->getResult();
        if (!empty($update_result)) {
            $update_result = 0;
        } else {
            $update_result = 1;
        }

        if ($update_result == 1) { ?>
            <script>
                window.location.replace("complaints.php");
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
        var current_page=localStorage.getItem("complaint_page");
        
        $("#users_table").on("load-success.bs.table", function () {
            if(!isPageLoaded){
                isPageLoaded=true;
                $('#users_table').bootstrapTable('selectPage',current_page);
            }

        });
        
        $("#users_table").on("page-change.bs.table", function () {
            
            var current_page = $('#users_table').bootstrapTable('getOptions').pageNumber;
        
            localStorage.setItem("complaint_page",current_page);
        });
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

    function delete_complaint(id){
        var ask=confirm("Are you sure want to delete complaint?")
        if(ask){
            window.location="delete-complaint.php?id="+id;
        }
    }
</script>
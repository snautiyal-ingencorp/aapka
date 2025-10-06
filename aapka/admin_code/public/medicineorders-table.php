<section class="content-header">
    <h1>
        Medicine Orders /
        <small><a href="home.php"><i class="fa fa-home"></i> Home</a></small>
</h1>
    
</section>
    <!-- Main content -->
    <section class="content">
        <!-- Main row -->
        <div class="row">
            <!-- Left col -->
            <div class="col-xs-12">
                <div class="box">

                    <!-- /.box-header -->
                    <div class="box-body table-responsive">
                        <table id='users_table' class="table table-hover" data-toggle="table" data-url="api-firebase/get-bootstrap-table-data.php?table=medicine-orders" data-page-list="[5, 10, 20, 50, 100, 200,500,1000]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
                            "fileName": "medicine-orders-<?= date('d-m-Y') ?>",
                            "ignoreColumn": ["operate"] 
                        }'>
                            <thead>
                                <tr>
                                    <th data-field="id" data-sortable="true">ID</th>
                                    <th data-field="order_date" data-sortable="true">Order Date</th>
                                    <th data-field="user_id" data-sortable="true">User ID</th>
                                    <th data-field="user_name" data-sortable="true">Name</th>
                                    <th data-field="address" data-sortable="true">Address</th>
                                    <th data-field="mobile" data-sortable="true">Mobile</th>
                                    <th data-field="medicine" data-sortable="true">Medicine</th>
                                    <th data-field="file_link" data-sortable="true">File</th>
                                    <th data-field="status" data-sortable="true">Status</th>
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

        $newStatus="Ordered";
        if($status=='Ordered'){
            $newStatus="Delivered";
        }

        $sql_query = "UPDATE medicine_orders SET status='$newStatus' WHERE id =  $oid";
        $db->sql($sql_query);
            $update_result = $db->getResult();
        if (!empty($update_result)) {
            $update_result = 0;
        } else {
            $update_result = 1;
        }

        if ($update_result == 1) { ?>
            <script>
                window.location.replace("medicineorders.php");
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
        var current_page=localStorage.getItem("medicine_order_page");
        
        $("#users_table").on("load-success.bs.table", function () {
            if(!isPageLoaded){
                isPageLoaded=true;
                $('#users_table').bootstrapTable('selectPage',current_page);
            }

        });
        
        $("#users_table").on("page-change.bs.table", function () {
            
            var current_page = $('#users_table').bootstrapTable('getOptions').pageNumber;
        
            localStorage.setItem("medicine_order_page",current_page);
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


    function delete_medicine_order(id){
        var ask=confirm("Are you sure want to delete medicine order?")
        if(ask){
            window.location="delete-medicine-order.php?id="+id;
        }
    }

</script>


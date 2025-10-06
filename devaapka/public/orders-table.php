<section class="content-header">
    <h1>
        Orders /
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
                        <table id='users_table' class="table table-hover" data-toggle="table" data-url="api-firebase/get-bootstrap-table-data.php?table=orders" data-page-list="[5, 10, 20, 50, 100, 200,500,1000]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
                            "fileName": "orders-list-<?= date('d-m-Y') ?>",
                            "ignoreColumn": ["operate"] 
                        }'>
                            <thead>
                                <tr>
                                    <th data-field="id" data-sortable="true">ID</th>
                                    <th data-field="order_date" data-sortable="true">Order Date</th>
                                    <th data-field="user_name" data-sortable="true">Name</th>
                                    <th data-field="mobile" data-sortable="true">Mobile</th>
                                    <!--<th data-field="product_name" data-sortable="true">Product Name</th>-->
                                    <!--<th data-field="brand" data-sortable="true">Brand</th>-->
                                    <th data-field="total" data-sortable="true">Total</th>
                                    <th data-field="gst_total" data-sortable="true">GST Total</th>
                                    <th data-field="delivery_charge" data-sortable="true">Delivery Charge</th>
                                    <th data-field="discount" data-sortable="true">Discount</th>
                                    <th data-field="grand_total" data-sortable="true">Grand Total</th>
                                    <th data-field="method" data-sortable="true">Payment Method</th>
                                    <!--<th data-field="image">Image</th>-->
                                    <th data-field="status">Status</th>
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

        $newStatus=$status;
        if($status=='Ordered'||$status=='0'){
            $newStatus="Confirmed";
        }else if($status=='1' || $status=='Confirmed'){
            $newStatus="Completed";
        }

        $sql_query = "UPDATE orders SET status='$newStatus' WHERE id =  $oid";
        $db->sql($sql_query);
            $update_result = $db->getResult();
        if (!empty($update_result)) {
            $update_result = 0;
        } else {
            $update_result = 1;
        }

        if ($update_result == 1) { ?>
            <script>
                window.location.replace("orders.php");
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
        var current_page=localStorage.getItem("order_page");
        
        $("#users_table").on("load-success.bs.table", function () {
            if(!isPageLoaded){
                isPageLoaded=true;
                $('#users_table').bootstrapTable('selectPage',current_page);
            }

        });
        
        $("#users_table").on("page-change.bs.table", function () {
            
            var current_page = $('#users_table').bootstrapTable('getOptions').pageNumber;
        
            localStorage.setItem("order_page",current_page);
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


    function delete_order(id){
        var ask=confirm("Are you sure want to delete order?")
        if(ask){
            window.location="delete-order.php?id="+id;
        }
    }

</script>


<section class="content-header">
    <h1>
        Coupons /
        <small><a href="home.php"><i class="fa fa-home"></i> Home</a></small>
</h1>
<ol class="breadcrumb">
        <a class="btn btn-block btn-default" href="add-coupon.php"><i class="fa fa-plus-square"></i> Add New Coupon</a>
    </ol>
    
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
                        <table id='users_table' class="table table-hover" data-toggle="table" data-url="api-firebase/get-bootstrap-table-data.php?table=coupons" data-page-list="[5, 10, 20, 50, 100, 200]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc"  data-export-options='{
                            "fileName": "users-list-<?= date('d-m-Y') ?>",
                            "ignoreColumn": ["operate"] 
                        }'>
                            <thead>
                                <tr>
                                    <th data-field="id" data-sortable="true">ID</th>
                                    <th data-field="coupon_title" data-sortable="true">Coupon Title</th>
                                    <th data-field="coupon_description" data-sortable="true">Coupon Description</th>
                                    <th data-field="coupon_code" data-sortable="true">Coupon Code</th>
                                    <th data-field="amount" data-sortable="true">Amount</th>
                                    <th data-field="min_amount" data-sortable="true">Min Amount</th>
                                    <th data-field="type" data-sortable="true" >Type</th>
                                    <th data-field="expiry_date" data-sortable="true" >Expiry Date</th>
                                    <th data-field="operate">Action</th>
                    
                    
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
<script>
    $('#seller_id').on('change', function() {
        $('#products_table').bootstrapTable('refresh');
    });
    $('#community').on('change', function() {
        $('#users_table').bootstrapTable('refresh');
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
    function delete_coupon(id){
        var ask=confirm("Are you sure want to delete coupon?")
        if(ask){
            window.location="delete-coupon.php?id="+id;
        }
    }
</script>
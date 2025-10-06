
<section class="content-header">
    <h1>Appointments /<small><a href="home.php"><i class="fa fa-home"></i> Home</a></small></h1>
  
</section>

    <!-- Main content -->
    <section class="content">
        <!-- Main row -->
        <div class="row">
            <!-- Left col -->
            <div class="col-xs-12">
                <div class="box">
                    
                    <div  class="box-body table-responsive">
                    <table id='users_table' class="table table-hover" data-toggle="table" data-url="api-firebase/get-bootstrap-table-data.php?table=appointments" data-page-list="[5, 10, 20, 50, 100, 200,500,1000]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
                            "fileName": "appointments-<?= date('d-m-Y') ?>",
                            "ignoreColumn": ["operate"] 
                        }'>
                            <thead>
                                <tr>
                                    
                                    <th  data-field="id" data-sortable="true">ID</th>
                                    <th  data-field="doctor_id" data-sortable="true">Doctor Id</th>
                                    <th data-field="name" data-sortable="true">Name</th>
                                    <th  data-field="mobile" data-sortable="true">Mobile Number</th>
                                    <th  data-field="age" data-sortable="true"> Age</th>
                                    <th  data-field="disease" data-sortable="true">Disease</th>
                                    <th  data-field="place" data-sortable="true"> Place</th>
                                    <th  data-field="description" data-sortable="true">Description</th>
                                    <th  data-field="file_link" data-sortable="true">File</th>
                                    <th  data-field="appointment_date" data-sortable="true">Appointment Date</th>
                                    <th  data-field="appointment_time" data-sortable="true">Start Time</th>
                                    <th  data-field="end_time" data-sortable="true">End Time</th>
                                    <th  data-field="fee" data-sortable="true">Fee</th>
                                    <th  data-field="coupon_amount" data-sortable="true">Coupon Amount</th>
                                    <th  data-field="total" data-sortable="true">Total</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
            <div class="separator"> </div>
        </div>
    </section>

<script>
    $('#seller_id').on('change', function() {
        $('#products_table').bootstrapTable('refresh');
    });
    $('#community').on('change', function() {
        $('#users_table').bootstrapTable('refresh');
    });
    
    var isPageLoaded=false;

    $(document).ready(function () {
        var current_page=localStorage.getItem("appointment_page");
        
        $("#users_table").on("load-success.bs.table", function () {
            if(!isPageLoaded){
                isPageLoaded=true;
                $('#users_table').bootstrapTable('selectPage',current_page);
            }

        });
        
        $("#users_table").on("page-change.bs.table", function () {
            
            var current_page = $('#users_table').bootstrapTable('getOptions').pageNumber;
        
            localStorage.setItem("appointment_page",current_page);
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
</script>
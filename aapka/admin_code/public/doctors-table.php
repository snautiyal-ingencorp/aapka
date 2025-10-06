
<section class="content-header">
    <h1>Doctors /<small><a href="home.php"><i class="fa fa-home"></i> Home</a></small></h1>
    <ol class="breadcrumb">
        <a class="btn btn-block btn-default" href="add-doctor.php"><i class="fa fa-plus-square"></i> Add New Doctor</a>
    </ol>
</section>

    <!-- Main content -->
    <section class="content">
        <!-- Main row -->
        <div class="row">
            <!-- Left col -->
            <div class="col-xs-12">
                <div class="box">
                    
                    <div  class="box-body table-responsive">
                    <table id='users_table' class="table table-hover" data-toggle="table" data-url="api-firebase/get-bootstrap-table-data.php?table=doctors" data-page-list="[5, 10, 20, 50, 100, 200,500,1000]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
                            "fileName": "doctors-<?= date('d-m-Y') ?>",
                            "ignoreColumn": ["operate"] 
                        }'>
                            <thead>
                                <tr>
                                    
                                    <th  data-field="id" data-sortable="true">ID</th>
                                    <th data-field="name" data-sortable="true">Name</th>
                                    <th data-field="address" data-sortable="true">Address</th>
                                    <th data-field="mobile" data-sortable="true">Mobile Number</th>
                                    <th data-field="password" data-sortable="true">Password</th>
                                    <th  data-field="role" data-sortable="true">Role</th>
                                    <th  data-field="experience" data-sortable="true"> Experience</th>
                                    <th  data-field="mrp" data-sortable="true">Appointment Fee</th>
                                    <th  data-field="fees" data-sortable="true">Rural Mitra Fees</th>
                                    <th  data-field="rgramin_fee" data-sortable="true">Rural Gramin Fees</th>
                                    <th  data-field="umitra_fee" data-sortable="true">Urban Mitra Fees</th>
                                    <th data-field="image">Profile</th>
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

<script>
    $('#seller_id').on('change', function() {
        $('#products_table').bootstrapTable('refresh');
    });
    $('#community').on('change', function() {
        $('#users_table').bootstrapTable('refresh');
    });
    
    var isPageLoaded=false;

    $(document).ready(function () {
        var current_page=localStorage.getItem("doctor_page");
        
        $("#users_table").on("load-success.bs.table", function () {
            if(!isPageLoaded){
                isPageLoaded=true;
                $('#users_table').bootstrapTable('selectPage',current_page);
            }

        });
        
        $("#users_table").on("page-change.bs.table", function () {
            
            var current_page = $('#users_table').bootstrapTable('getOptions').pageNumber;
        
            localStorage.setItem("doctor_page",current_page);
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
<section class="content-header">
    <h1>
        Hospitals /
        <small><a href="home.php"><i class="fa fa-home"></i> Home</a></small>
</h1>
    <ol class="breadcrumb">
        <a class="btn btn-block btn-default" href="add-hospital.php"><i class="fa fa-plus-square"></i> Add New Hospital</a>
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
                        <table id='users_table' class="table table-hover" data-toggle="table" data-url="api-firebase/get-bootstrap-table-data.php?table=hospitals" data-page-list="[5, 10, 20, 50, 100, 200,500,1000]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
                            "fileName": "hospitals-<?= date('d-m-Y') ?>",
                            "ignoreColumn": ["operate"] 
                        }'>
                            <thead>
                                <tr>
                                    <th data-field="id" data-sortable="true">ID</th>
                                    <th data-field="hospital_username" data-sortable="true">Hospital Username</th>
                                    <th data-field="hospital_name" data-sortable="true">Hospital Name</th>
                                    <th data-field="hospital_address" data-sortable="true">Hospital Address</th>
                                    <th data-field="hospital_image" data-sortable="false">Image</th>
                                    <th data-field="created_at">Joined At</th>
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
    
    if(isset($_GET['hid'])){
        $hid=$_GET['hid'];
        
        $sql="SELECT * FROM hospitals WHERE id=$hid";
        $db->sql($sql);
        $res=$db->getResult();
        
        $newStatus="1";
        if($db->numRows($res)>0){
            if($res[0]['is_active']=='0'){
                $newStatus="1";
            }else{
                $newStatus="0";
            }
        }

        $sql_query = "UPDATE hospitals SET is_active='$newStatus' WHERE id =  $hid";
        $db->sql($sql_query);
            $update_result = $db->getResult();
        if (!empty($update_result)) {
            $update_result = 0;
        } else {
            $update_result = 1;
        }

        if ($update_result == 1) { ?>
            <script>
                window.location.replace("hospitals.php");
            </script>
       <?php } else { ?>
            <script>
            alert("Failed to change status");
            </script>
        <?php }
    }
    
    ?>

<script>
    localStorage.setItem('selectedTab', "#facilities-tab");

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


</script>




<?php

if (isset($_GET['pid'])) {
    $pid = $db->escapeString($_GET['pid']);
    
    $sql_query = "SELECT * FROM hospital_packages WHERE id =" . $pid;
    $db->sql($sql_query);
    $package = $db->getResult();
    $num = $db->numRows($package);
    if($num==0){
        return false;
        exit(0);
    }
    $package=$package[0];
} else {
    return false;
    exit(0);
}


if(isset($_GET['did']) && isset($_GET['is_active'])){
    $did=$_GET['did'];
    $isActive=$_GET['is_active'];
    
    $newIsActive=0;
    
    if($isActive==0){
        $newIsActive=1;
    }
    
    $sql="UPDATE hospital_package_timeslots SET is_active='$newIsActive' WHERE id=$did";
    $db->sql($sql);
    $result = $db->getResult();
    if (!empty($result)) {
        $result = 0;
    } else {
        $result = 1;
    }

    ?>
    <script>
         window.location.replace("hospital-package-timeslots.php?pid=<?php echo $pid; ?>");
    </script>
    <?php

}

?>

<section class="content-header">
    <h1>Package Timeslots /<small><a href="hospital-packages.php?hid=<?php echo $package['hospital_id']; ?>"><i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;<?php echo $package['package_name']; ?></a></small></h1>
    <ol class="breadcrumb">
        <a class="btn btn-block btn-default" href="add-hospital-package-timeslot.php?pid=<?php echo $pid; ?>"><i class="fa fa-plus-square"></i> Add Timeslot</a>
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
                    <table id='users_table' class="table table-hover" data-toggle="table" data-url="api-firebase/get-bootstrap-table-data.php?table=hospital-package-timeslots&pid=<?php echo $pid; ?>" data-page-list="[5, 10, 20, 50, 100, 200]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="false" data-export-types='["txt","excel"]' data-export-options='{
                            "fileName": "students-list-<?= date('d-m-Y') ?>",
                            "ignoreColumn": ["operate"] 
                        }'>
                        <thead>
                                <tr>
                                    
                                    <th  data-field="id" data-sortable="true">ID</th>
                                    <th  data-field="hospital_name" data-sortable="true">Hospital Name</th>
                                    <th  data-field="package_name" data-sortable="true">Package Name</th>
                                    
                                    <th  data-field="date" data-sortable="true">Date</th>
                                    <th  data-field="start_time" data-sortable="true">Start Time</th>
                                    <th  data-field="end_time" data-sortable="true">End Time</th>
                                    <th  data-field="is_active" data-sortable="true">Status</th>
                                    <th  data-field="created_at" data-sortable="true">Created At</th>
                                    <th class="main" data-field="operate" data-events="actionEvents">Action</th>
                                </tr>
                               <style>
                                   .main{
                                       max-width:2px!important;
                                   }
                               </style>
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
    
    function refreshPage() {
        window.location.reload();
    }
    
    function delete_timeslot(id,pid){
        var ask=confirm("Are you sure want to delete Timeslot?")
        if(ask){
            window.location="delete-hospital-package-timeslot.php?id="+id+"&pid="+pid;
        }
    }
    
</script>
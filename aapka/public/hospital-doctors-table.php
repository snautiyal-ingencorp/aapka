

<?php

if (isset($_GET['hid'])) {
    $hid = $db->escapeString($_GET['hid']);
    
    $sql_query = "SELECT * FROM hospitals WHERE id =" . $hid;
    $db->sql($sql_query);
    $hospital = $db->getResult();
    $num = $db->numRows($hospital);
    if($num==0){
        return false;
        exit(0);
    }
    $hospital=$hospital[0];
} else {
    return false;
    exit(0);
}

?>

<section class="content-header">
    <h1>Hospital Doctors /<small><a href="view-hospital-detail.php?id=<?php echo $hid; ?>"><i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;<?php echo $hospital['hospital_name']; ?></a></small></h1>
    <ol class="breadcrumb">
        <a class="btn btn-block btn-default" href="add-hospital-doctor.php?hid=<?php echo $hid; ?>"><i class="fa fa-plus-square"></i> Add Doctor</a>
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
                    <table id='users_table' class="table table-hover" data-toggle="table" data-url="api-firebase/get-bootstrap-table-data.php?table=hospital-doctors&id=<?php echo $hid; ?>" data-page-list="[5, 10, 20, 50, 100, 200]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
                            "fileName": "hospital-doctors-<?= date('d-m-Y') ?>",
                            "ignoreColumn": ["operate"] 
                        }'>
                        <thead>
                                <tr>
                                    
                                    <th  data-field="id" data-sortable="true">ID</th>
                                    <th  data-field="hospital_name" data-sortable="true">Hospital Name</th>
                                    <th  data-field="doctor_name" data-sortable="true">Doctor Name</th>
                                    <th data-field="doctor_image">Doctor Image</th>
                                    <th  data-field="doctor_degree" data-sortable="true">Doctor Degree</th>
                                    <th  data-field="doctor_experience" data-sortable="true">Doctor Experience</th>
                                    <th  data-field="doctor_specialization" data-sortable="true">Doctor Specialization</th>
                                    <th  data-field="doctor_mrp" data-sortable="true">MRP</th>
                                    <th  data-field="doctor_fee" data-sortable="true">Fee</th>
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
    
    function delete_doctor(id,hid){
        var ask=confirm("Are you sure want to delete Doctor?")
        if(ask){
            window.location="delete-hospital-doctor.php?id="+id+"&hid="+hid;
        }
    }
    
</script>
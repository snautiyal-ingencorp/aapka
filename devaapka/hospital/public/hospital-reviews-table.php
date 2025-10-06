

<?php

if (isset($_SESSION['hospital_id'])) {
    $hid = $db->escapeString($_SESSION['hospital_id']);
    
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
    <h1>Hospital Reviews </h1>
    <ol class="breadcrumb">
        <a class="btn btn-block btn-default" href="add-hospital-review.php?hid=<?php echo $hid; ?>"><i class="fa fa-plus-square"></i> Add Review</a>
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
                    <table id='users_table' class="table table-hover" data-toggle="table" data-url="<?php echo 'get-bootstrap-table-data.php?table=hospital-reviews&id='.$hid; ?>" data-page-list="[5, 10, 20, 50, 100, 200]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
                                        "fileName": "hospital-reviews-list-<?= date('d-m-Y') ?>",
                                        "ignoreColumn": ["operate"] 
                                    }'>
                                        <thead>
                                            <tr>
                                                <th  data-field="id" data-sortable="true">ID</th>
                                                <th  data-field="user_name" data-sortable="true">User Name</th>
                                                <th  data-field="rating" data-sortable="true">Rating</th>
                                                <th  data-field="review" data-sortable="true">Review</th>
                                                <th  data-field="review_type" data-sortable="true">Review Type</th>
                                                
                                        <th data-field="operate">Action</th>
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
    
      function delete_review(id,hid){
        var ask=confirm("Are you sure want to delete Review?")
        if(ask){
            window.location="delete-hospital-review.php?id="+id+"&hid="+hid;
        }
    }
    
</script>
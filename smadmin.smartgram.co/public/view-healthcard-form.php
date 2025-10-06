<?php
include_once('includes/functions.php');
date_default_timezone_set('Asia/Kolkata');

$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;
// session_start();
$card_id = $_GET['id'];

$sql = "SELECT health_cards.*,users.name AS user_name FROM health_cards LEFT JOIN users ON health_cards.user_id=users.id WHERE health_cards.id=$card_id";
$db->sql($sql);
$res = $db->getResult();


?>
<section class="content-header">
    <h1>View Health Card</h1>
    <?php echo isset($error['add_menu']) ? $error['add_menu'] : ''; ?>
    <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
    </ol>

</section>
<section class="content">
<div class="row">
            <div class="col-md-4">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Health Card Detail</h3>
                    </div><!-- /.box-header -->
                    <div class="box-body">
                    <table class="table table-bordered">
                            <tr>
                                <th style="width: 200px">ID</th>
                                <td><?php echo $res[0]['id'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">User Name</th>
                                <td><?php echo $res[0]['user_name'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Card No.</th>
                                <td><?php echo $res[0]['card_no'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Customer Name</th>
                                <td><?php echo $res[0]['name'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Customer Mobile</th>
                                <td><?php echo $res[0]['mobile'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Age</th>
                                <td><?php echo $res[0]['age'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Diabetic</th>
                                <td><?php echo $res[0]['diabetic'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Disease</th>
                                <td><?php echo $res[0]['disease'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Email</th>
                                <td><?php echo $res[0]['email'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Address</th>
                                <td><?php echo $res[0]['address'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Coupon Code</th>
                                <td><?php echo $res[0]['coupon_code'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Total Charges</th>
                                <td><?php echo $res[0]['total_charge'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Paid Total</th>
                                <td><?php echo $res[0]['paid_total'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Status</th>
                                <td><?php echo $res[0]['status'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Date Time</th>
                                <td><?php echo $res[0]['created_at'] ?></td>
                            </tr>
                         </table>
    
                    </div><!-- /.box-body -->
                   
            </div><!--box--->

            </div>

            <div class="col-md-8">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Members</h3>
                    </div><!-- /.box-header -->
                    <div class="box-body">
                    <table id='users_table' class="table table-hover" data-toggle="table" data-url="<?php echo 'api-firebase/get-bootstrap-table-data.php?table=healthcard-members&id='.$card_id; ?>" data-page-list="[5, 10, 20, 50, 100, 200]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-export-options='{
                            "fileName": "users-list-<?= date('d-m-Y') ?>",
                            "ignoreColumn": ["operate"] 
                        }'>
                            <thead>
                                <tr>
                                    <th  data-field="id" data-sortable="true">ID</th>
                                    <th  data-field="name" data-sortable="true">Member Name</th>
                                    <th  data-field="relation" data-sortable="true">Relation</th>
                                    <th  data-field="age" data-sortable="true"> Age</th>
                                    <th  data-field="diabetic" data-sortable="true">Diabetic</th>
                                    <th  data-field="disease" data-sortable="true">Disease</th>
                                    <th  data-field="coupon_code" data-sortable="true">Coupon Code</th>
                                    <th  data-field="total_charge" data-sortable="true">Total Charges</th>
                                    <th  data-field="paid_total" data-sortable="true">Paid Total</th>
                                    <th  data-field="status" data-sortable="true">Status</th>
                                    <th  data-field="date_time" data-sortable="true">Date Time</th>
                                </tr>
                            </thead>
                        </table>
                    </div><!-- /.box-body -->
                   
            </div><!--box--->

            </div>
        </div>
</section>
<div class="separator"> </div>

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

    function showpanel() {     
        window.location.replace("healthcards.php");
 }
</script>

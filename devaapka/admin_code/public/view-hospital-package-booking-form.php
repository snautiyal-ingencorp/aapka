<?php
include_once('includes/functions.php');
date_default_timezone_set('Asia/Kolkata');

$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;
// session_start();
$id = $_GET['id'];


function addZero($num){
    $count=6-strlen($num);
    
    $zeros="";
    for($i=0;$i<$count;$i++){
        $zeros.="0";
    }
    
    return $zeros.$num;
}

$sql = "SELECT hospital_package_bookings.*,hospitals.hospital_name,hospital_packages.package_name FROM hospital_package_bookings LEFT JOIN hospitals ON hospital_package_bookings.hospital_id=hospitals.id LEFT JOIN hospital_packages ON hospital_package_bookings.package_id=hospital_packages.id WHERE hospital_package_bookings.id=$id";
$db->sql($sql);
$res = $db->getResult();


?>
<section class="content-header">
    <h1>View Hospital Package Bookings /<small><a href="hospital-package-bookings.php?hid=<?php echo $res[0]['hospital_id']; ?>"><i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;<?php echo $res[0]['hospital_name']."' package bookings"; ?></a></small></h1>
    
    <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
    </ol>

</section>
<section class="content">
<div class="row">
            <div class="col-md-6">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Hospital Package Booking Detail</h3>
                    </div><!-- /.box-header -->
                    <div class="box-body">
                    <table class="table table-bordered">
                            <tr>
                                <th style="width: 200px">ID</th>
                                <td><?php echo 'HPB'.addZero($res[0]['id']); ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Hospital Name</th>
                                <td><?php echo $res[0]['hospital_name'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Package Name</th>
                                <td><?php echo $res[0]['doctor_name'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Patient Name</th>
                                <td><?php echo $res[0]['name'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Patient Mobile</th>
                                <td><?php echo $res[0]['mobile'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Patient Age</th>
                                <td><?php echo $res[0]['age'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Patient Address</th>
                                <td><?php echo $res[0]['address'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Date</th>
                                <td><?php echo $res[0]['date'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Time</th>
                                <td><?php echo $res[0]['time'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Total Price</th>
                                <td><?php echo $res[0]['total_price'] ?></td>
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

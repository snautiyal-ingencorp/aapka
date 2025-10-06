<?php
include_once('includes/functions.php');
date_default_timezone_set('Asia/Kolkata');

$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;
// session_start();
$id = $_GET['id'];

$sql = "SELECT hospital_doctor_bookings.*,hospitals.hospital_name,hospital_doctors.doctor_name FROM hospital_doctor_bookings LEFT JOIN hospitals ON hospital_doctor_bookings.hospital_id=hospitals.id LEFT JOIN hospital_doctors ON hospital_doctor_bookings.doctor_id=hospital_doctors.id WHERE hospital_doctor_bookings.id=$id";
$db->sql($sql);
$res = $db->getResult();



function addZero($num){
    $count=6-strlen($num);
    
    $zeros="";
    for($i=0;$i<$count;$i++){
        $zeros.="0";
    }
    
    return $zeros.$num;
}

?>
<section class="content-header">
    <h1>View Hospital Appointment /<small><a href="hospital-doctor-bookings.php?hid=<?php echo $res[0]['hospital_id']; ?>"><i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;<?php echo $res[0]['hospital_name']."' appointments"; ?></a></small></h1>
    
    <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
    </ol>

</section>
<section class="content">
<div class="row">
            <div class="col-md-6">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Hospital Appointment Detail</h3>
                    </div><!-- /.box-header -->
                    <div class="box-body">
                    <table class="table table-bordered">
                            <tr>
                                <th style="width: 200px">ID</th>
                                <td><?php echo 'HDB'.addZero($res[0]['id']) ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Hospital Name</th>
                                <td><?php echo $res[0]['hospital_name'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Doctor Name</th>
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
                                <th style="width: 200px">Problem</th>
                                <td><?php echo $res[0]['problem'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">History</th>
                                <td><?php echo $res[0]['history'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Appointment Date</th>
                                <td><?php echo $res[0]['appointment_date'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Appointment Time</th>
                                <td><?php echo $res[0]['appointment_time'] ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Need Ambulance</th>
                                <td><?php  if($res[0]['need_ambulance']){ echo 'Yes';}else{ echo 'No'; } ?></td>
                            </tr>
                            <tr>
                                <th style="width: 200px">Total Fee</th>
                                <td><?php echo $res[0]['total'] ?></td>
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

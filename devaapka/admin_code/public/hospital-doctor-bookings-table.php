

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


if(isset($_GET['sid']) && isset($_GET['status'])){

    $sid=$_GET['sid'];
    $status=$_GET['status'];
    
    $sql="SELECT hospital_doctor_bookings.*,hospitals.hospital_name FROM hospital_doctor_bookings LEFT JOIN hospitals ON hospital_doctor_bookings.hospital_id=hospitals.id WHERE hospital_doctor_bookings.id=$sid";
    
    file_put_contents('logs.txt', $sql . PHP_EOL, FILE_APPEND);

    $db->sql($sql);
    $res = $db->getResult();
    
    if($db->numRows($res)>0){
        $package=$res[0];
        
        $newStatus=$package['status'];
        if($package['status']=='Booked' && ($status=='Accepted'||$status=='Rejected')){
            $newStatus=$status;
        }else if($package['status']=='Accepted' && $status=='Completed'){
            $newStatus=$status;
        }
        
        if($newStatus!=$package['status']){

            $mobile=$package['mobile'];
            $message="Your appointment booking at ".$package['hospital_name']." is";
            
            if($newStatus=="Accepted"){
                $message .=" accepted by hospital";
            }else if($newStatus=="Rejected"){
                $message .=" rejected by hospital";
            }else if($newStatus=="Completed"){
                $message .=" completed by hospital";
            }
           
           //Send message to phone.
           $apiKey="OnhD3PoR0UCJmT9yKSiN1eWwaVul2z5bdA4kprQvBIE7q8xYjZB1Zqhprd5IGKlEAD9kWtyxTYcuS2fw";
            $dltSenderId="SPRISP";
            $messageId="164689";
            
            
            // $url="https://www.fast2sms.com/dev/bulkV2?authorization=$apiKey&sender_id=$dltSenderId&message=$messageId&variables_values=$otp&route=dlt&numbers=$mobile";
            
            // $curl = curl_init();
                    
            // curl_setopt_array($curl, array(
            //   CURLOPT_URL => $url,
            //   CURLOPT_RETURNTRANSFER => true,
            //   CURLOPT_ENCODING => '',
            //   CURLOPT_MAXREDIRS => 10,
            //   CURLOPT_TIMEOUT => 0,
            //   CURLOPT_FOLLOWLOCATION => true,
            //   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            //   CURLOPT_CUSTOMREQUEST => 'GET',
            // ));
            
            // $ress = curl_exec($curl);
            // curl_close($curl);
            
            $sql="UPDATE hospital_doctor_bookings SET status='$newStatus' WHERE id=$sid";
            $db->sql($sql);
            ?>
        <script>
             window.location.replace("hospital-doctor-bookings.php?hid=<?php echo $hid; ?>");
        </script>
        <?php
        }else{
            ?>
            <script>
                alert("Booking status cannot be changed");
            </script>
            <?php
        }
    }else{
        ?>
        <script>
            alert("Booking not found");
        </script>
        <?php
    }
}

?>

<section class="content-header">
    <h1>Doctor Appointment Bookings /<small><a href="view-hospital-detail.php?id=<?php echo $hid; ?>"><i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;<?php echo $hospital['hospital_name']; ?></a></small></h1>
  
</section>
    <!-- Main content -->
    <section class="content">
        <!-- Main row -->
        <div class="row">
            <!-- Left col -->
            <div class="col-xs-12">
                <div class="box">
                    
                    <div  class="box-body table-responsive">
                    <table id='users_table' class="table table-hover" data-toggle="table" data-url="api-firebase/get-bootstrap-table-data.php?table=hospital-doctor-bookings&hid=<?php echo $hid; ?>" data-page-list="[5, 10, 20, 50, 100, 200]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
                            "fileName": "hospital-doctor-bookings-<?= date('d-m-Y') ?>",
                            "ignoreColumn": ["operate"] 
                        }'>
                        <thead>
                                <tr>
                                    
                                    <th  data-field="id" data-sortable="true">ID</th>
                                    <th  data-field="hospital_name" data-sortable="true">Hospital Name</th>
                                    <th  data-field="doctor_name" data-sortable="true">Doctor Name</th>
                                    
                                    <th  data-field="user_id" data-sortable="true">User ID</th>
                                    <th  data-field="name" data-sortable="true">Customer Name</th>
                                    <th  data-field="appointment_date" data-sortable="true">Appointment Date</th>
                                    <th  data-field="appointment_time" data-sortable="true">Start Time</th>
                                    <th  data-field="end_time" data-sortable="true">End Time</th>
                                    <th  data-field="need_ambulance" data-sortable="true">Need Ambulance</th>
                                    <th  data-field="total" data-sortable="true">Total</th>
                                    <th  data-field="status" data-sortable="true">Status</th>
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
    
    
</script>
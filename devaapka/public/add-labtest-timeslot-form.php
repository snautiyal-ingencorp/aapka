<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;
?>
<?php

$lid=-1;
$tid=-1;

if(isset($_GET['lid'])){
    $lid = $db->escapeString($_GET['lid']);
    
    $sql_query = "SELECT * FROM labs WHERE id =" . $lid;
    $db->sql($sql_query);
    $lab = $db->getResult();
    $num = $db->numRows($lab);
    if($num==0){
        return false;
        exit(0);
    }else{
        $lab=$lab[0];
    }
}


if(isset($_GET['tid'])){
    $tid = $db->escapeString($_GET['tid']);
    
    $sql_query = "SELECT * FROM tests WHERE id =" . $tid;
    $db->sql($sql_query);
    $test = $db->getResult();
    $num = $db->numRows($test);
    if($num>0){
        $test=$test[0];
    }
}


if (isset($_POST['btnAdd'])) {
    $type = $db->escapeString($_POST['type']);
    $date = $db->escapeString($_POST['date']);
    $time = $db->escapeString($_POST['time']);
    $endTime=$db->escapeString($_POST['end_time']);
    $interval=$db->escapeString($_POST['interval']);
    $isActive = $db->escapeString($_POST['is_active']??'0');
    $week_days = isset($_POST['week_days']) ? implode(',', $_POST['week_days']) : '';


    if ($type == '') {
        $error['type'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($type=='1' && $date == '') {
        $error['date'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($time == '') {
        $error['time'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($endTime == '') {
        $error['end_time'] = " <span class='label label-danger'>Required!</span>";
    }
     if ($interval == '') {
        $error['interval'] = " <span class='label label-danger'>Required!</span>";
    }
    if ($type == '2' && $week_days == '') {
        $error['week_days'] = " <span class='label label-danger'>Select at least one day</span>";
    }
    

    if ($type == "0" || $type=="2") {
        $date = "NULL"; // Set $date as NULL without quotes
    } else {
        $date = "'$date'"; // Wrap the date in quotes for non-NULL values
    }

    
    file_put_contents("log.txt", $date . "\n", FILE_APPEND);


    if ($type != '' && (($type == '1' && $date!="")||$type=='0' || ($type=='2' && $week_days!="")) && $time!="" && $endTime!="" && $interval!="") {
        
        $start = DateTime::createFromFormat('H:i', $time);
        $end = DateTime::createFromFormat('H:i', $endTime);
        $intervalMin = intval($interval);
        
        $timeslotsAdded = 0;
        
        while ($start < $end) {
            $slotStart = clone $start;
            $slotEnd = clone $start;
            $slotEnd->modify("+{$intervalMin} minutes");
        
            // Stop if the next slot ends after the overall end time
            if ($slotEnd > $end) break;
        
            $startTimeStr = $slotStart->format('H:i');
            $endTimeStr = $slotEnd->format('H:i');
        
            $sql_query = "INSERT INTO lab_test_timeslots (lab_id, test_id, date, start_time, end_time, is_active, week_days) 
                          VALUES ('$lid', '$tid', $date, '$startTimeStr', '$endTimeStr', '$isActive', '$week_days')";
            
            $db->sql($sql_query);
            
            $start = $slotEnd;
            $timeslotsAdded++;
        }

        if ($timeslotsAdded>0) {
            $error['add_timeslot'] = " <section class='content-header'><span class='label label-success'>Timeslot Added Successfully</span></section>";
        } else {
            $error['add_timeslot'] = " <span class='label label-danger'>Failed to add timeslot</span>";
        }
    }
}
?>
<section class="content-header">
    <h1>Add Timeslot<small><a href='labtest-timeslots.php?lid=<?php echo $lid; ?>&tid=<?php echo $tid; ?>'> <i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Timeslots</a></small></h1>

    <?php echo isset($error['add_timeslot']) ? $error['add_timeslot'] : ''; ?>
    <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
    </ol>
    <hr />
</section>
<section class="content">
    <div class="row">
        <div class="col-md-6">
            <!-- general form elements -->
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Add Timeslot</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
                <form name="add_timeslot" style="padding:10px;" method="post" enctype="multipart/form-data">
                    <div class="box-body" style="padding:10px;">
                        
                        <?php if ($lid!=-1): ?>
                            <div style="margin-bottom: 15px;">
                                <div><strong>Lab</strong></div>
                                <div style="margin-left: 10px;"><?php echo htmlspecialchars($lab['name']); ?></div>
                            </div>
                        <?php endif; ?>
            
                        <?php if ($tid!=-1): ?>
                            <div>
                                <div><strong>Test</strong></div>
                                <div style="margin-left: 10px;"><?php echo htmlspecialchars($test['name']); ?></div>
                            </div>
                        <?php endif; ?>
                    </div>
                        
                        
                        <div class="form-group">
                            <div id="type" class="btn-group">
                                <label class="btn btn-default" data-toggle-class="btn-default" data-toggle-passive-class="btn-default">
                                    <input type="radio" name="type" value="0" checked> All Dates
                                </label>
                                <label class="btn btn-default" data-toggle-class="btn-default" data-toggle-passive-class="btn-default">
                                    <input type="radio" name="type" value="1"> Custom Date
                                </label>
                                <label class="btn btn-default">
                                    <input type="radio" name="type" value="2"> Weekly
                                </label>
                            </div>
                        </div>
                        <div id="custom-date" class="form-group" style="display: none;">
                            <label for="exampleInputEmail1"> Select Date</label>
                            <?php echo isset($error['date']) ? $error['date'] : ''; ?>
                            <input type="date" class="form-control" name="date">
                        </div>
                        
                        <div id="weekly-tab" class="form-group" style="display: none;">
                            <label>Select Days</label><br/>
                            <?php
                            $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
                            foreach ($days as $day) {
                                echo "<label class='checkbox-inline'><input type='checkbox' name='week_days[]' value='$day'> $day </label>";
                            }
                            ?>
                            <br><br>
                        </div>
                        
                        <div class="form-group">
                            <label for="exampleInputEmail1"> Select Start Time</label><i class="text-danger asterik">*</i>
                            <?php echo isset($error['time']) ? $error['time'] : ''; ?>
                            <input type="time" class="form-control" name="time" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="end_time">Select End Time</label>
                            <i class="text-danger asterik">*</i>
                            <?php echo isset($error['end_time']) ? $error['end_time'] : ''; ?>
                            <input type="time" class="form-control" name="end_time" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="interval">Select Interval</label>
                            <i class="text-danger asterik">*</i>
                            <?php echo isset($error['interval']) ? $error['interval'] : ''; ?>
                            <select class="form-control" name="interval" required>
                                <?php
                                    for ($i = 5; $i <= 60; $i += 5) {
                                        echo "<option value='{$i}'>{$i} minutes</option>";
                                    }
                                ?>
                            </select>
                        </div>
                        
                        <div class='form-group'>
                            <label for="">Status</label> <i class="text-danger asterik">*</i>
                            <select id='is_active' name="is_active" class='form-control' required>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                        </div>

                    </div>
                    <!-- /.box-body -->

                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary" name="btnAdd">Add</button>
                        <input type="reset" onClick="refreshPage()" class="btn-warning btn" value="Clear" />
                    </div>
                </form>
            </div><!-- /.box -->
        </div>
    </div>
</section>

<div class="separator"></div>
<script>
    // Add event listener to handle radio selection
    document.querySelectorAll('input[name="type"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const customDateDiv = document.getElementById('custom-date');
            if (this.value === "1") {
                customDateDiv.style.display = 'block'; // Show Custom Date input
            } else {
                customDateDiv.style.display = 'none'; // Hide Custom Date input
            }
        });
    });
    
    document.querySelectorAll('input[name="type"]').forEach(radio => {
        radio.addEventListener('change', function () {
            const customDateDiv = document.getElementById('custom-date');
            const weeklyTab = document.getElementById('weekly-tab');

            if (this.value === "1") {
                customDateDiv.style.display = 'block';
                weeklyTab.style.display = 'none';
            } else if (this.value === "2") {
                customDateDiv.style.display = 'none';
                weeklyTab.style.display = 'block';
            } else {
                customDateDiv.style.display = 'none';
                weeklyTab.style.display = 'none';
            }
        });
    });

    function refreshPage() {
        window.location.reload();
    }
</script>
<?php $db->disconnect(); ?>

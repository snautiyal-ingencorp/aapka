
<?php session_start();

include_once('../includes/custom-functions.php');

$function = new custom_functions;

// set time for session timeout
$currentTime = time() + 25200;
$expired = 900;

if (!isset($_SESSION['hospital_id']) && !isset($_SESSION['hospital_name'])) {
    header("location:index.php");
} else {
    $ID = $_SESSION['hospital_id'];
}

// if current time is more than session timeout back to login page
if ($currentTime > $_SESSION['timeout']) {
    session_destroy();
    header("location:index.php");
}
// destroy previous session timeout and create new one
unset($_SESSION['timeout']);
$_SESSION['timeout'] = $currentTime + $expired;



include "header.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Home | - Dashboard</title>
</head>
<body>
 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <h1>Home</h1>
            <ol class="breadcrumb">
                <li>
                    <a href="home.php"> <i class="fa fa-home"></i> Home</a>
                </li>
            </ol>
        </section>
        <section class="content">
            <div class="row">
                <div class="col-md-4 col-xs-6">
                    <div class="small-box bg-aqua">
                        <div class="inner">
                            <h3><?php
                            $sql = "SELECT * FROM hospital_doctors WHERE hospital_id=$ID";
                            $db->sql($sql);
                            $res = $db->getResult();
                            $num = $db->numRows($res);
                            echo $num;
                             ?></h3>
                            <p>Doctors</p>
                        </div>
                        <div class="icon"><i class="fa fa-user-md"></i></div>
                        <a href="doctors.php" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                
                <div class="col-md-4 col-xs-6">
                    <div class="small-box bg-blue">
                        <div class="inner">
                            <h3><?php
                            $sql = "SELECT * FROM hospital_packages WHERE hospital_id=$ID";
                            $db->sql($sql);
                            $res = $db->getResult();
                            $num = $db->numRows($res);
                            echo $num;
                             ?></h3>
                            <p>Packages</p>
                        </div>
                        <div class="icon"><i class="fa fa-th-large"></i></div>
                        <a href="packages.php" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                
                <div class="col-md-4 col-xs-6">
                    <div class="small-box bg-green">
                        <div class="inner">
                            <h3><?php
                            $sql = "SELECT * FROM hospital_doctor_bookings WHERE (status='Booked' || status='Accepted' || status='Completed') AND hospital_id=$ID";
                            $db->sql($sql);
                            $res = $db->getResult();
                            $num = $db->numRows($res);
                            echo $num;
                             ?></h3>
                            <p>Appointments</p>
                        </div>
                        <div class="icon"><i class="fa fa-file-text"></i></div>
                        <a href="appointments.php" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                
                <div class="col-md-4 col-xs-6">
                    <div class="small-box bg-red">
                        <div class="inner">
                            <h3><?php
                            $sql = "SELECT * FROM hospital_package_bookings WHERE (status='Booked' || status='Accepted' || status='Completed') AND hospital_id=$ID";
                            $db->sql($sql);
                            $res = $db->getResult();
                            $num = $db->numRows($res);
                            echo $num;
                             ?></h3>
                            <p>Package Bookings</p>
                        </div>
                        <div class="icon"><i class="fa fa-book"></i></div>
                        <a href="package-bookings.php" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                
                <div class="col-md-4 col-xs-6">
                    <div class="small-box bg-orange">
                        <div class="inner">
                            <h3><?php
                            $sql = "SELECT * FROM hospital_beds WHERE hospital_id=$ID";
                            $db->sql($sql);
                            $res = $db->getResult();
                            $num = $db->numRows($res);
                            echo $num;
                             ?></h3>
                            <p>Beds</p>
                        </div>
                        <div class="icon"><i class="fa fa-bed"></i></div>
                        <a href="beds.php" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                
                <div class="col-md-4 col-xs-6">
                    <div class="small-box bg-yellow">
                        <div class="inner">
                            <h3><?php
                            $sql = "SELECT * FROM hospital_facilities WHERE hospital_id=$ID";
                            $db->sql($sql);
                            $res = $db->getResult();
                            $num = $db->numRows($res);
                            echo $num;
                             ?></h3>
                            <p>Facilities</p>
                        </div>
                        <div class="icon"><i class="fa fa-tags"></i></div>
                        <a href="facilities.php" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                
                <div class="col-md-4 col-xs-6">
                    <div class="small-box bg-light-blue">
                        <div class="inner">
                            <h3><?php
                            $sql = "SELECT * FROM hospital_features WHERE hospital_id=$ID";
                            $db->sql($sql);
                            $res = $db->getResult();
                            $num = $db->numRows($res);
                            echo $num;
                             ?></h3>
                            <p>Features</p>
                        </div>
                        <div class="icon"><i class="fa fa-wheelchair"></i></div>
                        <a href="features.php" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                
                <div class="col-md-4 col-xs-6">
                    <div class="small-box bg-teal">
                        <div class="inner">
                            <h3><?php
                            $sql = "SELECT * FROM hospital_speciality WHERE hospital_id=$ID";
                            $db->sql($sql);
                            $res = $db->getResult();
                            $num = $db->numRows($res);
                            echo $num;
                             ?></h3>
                            <p>Specialities</p>
                        </div>
                        <div class="icon"><i class="fa fa-rocket "></i></div>
                        <a href="specialities.php" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                
                <div class="col-md-4 col-xs-6">
                    <div class="small-box bg-purple">
                        <div class="inner">
                            <h3><?php
                            $sql = "SELECT * FROM hospital_insurances WHERE hospital_id=$ID";
                            $db->sql($sql);
                            $res = $db->getResult();
                            $num = $db->numRows($res);
                            echo $num;
                             ?></h3>
                            <p>Insurances</p>
                        </div>
                        <div class="icon"><i class="fa fa-file"></i></div>
                        <a href="insurances.php" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                
                <div class="col-md-4 col-xs-6">
                    <div class="small-box bg-aqua">
                        <div class="inner">
                            <h3><?php
                            $sql = "SELECT * FROM hospital_reviews WHERE hospital_id=$ID";
                            $db->sql($sql);
                            $res = $db->getResult();
                            $num = $db->numRows($res);
                            echo $num;
                             ?></h3>
                            <p>Reviews</p>
                        </div>
                        <div class="icon"><i class="fa fa-star"></i></div>
                        <a href="reviews.php" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                
            </div>
        </section>
    </div>
    <?php include "footer.php"; ?>
</body>
</html>
<?php
if (isset($_SESSION['hospital_id']) && isset($_SESSION['hospital_name'])) {
    header("location:home.php");
}

if (isset($_POST['btnLogin'])) {

    $username = $db->escapeString($fn->xss_clean($_POST['username']));
    $password = $db->escapeString($fn->xss_clean($_POST['password']));

    $currentTime = time() + 25200;
    $expired = 3600;

    $error = array();

    if (empty($username)) {
        $error['username'] = " <span class='label label-danger'>Username should be filled!</span>";
    }

    if (empty($password)) {
        $error['password'] = " <span class='label label-danger'>Password should be filled!</span>";
    }

    if (!empty($username) && !empty($password)) {
        // $password = md5($password);

        $sql_query = "SELECT * FROM hospitals WHERE username = '" . $username . "' AND password = '" . $password . "'";
        $db->sql($sql_query);
        $res = $db->getResult();
        $num = $db->numRows($res);

        if ($num == 1) {
                $_SESSION['id'] = '1';
                $_SESSION['role'] ='admin';
                $_SESSION['username'] = 'username';
                $_SESSION['email'] = 'admin@gmail.com';            
                $_SESSION['hospital_name'] = $res[0]['hospital_name'];
                $_SESSION['hospital_id'] = $res[0]['id'];
                $_SESSION['timeout'] = $currentTime + $expired;
                header("location: home.php");
        } else {
            $error['failed'] = "<span class='btn btn-danger'>Invalid Username or Password!</span>";
        }
    }
}
?>
<div class="col-md-4 col-md-offset-4 " style="margin-top:80px;">
    <div class='row'>
        <div class="col-md-12 text-center">
            <img src="../dist/img/logo.png" height="110">
            <h3>Hospital Dashboard</h3>
        </div>
        <div class="box box-info col-md-12">
            <div class="box-header with-border">
                <h3 class="box-title">Hospital Login</h3>
            </div>
            <form method="post" enctype="multipart/form-data">
                <div class="box-body">
                    <div class="form-group">
                        <label for="exampleInputEmail1">Username :</label><?php echo isset($error['username']) ? $error['username'] : ''; ?>
                        <input type="text" name="username" class="form-control" >
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">Password :</label><?php echo isset($error['password']) ? $error['password'] : ''; ?>
                        <input type="password" class="form-control" name="password">
                    </div>
                    <center><?php echo isset($error['failed']) ? $error['failed'] : ''; ?></center>
                    <center><?php echo isset($error['failed_status']) ? $error['failed_status'] : ''; ?></center>
                    <div class="box-footer">
                        <button type="submit" name="btnLogin" class="btn btn-info pull-left">Login</button>
                    </div>
                    <!--<div class="box-footer">-->
                        <!-- <a href="sign-up.php" class="btn pull-left">Create Seller Account?</a> -->
                    <!--    <a href="forgot-password.php" class="btn pull-right">Forgot password?</a>-->

                    <!--</div>-->
                </div>
            </form>
        </div>
    </div>
</div>

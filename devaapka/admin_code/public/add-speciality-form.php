<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;

?>
<?php
if (isset($_POST['btnAdd'])) {


        $title = $db->escapeString(($_POST['title']));
    
        
        if ($title=='') {
            $error['title'] = " <span class='label label-danger'>Required!</span>";
        }
      

        if ($title!='') {

            $sql_query = "INSERT INTO speciality (title)VALUES('$title')";
            $db->sql($sql_query);
            $result = $db->getResult();
            if (!empty($result)) {
                $result = 0;
            } else {
                $result = 1;
            }

            if ($result == 1) {
                $error['add_speciality'] = " <section class='content-header'><span class='label label-success'>Speciality added successfully</span></section>";
            } else {
                $error['add_speciality'] = " <span class='label label-danger'>Failed to add speciality</span>";
            }
            }
        }
?>
<section class="content-header">
    <h1>Add Speciality<small><a href='hospital-speciality.php'> <i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Speciality</a></small></h1>

    <?php echo isset($error['add_speciality']) ? $error['add_speciality'] : ''; ?>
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
                    <h3 class="box-title">Add Speciality</h3>

                </div><!-- /.box-header -->
                <!-- form start -->
                <form name="add_speciality" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">Title</label><i class="text-danger asterik">*</i><?php echo isset($error['title']) ? $error['title'] : ''; ?>
                            <input type="text" class="form-control" name="title" required>
                        </div>
                    </div>
                  
                    <!-- /.box-body -->

                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary" name="btnAdd">Add</button>
                    </div>

                </form>

            </div><!-- /.box -->
        </div>
    </div>
</section>

<div class="separator"> </div>


<!--code for page clear-->
<?php $db->disconnect(); ?>
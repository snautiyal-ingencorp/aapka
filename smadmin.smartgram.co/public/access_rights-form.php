<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;

?>
<?php
if (isset($_POST['btnUpdate'])) {

        $category = isset($_POST['category'])?$db->escapeString(($_POST['category'])):"-1";
        $recentproduct = isset($_POST['recentproduct'])?$db->escapeString(($_POST['recentproduct'])):"-1";
        $healthcare = isset($_POST['healthcare'])?$db->escapeString(($_POST['healthcare'])):"-1";
        $fintech = isset($_POST['fintech'])?$db->escapeString(($_POST['fintech'])):"-1";
        $healthcard = isset($_POST['healthcard'])?$db->escapeString(($_POST['healthcard'])):"-1";
        
        $rgcategory = isset($_POST['rgcategory'])?$db->escapeString(($_POST['rgcategory'])):"-1";
        $rgrecentproduct = isset($_POST['rgrecentproduct'])?$db->escapeString(($_POST['rgrecentproduct'])):"-1";
        $rghealthcare = isset($_POST['rghealthcare'])?$db->escapeString(($_POST['rghealthcare'])):"-1";
        $rgfintech = isset($_POST['rgfintech'])?$db->escapeString(($_POST['rgfintech'])):"-1";
        $rghealthcard = isset($_POST['rghealthcard'])?$db->escapeString(($_POST['rghealthcard'])):"-1";
        
        $umcategory = isset($_POST['umcategory'])?$db->escapeString(($_POST['umcategory'])):"-1";
        $umrecentproduct = isset($_POST['umrecentproduct'])?$db->escapeString(($_POST['umrecentproduct'])):"-1";
        $umhealthcare = isset($_POST['umhealthcare'])?$db->escapeString(($_POST['umhealthcare'])):"-1";
        $umfintech = isset($_POST['umfintech'])?$db->escapeString(($_POST['umfintech'])):"-1";
        $umhealthcard = isset($_POST['umhealthcard'])?$db->escapeString(($_POST['umhealthcard'])):"-1";
       
       
      if ($category!=''&&$recentproduct!=''&&$healthcare!=''&&$fintech!=''&&$healthcard!=''&&$rgcategory!=''&&$rgrecentproduct!=''&&$rghealthcare!=''&&$rgfintech!=''&&$rghealthcard!=''&&$umcategory!=''&&$umrecentproduct!=''&&$umhealthcare!=''&&$umfintech!=''&&$umhealthcard!='') {
           
            $sql_query = "UPDATE access_rights SET category='$category',recentproduct='$recentproduct',healthcare='$healthcare',fintech='$fintech',healthcard='$healthcard',rgcategory='$rgcategory',rgrecentproduct='$rgrecentproduct',rghealthcare='$rghealthcare',rgfintech='$rgfintech',rghealthcard='$rghealthcard',umcategory='$umcategory',umrecentproduct='$umrecentproduct',umhealthcare='$umhealthcare',umfintech='$umfintech',umhealthcard='$umhealthcard' WHERE id=1";
            $db->sql($sql_query);
            $result = $db->getResult();
            if (!empty($result)) {
                $result = 0;
            } else {
                $result = 1;
            }

            if ($result == 1) {
                
                $error['update'] = "<section class='content-header'>
                                                <span class='label label-success'>Access Settings Updated Successfully</span> </section>";
            } else {
                $error['update'] = " <span class='label label-danger'>Failed</span>";
            }
        }
    }

    // create array variable to store previous data
$data = array();

$sql_query = "SELECT * FROM access_rights ORDER BY id LIMIT 1";
$db->sql($sql_query);
$res = $db->getResult();
?>
<section class="content-header">
    <h1>Access Rights</h1>
    <?php echo isset($error['update']) ? $error['update'] : ''; ?>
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

                </div>
                <!-- /.box-header -->
                <!-- form start -->
                <form name="access_rights" method="post" enctype="multipart/form-data">
                    
                <div class="box-body">
                    <div class="col-md-6">
                           <div class="col-md-12">
                                <label for="exampleInputEmail1">Rural Gram Mitra</label>
                           </div>
                           <div class="col-md-12">
                               <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="check1" name="category" value="1" <?php if($res[0]['category']==1){echo 'checked';} ?>>
                                  <label class="form-check-label">Category</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                               <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="check1" name="recentproduct" value="1" <?php if($res[0]['recentproduct']==1){echo 'checked';} ?>>
                                  <label class="form-check-label">Recent Product</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                               <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="check1" name="healthcare" value="1" <?php if($res[0]['healthcare']==1){echo 'checked';} ?>>
                                  <label class="form-check-label">Health Care</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                               <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="check1" name="fintech" value="1" <?php if($res[0]['fintech']==1){echo 'checked';} ?>>
                                  <label class="form-check-label">Fintech</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                               <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="check1" name="healthcard" value="1" <?php if($res[0]['healthcard']==1){echo 'checked';} ?>>
                                  <label class="form-check-label">Health Card</label>
                                </div>
                            </div>
                       </div>

                    <div class="col-md-6">
                           <div class="col-md-12">
                                <label for="exampleInputEmail1">Rural Gramin</label>
                           </div>
                           <div class="col-md-12">
                               <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="check1" name="rgcategory" value="1" <?php if($res[0]['rgcategory']==1){echo 'checked';} ?>>
                                  <label class="form-check-label">Category</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                               <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="check1" name="rgrecentproduct" value="1" <?php if($res[0]['rgrecentproduct']==1){echo 'checked';} ?>>
                                  <label class="form-check-label">Recent Product</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                               <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="check1" name="rghealthcare" value="1" <?php if($res[0]['rghealthcare']==1){echo 'checked';} ?>>
                                  <label class="form-check-label">Health Care</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                               <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="check1" name="rgfintech" value="1" <?php if($res[0]['rgfintech']==1){echo 'checked';} ?>>
                                  <label class="form-check-label">Fintech</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                               <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="check1" name="rghealthcard" value="1" <?php if($res[0]['rghealthcard']==1){echo 'checked';} ?>>
                                  <label class="form-check-label">Health Card</label>
                                </div>
                            </div>
                       </div>                       
                                           
                                           
                       <div class="col-md-6" style="margin-top:16px;">
                           <div class="col-md-12">
                                <label for="exampleInputEmail1">Urban Mitra</label>
                           </div>
                           <div class="col-md-12">
                               <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="check1" name="umcategory" value="1" <?php if($res[0]['umcategory']==1){echo 'checked';} ?>>
                                  <label class="form-check-label">Category</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                               <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="check1" name="umrecentproduct" value="1" <?php if($res[0]['umrecentproduct']==1){echo 'checked';} ?>>
                                  <label class="form-check-label">Recent Product</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                               <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="check1" name="umhealthcare" value="1" <?php if($res[0]['umhealthcare']==1){echo 'checked';} ?>>
                                  <label class="form-check-label">Health Care</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                               <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="check1" name="umfintech" value="1" <?php if($res[0]['umfintech']==1){echo 'checked';} ?>>
                                  <label class="form-check-label">Fintech</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                               <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="check1" name="umhealthcard" value="1" <?php if($res[0]['umhealthcard']==1){echo 'checked';} ?>>
                                  <label class="form-check-label">Health Card</label>
                                </div>
                            </div>
                       </div>
                       
                       <div class="col-md-12">
                           <div class="box-footer">
                            <button type="submit" class="btn btn-primary" name="btnUpdate">Update</button>
                        </div>
                       </div>
                </div>

                </form>

            </div><!-- /.box -->
        </div>
    </div>
</section>

<div class="separator"> </div>

<?php $db->disconnect(); ?>
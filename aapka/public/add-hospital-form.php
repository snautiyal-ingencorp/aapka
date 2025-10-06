<?php
include_once('includes/functions.php');
$function = new functions;
include_once('includes/custom-functions.php');
$fn = new custom_functions;

?>
<?php
if (isset($_POST['btnAdd'])) {


        $username = $db->escapeString(($_POST['username']));
        $password = $db->escapeString($_POST['password']);
        $hospital_name = $db->escapeString($_POST['hospital_name']);
        $hospital_address = $db->escapeString($_POST['hospital_address']);
        $lat = $db->escapeString($_POST['lat']);
        $lng = $db->escapeString($_POST['lng']);
        $about_hospital = $db->escapeString($_POST['about_hospital']);
        $is_active = $db->escapeString($_POST['is_active']);

        $menu_image = $db->escapeString($_FILES['hospital_image']['name']);
        $image_error = $db->escapeString($_FILES['hospital_image']['error']);
        $image_type = $db->escapeString($_FILES['hospital_image']['type']);

        $error = array();
            // common image file extensions
        $allowedExts = array("gif", "jpeg", "jpg", "png");

        // get image file extension
        error_reporting(E_ERROR | E_PARSE);
        $extension = end(explode(".", $_FILES["hospital_image"]["name"]));

        
        if ($username=='') {
            $error['username'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($password=='') {
            $error['password'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($hospital_name == '') {
            $error['hospital_name'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($hospital_address=='') {
            $error['hospital_address'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($lat=='') {
            $error['hospital_address'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($lng=='') {
            $error['hospital_address'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($about_hospital=='') {
            $error['rgramin_price'] = " <span class='label label-danger'>Required!</span>";
        }
        if ($is_active=='') {
            $error['is_active'] = " <span class='label label-danger'>Required!</span>";
        }
       
       $isUserNameValid=false;
       if($username!=""){
           $sql_query = "SELECT * FROM hospitals WHERE username='$username'";
           $db->sql($sql_query);
            $result = $db->getResult();
            $num=$db->numRows($result);
            
            if($num==0){
                $isUserNameValid=true;
            }else{
                $error['username'] = " <span class='label label-danger'>Username already exists!</span>";
            }
       }
       
       if ($isUserNameValid && $username!='' && $password!='' && $hospital_name!='' && $hospital_address!='' && $lat!='' && $lng!='' && $about_hospital!='' && $is_active!='') {
           
           $result = $fn->validate_image($_FILES["hospital_image"]);
            // create random image file name
            $string = '0123456789';
            $file = preg_replace("/\s+/", "_", $_FILES['hospital_image']['name']);
            $menu_image = $function->get_random_string($string, 4) . "-" . date("Y-m-d") . "." . $extension;
    
            // upload new image
            $upload = move_uploaded_file($_FILES['hospital_image']['tmp_name'], 'upload/mainhospitals/' . $menu_image);
    
            // insert new data to menu table
            $upload_image = 'upload/mainhospitals/' . $menu_image;
            
            $date= date('Y-m-d H:i:s');
 
            $sql_query = "INSERT INTO hospitals (username,password,hospital_name,hospital_address,lat,lng,about_hospital,image,is_active,created_at,updated_at)VALUES('$username','$password','$hospital_name','$hospital_address','$lat','$lng','$about_hospital','$upload_image','$is_active','$date','$date')";
            $db->sql($sql_query);
            $result = $db->getResult();
            if (!empty($result)) {
                $result = 0;
            } else {
                $result = 1;
            }

            if ($result == 1) {
                
                $error['add_hospital'] = "<section class='content-header'>
                                                <span class='label label-success'>Hospital Added Successfully</span> </section>";
            } else {
                $error['add_hospital'] = " <span class='label label-danger'>Failed</span>";
            }
        }
    }
?>
<section class="content-header">
    <h1>Add Hospital <small><a href='hospitals.php'> <i class='fa fa-angle-double-left'></i>&nbsp;&nbsp;&nbsp;Back to Hospitals</a></small></h1>

    <?php echo isset($error['add_hospital']) ? $error['add_hospital'] : ''; ?>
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

                </div><!-- /.box-header -->
                <!-- form start -->
                <form name="add_category" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">Username</label><i class="text-danger asterik">*</i><?php echo isset($error['username']) ? $error['username'] : ''; ?>
                            <input type="text" class="form-control" id="username" name="username" required onkeyup="checkUsernameAvailability();">
                            <span id="username-status" style="font-weight:bold;"></span>
                        </div>
                         <br />
                        <div class="form-group">
                            <label for="exampleInputEmail1">Password</label><i class="text-danger asterik">*</i><?php echo isset($error['password']) ? $error['password'] : ''; ?>
                            <input type="text" class="form-control" name="password" required>
                        </div>
                          <br />
                        <div class="form-group">
                            <label for="exampleInputEmail1">Hospital Name</label><i class="text-danger asterik">*</i><?php echo isset($error['hospital_name']) ? $error['hospital_name'] : ''; ?>
                            <input type="text" class="form-control" name="hospital_name" required>
                        </div>
                           <br />
                        <div class="form-group">
                            <label for="hospital_address">Hospital Address</label><i class="text-danger asterik">*</i>
                            <?php echo isset($error['hospital_address']) ? $error['hospital_address'] : ''; ?>
                            
                            <!-- Address Autocomplete Input -->
                            <input type="text" id="hospital_address" class="form-control" name="hospital_address" required placeholder="Enter hospital address">
                            
                            <!-- Hidden Fields to Store Latitude & Longitude -->
                            <input placeholder="Lat" id="lat" name="lat">
                            <input placeholder="Lng" id="lng" name="lng">
                        </div>
                         <br />
                        <div class="form-group">
                                <label for="exampleInputEmail1">Hospital Description</label> <i class="text-danger asterik">*</i><?php echo isset($error['about_hospital']) ? $error['about_hospital'] : ''; ?>
                                <textarea type="text" class="form-control" rows="5" name="about_hospital" required></textarea>
                        </div>
                         <br />
                         
                         <div class="form-group">
                                <label for="exampleInputFile">Main Image</label><i class="text-danger asterik">*</i><?php echo isset($error['hospital_image']) ? $error['hospital_image'] : ''; ?>
                            <input type="file" name="hospital_image" onchange="readURL(this);" accept="image/png,  image/jpeg" id="hospital_image" required/>
                            
                                <img id="blah" src="#" alt="" />

                            </div>
                          <br />
                          
                          
                         <div class="form-group">
                                    <label for="is_active">Active</label><i class="text-danger asterik">*</i>
                                <select name="is_active" id="is_active" class="form-control" required>
                                    <option value="">Select Option</option>
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                            </div>
                            
                                <br />
                    
                    </div>
                  
                    <!-- /.box-body -->

                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary" name="btnAdd">Add</button>
                        <input type="reset"  onClick="refreshPage()" class="btn-warning btn" value="Clear" />
                    </div>

                </form>

            </div><!-- /.box -->
        </div>
    </div>
</section>

<div class="separator"> </div>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDkTDMXqZFjCYkpa1QPWCsZocpTlPcXvBk&libraries=places"></script>

<script>
    function initAutocomplete() {
        var input = document.getElementById("hospital_address");
        var autocomplete = new google.maps.places.Autocomplete(input, { types: ['geocode','establishment'] });

        autocomplete.addListener("place_changed", function () {
            var place = autocomplete.getPlace();
            
            if (!place.geometry) {
                console.log("No location available for this place.");
                return;
            }

            // Extract latitude and longitude
            document.getElementById("lat").value = place.geometry.location.lat();
            document.getElementById("lng").value = place.geometry.location.lng();
        });
    }

    // Initialize Autocomplete when the page loads
    google.maps.event.addDomListener(window, "load", initAutocomplete);
   
    
</script>

<script>
function checkUsernameAvailability() {
    const username = document.getElementById("username").value;
    const statusSpan = document.getElementById("username-status");

    if (username.length < 3) {
        statusSpan.innerHTML = "";
        return;
    }

    fetch('check-username.php?username=' + encodeURIComponent(username))
        .then(response => response.json())
        .then(data => {
            if (data.status === 'available') {
                $("button[name='btnAdd']").attr("disabled", false);
                statusSpan.innerHTML = "<span style='color:green;'>Username is available ✔</span>";
            } else {
                $("button[name='btnAdd']").attr("disabled", true);
                statusSpan.innerHTML = "<span style='color:red;'>Username already exists ✘</span>";
            }
        })
        .catch(error => {
            console.error("Error:", error);
            $("button[name='btnAdd']").attr("disabled", true);
            statusSpan.innerHTML = "<span style='color:red;'>Check failed</span>";
        });
}
</script>

<script>
    function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    $('#blah')
                        .attr('src', e.target.result)
                        .width(150)
                        .height(200);
                };

                reader.readAsDataURL(input.files[0]);
            }
        }
</script>
<!--code for page clear-->
<script>
    function refreshPage(){
    window.location.reload();
} 
</script>
<?php $db->disconnect(); ?>
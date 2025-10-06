
<?php

if (isset($_GET['id'])) {
    $id = $db->escapeString($_GET['id']);
    
    $sql_query = "SELECT * FROM users WHERE id =" . $id;
    $db->sql($sql_query);
    $user = $db->getResult();
    $num = $db->numRows($user);
    if($num==0 || $user[0]['type']!='GRAM-MITRA'){
        ?>
        <script>
           window.location="users.php";
        </script>
        <?php
    }
    $user=$user[0];
}

?>

<section class="content-header">
    <h1>Users /<small><a href="home.php"><i class="fa fa-home"></i> Home</a></small></h1>
  
</section>

    <!-- Main content -->
    <section class="content">
        <!-- Main row -->
        <div class="row">
            <!-- Left col -->
            <div class="col-xs-12">
                <div class="box">
                    <?php if(isset($_GET['id'])){ ?>
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo $user['name']."' connections (Gramins)"; ?></h3>
                    </div><!-- /.box-header -->
                    <?php } ?>
                    <div  class="box-body table-responsive">
                    <table id='users_table' class="table table-hover" data-toggle="table" data-url="api-firebase/get-bootstrap-table-data.php?table=users<?php if(isset($_GET['id'])){ echo '&id='.$id;} ?>" data-page-list="[5, 10, 20, 50, 100, 200,500,1000]" data-show-refresh="true" data-show-columns="true" data-side-pagination="server" data-pagination="true" data-search="true" data-trim-on-search="false" data-filter-control="true" data-query-params="queryParams" data-sort-name="id" data-sort-order="desc" data-show-export="true" data-export-types='["txt","csv"]' data-export-options='{
                            "fileName": "users-list-<?= date('d-m-Y') ?>",
                            "ignoreColumn": ["operate"] 
                        }'>
                            <thead>
                                <tr>
                                    
                                    <th  data-field="id" data-sortable="true">ID</th>
                                    <th data-field="name" data-sortable="true">Name</th>
                                    <th  data-field="mobile" data-sortable="true">Mobile Number</th>
                                    <th  data-field="password" data-sortable="true"> Password</th>
                                    <th  data-field="occupation" data-sortable="true">Occupation</th>
                                    <th  data-field="gender" data-sortable="true"> Gender</th>
                                    <th  data-field="address" data-sortable="true">Address</th>
                                    <th  data-field="village" data-sortable="true">Village</th>
                                    <th  data-field="pincode" data-sortable="true">Pincode</th>
                                    <th  data-field="district" data-sortable="true">District</th>
                                    <th  data-field="gst" data-sortable="true">GST Number</th>
                                    <th  data-field="balance" data-sortable="true">Balance</th>
                                    <th  data-field="gram_mitra_id" data-sortable="true">Gram Mitra ID</th>
                                    <th  data-field="type" data-sortable="true">Type</th>
                                    <th  data-field="verification_status" data-sortable="true">Verification Status</th>
                                    <th  data-field="registration_date" data-sortable="true">Registration Date</th>
                                    <th  data-field="operate" data-events="actionEvents">Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
            <div class="separator"> </div>
        </div>
        
        <div class="modal fade" id="exampleModal" role="dialog" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        
                        <h4 class="modal-title" id="exampleModalLabel">Add Balance</h4>

                    </div>
                    <form method="POST">
                        <input type="text" style="display:none;" class="form-control" id="uid" name="uid">

                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="add-balance" class="col-form-label">Balance:</label>
                                <input type="number" class="form-control" name="add-balance" id="add-balance">
                            </div>
                                <div style="display:flex;flex-direction:row;margin-top:20px;justify-content: space-around;">
                                    <div class="form-check">
                                      <input class="form-check-input" type="radio" name="balance-type" value="0" id="balance-type" checked>
                                      <label class="form-check-label" for="flexRadioDefault1">
                                        Add Balance
                                      </label>
                                    </div>
                                    <div class="form-check">
                                  <input class="form-check-input" type="radio" name="balance-type" value="1" id="balance-type">
                                  <label class="form-check-label" for="flexRadioDefault2">
                                    Deduct Balance
                                  </label>
                                </div>
                                </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" name="change-user-status" class="btn btn-primary">Confirm</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
          <div class="modal fade" id="exampleModalAddGift" role="dialog" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        
                        <h4 class="modal-title" id="exampleModalLabel">Add Gift</h4>

                    </div>
                    <form method="POST">
                        <input type="text" style="display:none;" class="form-control" id="uid" name="uid">

                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="add-balance" class="col-form-label">Gift Balance:</label>
                                <input type="number" class="form-control" name="add-balance" id="add-balance">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" name="change-user-gift-added" class="btn btn-primary">Confirm</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        
        <div class="modal fade" id="bankDetailModal" role="dialog" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        
                        <h4 class="modal-title" id="exampleModalLabel">Bank Details</h4>

                    </div>
                    <form method="POST">
                        <input type="text" style="display:none;" class="form-control" id="uid" name="uid">

                        <div class="modal-body">
                            <div class="modal-body">
                            <div class="mb-3">
                                <label class="col-form-label">Account Name:</label>
                                <p id="account-name"><strong></strong></p>
                            </div>
                            <div class="mb-3">
                                <label class="col-form-label">Account Number:</label>
                                <p id="account-number"><strong></strong></p>
                            </div>
                            <div class="mb-3">
                                <label class="col-form-label">IFSC Code:</label>
                                <p id="ifsc-code"><strong></strong></p>
                            </div>
                        </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        
        <div class="modal fade" id="gramMitraModal" role="dialog" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        
                        <h4 class="modal-title" id="exampleModalLabel">Gram Mitra ID</h4>

                    </div>
                    <form method="POST">
                        <input type="text" style="display:none;" class="form-control" id="uid" name="uid">

                        <div class="modal-body">
                            <div class="modal-body">
                            <div class="mb-3">
                                <label class="col-form-label">Gram Mitra ID:</label>
                                <input type="number" class="form-control" name="grammitraid" id="grammitraid">
                            </div>
                        </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" name="change-grammitraid" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    
    <?php
    
        include_once('library/class.phpmailer.php');
        
    
    if(isset($_POST['change-grammitraid']) && isset($_POST['uid']) && isset($_POST['grammitraid'])){
        $uid=$_POST['uid'];
        $gramMitraId=$_POST['grammitraid'];
        
        if($gramMitraId==null || $gramMitraId==""){
             $sql_query = "UPDATE users SET gram_mitra_id=NULL WHERE id =  $uid";
        }else{
            $sql_query = "UPDATE users SET gram_mitra_id='$gramMitraId' WHERE id =  $uid";
        }
        
        $db->sql($sql_query);
        $update_result = $db->getResult();
        if (!empty($update_result)) {
            $update_result = 0;
        } else {
            $update_result = 1;
        }


        if ($update_result == 1) {    
        ?>
            <script>
                window.location.replace("users.php");
            </script>
       <?php } else { ?>
            <script>
            alert("Failed to update");
            </script>
        <?php }
    }    
    
    if(isset($_POST['change-user-status'])&&isset($_POST['uid'])&&isset($_POST['add-balance'])){
        $uid=$_POST['uid'];
        $addBalance=$_POST['add-balance'];
        $balanceType=$_POST['balance-type'];
        
        if($balanceType=="0"){
            $sql_query = "UPDATE users SET balance=(balance+$addBalance) WHERE id =  $uid";
        }else{
            // $sql_query = "SELECT * FROM users WHERE id =" . $uid;
            // $db->sql($sql_query);
            // $res = $db->getResult();
            // if($res[0]['balance']-$addBalance<0){
            //     $sql_query = "UPDATE users SET balance=0 WHERE id =  $uid";
            // }else{
                $sql_query = "UPDATE users SET balance=(balance-$addBalance) WHERE id =  $uid";
            // }
            
        }
        

        $db->sql($sql_query);
        $update_result = $db->getResult();
        if (!empty($update_result)) {
            $update_result = 0;
        } else {
            $update_result = 1;
        }


        if ($update_result == 1) {    
        ?>
            <script>
                window.location.replace("users.php");
            </script>
       <?php } else { ?>
            <script>
            alert("Failed to update");
            </script>
        <?php }

    }

     if(isset($_POST['change-user-gift-added'])&&isset($_POST['uid'])&&isset($_POST['add-balance'])){
        $uid=$_POST['uid'];
        $addBalance=$_POST['add-balance'];
      
        $sql_query = "UPDATE users SET balance=(balance+$addBalance), discount_balance=(discount_balance+$addBalance) WHERE id =  $uid";
            
        $db->sql($sql_query);
        $update_result = $db->getResult();
        if (!empty($update_result)) {
            $update_result = 0;
        } else {
            $update_result = 1;
        }


        if ($update_result == 1) {    
        ?>
            <script>
                window.location.replace("users.php");
            </script>
       <?php } else { ?>
            <script>
            alert("Failed to update");
            </script>
        <?php }

    }

    if(isset($_GET['uid'])){
        $uid=$_GET['uid'];

        $sql_query = "UPDATE users SET is_verified='1' WHERE id =  $uid";
        $db->sql($sql_query);
            $update_result = $db->getResult();
        if (!empty($update_result)) {
            $update_result = 0;
        } else {
            $update_result = 1;
        }

        if ($update_result == 1) {
            
            $sql_query = "SELECT * FROM users WHERE id =" . $uid;
            $db->sql($sql_query);
            $res = $db->getResult();
            
            $mail=new PHPMailer();
            
            $mail->Host = 'smtpout.secureserver.net';
            $mail->SMTPAuth = true;
            $mail->Username = 'prabal@smartgram.co';
            $mail->Password = 'Abc123def';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 465;
            
            $mail->setFrom('prabal@smartgram.co', 'SmartGram');
            $mail->addReplyTo('prabal@smartgram.co', 'SmartGram');
            $mail->addAddress($res[0]['email'], $res[0]['name']);
            
            
            $mail->Subject = 'Gram Mitra Verification - SmartGram';
            $mail->isHTML(true);
            $mailContent = "<h5>Thanks for signing up at SmartGram</h5>
                <p>Your account is now verified and you can use your login credentials to signin to GramMitra</p><br><br><p>SmartGram</p><p>Ghaziabad, India</p>";
            $mail->Body = $mailContent;
            $mail->send();
        
        ?>
            <script>
                window.location.replace("users.php");
            </script>
       <?php } else { ?>
            <script>
            alert("Failed to verify");
            </script>
        <?php }
    }
    
    ?>

<script>
    $('#seller_id').on('change', function() {
        $('#products_table').bootstrapTable('refresh');
    });
    $('#community').on('change', function() {
        $('#users_table').bootstrapTable('refresh');
    });
    
    var isPageLoaded=false;

    $(document).ready(function () {
        var current_page=localStorage.getItem("user_page");
        
        $("#users_table").on("load-success.bs.table", function () {
            if(!isPageLoaded){
                isPageLoaded=true;
                $('#users_table').bootstrapTable('selectPage',current_page);
            }

        });
        
        $('#exampleModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget)
            var id = button.data('id')

            var modal = $(this)
            modal.find('#uid').val(id)
        });
        

         $('#exampleModalAddGift').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget)
            var id = button.data('id')

            var modal = $(this)
            modal.find('#uid').val(id)
        });
        

        $('#gramMitraModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget)
            var id = button.data('id')
            var gramMitraId = button.data('grammitraid')


            var modal = $(this)
            modal.find('#uid').val(id);
            modal.find('#grammitraid').val(gramMitraId);
        });
        
        $('#bankDetailModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget)
            var accountname = button.data('account-name')
            var accountnumber = button.data('account-number')
            var ifsccode = button.data('ifsc-code')

            var modal = $(this)
            modal.find('#account-name').html(accountname);
            modal.find('#account-number').html(accountnumber);
            modal.find('#ifsc-code').html(ifsccode);
        });
        
        $("#users_table").on("page-change.bs.table", function () {
            
            var current_page = $('#users_table').bootstrapTable('getOptions').pageNumber;
        
            localStorage.setItem("user_page",current_page);
        });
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

    function delete_user(id){
        var ask=confirm("Are you sure want to delete user?")
        if(ask){
            window.location="delete-user.php?id="+id;
        }
    }
</script>
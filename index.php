<?php
session_start();
include_once("base/main_base.php");


$user_details = array();
$_SESSION['payout_success'] =null;
$_SESSION['form_error'] =array();


$result1 =Get_UserCount();  //print_r($result1);
if($_SERVER["REQUEST_METHOD"]=="POST") 
{  
    $_SESSION['form_error'] =array();
    if (isset($_POST['btn_add_usr'])) 
    {  
        if (empty($_POST["name"]) || empty($_POST["email"]) || empty($_POST["parent_id"])) 
        {
            $_SESSION['form_error'][] = "<span class='text-danger' >please check all input values</span>";
        }
        else
        {
            $name = validate($_POST['name']);
            $email = validate($_POST['email']);
            $ref_id = validate($_POST['parent_id']);
        }
            $count = $result1[0]['user_count'];
           
        if ($count > 0) {
            $user_id = 'AFPS'. ($count + 1);
           
        }
 
        $rs=SaveUser($user_id);// print_r($rs);
        if ($rs['Error_code']==1) 
        {  
            $color="firebrick";
            $msg=$rs['Error_message'];
        }
        else
        {
            $color="green";
            $msg=$rs['Error_message'];
        }
        if ($_SESSION['form_error']) {
             header("Location: http://localhost/Payout-System/registration.php");
          
        }
        else
        {
            //unset($_POST);
            $_SESSION['form_error'] =array();
             header("Location: http://localhost/Payout-System/index.php");
        }
    }
    if (isset($_POST['add_sale'])) 
    {  //echo "HOOOOOOOOOOOO";
       $rs=Save_Commision();
       //print_r($rs);
        // unset($_POST);
         header("Location: http://localhost/Payout-System/index.php");
    }

 }

$result3 =GetUsrCommision();// print_r($result3);


?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Affiliate Dashboard</title>
   <link href="css/bootstrap.css" rel="stylesheet">
</head>


<body class="bg-light">
    <div class="d-flex">
    <?php include_once("navbar.php"); ?>

  <div class="container mt-4  flex-grow-1 p-3"]>
 
  
     <div class="container-fluid">
        <div class="row">
            <div class="col-md-10 mt-3"><h2>Affliate Users</h2></div>
            <div class="col-md-2 mt-5 mb-2">
            <a href="registration.php" target="_blank" rel="noopener noreferrer" class="btn btn-primary">ADD Users</a>
        </div>
        <?php  if(count($result3)>0) { ?>
        <table class="table table-striped mb-0 table-responsive">
            <thead>
                <th>User ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Direct Parent</th>
                <th>Sales Amount</th>
                <th>Commision</th>
                <th>Add Sales</th>
            </thead>
            <tbody>
          <tbody>
        <?php
        for ($i = 0; $i < count($result3); $i++) {
        ?>
            <tr>
                <td><?php echo $result3[$i]['user_id']; ?></td>
                <td><?php echo $result3[$i]['name']; ?></td>
                <td><?php echo $result3[$i]['email']; ?></td>
                <td><?php echo $result3[$i]['ref_id']; ?></td>
                <td><?php echo number_format((float)$result3[$i]['amount'], 2, '.', ''); ?></td>
                <td><?php echo number_format((float)$result3[$i]['commision'], 2, '.', ''); ?></td>
                <td>
                    <?php if ($result3[$i]['type'] == "U") { ?>
                        <button type="button" class="btn btn-success add_commision_btn" 
                        id="add_commision_btn"  data-bs-toggle="modal" data-bs-target="#add_commision"
                         data-id="<?php echo $result3[$i]['user_id']; ?>">
                        Add Sales</button>
                    <?php } ?>
                </td>
            </tr>
        <?php
        }
        ?>
        </tbody>
        </table>
        <?php  }else{
            echo "NO Records Found . Please Add ADMIN or Head ID First.";
        } ?>
    </div>

</body>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
<div class="modal fade add_commision" id="add_commision">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Add Sales Details</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
            <div>
                <h6>User ID:</h6>
                <input type="text" id="suser_id" class="form-control suser_id"  disabled>
            </div>
            <div>
            <h6>Please Enter sales amount:</h6>
                <input type="hidden"  class="form-control" id="suserid" name="suserid" >
                <input type="number" name="amount" min=0 class="form-control" id="amount" required>
            </div>
      </div>
      <div class="modal-footer">
        <input type="submit" class="btn btn-primary" value="Add Sale" name="add_sale">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>
</form>
<script>
    <?php if ($_SESSION['payout_success']==1) { ?>
        alert('Commision distributed to affiliates');
    <?php 
        header("Location: http://localhost/Payout_System-1/index.php");
    } ?>
    </script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $('.add_commision_btn').click(function() {
        let userId = $(this).data('id');   
        $('#suser_id').val(userId);       
        $('#suserid').val(userId);        
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</html>
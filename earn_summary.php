<?php
include_once("base/main_base.php");

$user_details = array();
$_SESSION['payout_success'] =null;
$_SESSION['form_error'] =array();

$result1 =Get_UserCount();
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
    <h2 class="mb-3">Earnings Summary</h2>

    <!-- <div class="card mb-4">
      <div class="card-body">
       
      </div>
    </div> -->

<?php

$totalEarnings = 0;
$levels = [
    1 => 0,
    2 => 0,
    3 => 0,
    4 => 0,
    5 => 0
];


for ($i = 0; $i < count($result3); $i++) {
    $amount = (float)$result3[$i]['amount'];
    $level  = (int)$result3[$i]['ref_id']; 

    $totalEarnings += $amount;

 
    if (isset($levels[$level])) 
    {
        $levels[$level] += $amount;
    }
}
?>

<div class="row">
  <div class="col-md-6">
    <div class="card mb-4">
      <div class="card-header"></div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">
          <strong>Total Earnings:</strong> ₹<?php echo number_format($totalEarnings, 2); ?>
        </li>
        <?php foreach ($levels as $level => $amount) { ?>
          <li class="list-group-item">
            <strong>Level <?php echo $level; ?>:</strong> ₹<?php echo number_format($amount, 2); ?>
          </li>
        <?php } ?>
      </ul>
    </div>
  </div>
</div>

</body>
</html>
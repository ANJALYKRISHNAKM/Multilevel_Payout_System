<?php

// echo "Request method: " . $_SERVER["REQUEST_METHOD"];
// print_r($_POST);

session_start();
 include_once("base/main_base.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Affiliate Signup</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow">
          <div class="card-body">
             <h2>Page To Add Affiliate Sales Members</h2>
                    <form action="index.php" method="POST">
                    <?php
                    if ($_SESSION['form_error'])
                    {
                      print_r($_SESSION['form_error']);
                    }
                ?>
              <div class="mb-3">
                <input type="text" class="form-control" name="name" placeholder="Full Name" required>
              </div>
              <div class="mb-3">
                <input type="email" class="form-control" name="email" placeholder="Email" required>
              </div>
             
              <div class="mb-3">
               
                <select name="parent_id" id="parent_id" class="form-control">
                    <option value="">Select Referral ID</option>
                    <?php 
                    $result = User(); 
                    if (!empty($result)) {
                        for ($i = 0; $i < count($result); $i++) { ?>
                            <option value="<?= htmlspecialchars($result[$i]['id']) ?>">
                                <?= htmlspecialchars($result[$i]['user_id']) ?>
                            </option>
                        <?php }
                    } ?>
                  </select>

    
              </div>
              <button type="submit" value="register"  name="btn_add_usr"class="btn btn-success w-100">Register</button>
              
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
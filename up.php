<?php
 include "conn.php";

 if(isset($_POST['up'])){
    $ed_id = $_POST['ed_id'];
    $ed_nm = $_POST['ed_nm'];
    $ed_ag = $_POST['ed_age'];
    $ed_bd = $_POST['ed_bd'];
 }

 if(isset($_POST['upd'])){
   $up_id = $_POST['up_id'];
   $up_nm = $_POST['up_name'];
   $up_ag = $_POST['up_age'];
   $up_bd = $_POST['up_bd'];


   mysqli_query($conn,"UPDATE info SET nm='$up_nm',bd='$up_bd' WHERE id=$up_id");
   header('Location: array.php');
 }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link rel="stylesheet" href="bootstrap-5.3.3-dist/css/bootstrap.min.css">
            <link rel="stylesheet" href="fontawesome-free-7.0.1-web/css/all.min.css">
</head>
<body>
    <div class="container position-relative">
        <button class="btn btn-primary position-absolute start-0"><a href="array.php" class="text-light text-decoration-none"><i class="fa-solid fa-arrow-left me-2"></i>Back</a></button>
        <div class="card mx-auto text-center mt-2" style="width:480px;">
            <div class="card-header">
                <div class="fw-bold h4">Edit Users</div>
            </div>
            <div class="card-body">
               <form class="was-validated" method="post" action="<?= $_SERVER['PHP_SELF']?>">
                  <div class="row">
                    <div class="col-4">
                        <div class="form-floating">
                            <input type="text" class="form-control" name="up_id" id="id_in" placeholder="id" value ="<?= $ed_id?>" readonly>
                            <label for="id_in" class="form-label">ID</label>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="form-floating">
                            <input type="text" class="form-control" name="up_name" id="nm_in" placeholder=" " value="<?= $ed_nm?>" required>
                            <label for="nm_in" class="form-label">Name</label>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-floating">
                            <input type="text" class="form-control mt-2" name="up_age" id="ag_in" placeholder=" " value="<?= $ed_ag?>" readonly>
                            <label for="ag_in" class="form-label">Age</label>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="form-floating">                       
                            <input type="date" class="form-control mt-2" name="up_bd" id="bd_in" placeholder=" " value="<?= $ed_bd?>" required>
                            <label for="bd_in" class="form-label">Birthdate</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success mt-4 mx-auto" style="width: 95%;" name="upd"><i class="fa-solid fa-plus me-2"></i>Update student</button>
                  </div>
               </form>
            </div>
        </div>
    </div>
</body>
      <script  src="bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js"></script>

</html>
<?php 
 session_start();
 include "conn.php";

 if(!isset($_SESSION['arr'])){
    $_SESSION['arr'] = [];
 }
$bdf = "";
 if(isset($_POST['add'])){
//  $_SESSION['id'] = $_POST['id'];
 $nm = $_POST['name'];
 $bds = $_POST['bday'];
//  $_SESSION['age'] = $_POST['age'];
//  $_SESSION['bday'] = $_POST['bday'];

//  $id = $_SESSION['id'];
//  $nm = $_SESSION['name'];
// //  $ag = $_SESSION['age'];
//  $bd = $_SESSION['bday'];
 
//  $frmt =  date("F j, Y", strtotime($bd));

$bd = new DateTime($bds);
// $bdf = $bd->format('m-d-Y');
$d_now = new DateTime();
$init = $d_now->diff($bd);
$ag = "$init->y";

mysqli_query($conn, "INSERT INTO info(nm, age,bd)VALUES('$nm',$ag,'$bds')");


//  $_SESSION['arr'][] = ['id'=>$id,'nm'=>$nm,'ag'=>$ag,'bd'=>$frmt];

    echo "<script>window.location.href='array.php'</script>";
 }

var_dump($bdf);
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
                <div class="fw-bold h4">Add Student</div>
            </div>
            <div class="card-body">
               <form class="was-validated" method="post" action="<?= $_SERVER['PHP_SELF']?>">
                  <div class="row">
                    <div class="col-4">
                        <div class="form-floating">
                            <input type="text" class="form-control" name="id" id="id_in" placeholder="id" disabled>
                            <label for="id_in" class="form-label">ID</label>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="form-floating">
                            <input type="text" class="form-control" name="name" id="nm_in" placeholder=" " required>
                            <label for="nm_in" class="form-label">Name</label>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-floating">
                            <input type="text" class="form-control mt-2" name="age" id="ag_in" placeholder=" " disabled>
                            <label for="ag_in" class="form-label">Age</label>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="form-floating">                       
                            <input type="date" class="form-control mt-2" name="bday" id="bd_in" placeholder=" " required>
                            <label for="bd_in" class="form-label">Birthdate</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success mt-4 mx-auto" style="width: 95%;" name="add"><i class="fa-solid fa-plus me-2"></i>Add student</button>
                  </div>
               </form>
               <?php 

               ?>
            </div>
        </div>
    </div>
</body>
      <script  src="bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js"></script>

</html>
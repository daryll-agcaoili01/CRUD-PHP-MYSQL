<?php
session_start();
include "read.php";
include "conn.php";
 if(!isset($_SESSION['arr'])){
    $_SESSION['arr'] = [];
 }
 $lay = $_POST['layout']??"table";
 $arr = $_SESSION['arr'];



 $_SESSION['def_id'] = 86319;
 $_SESSION['def_nm'] = "Daryll";
 $_SESSION['def_ag'] = 21;
 $_SESSION['def_bd'] = "2004-06-02";

 $def_id = $_SESSION['def_id'];
 $def_nm = $_SESSION['def_nm'];
 $def_ag = $_SESSION['def_ag'];
 $def_bd = $_SESSION['def_bd'];

 if(isset($_POST['yes_del'])){
   mysqli_query($conn,"TRUNCATE TABLE info");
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
<div class="container">
<table class="table">
    <tr class="py-2">
        <td colspan="4">
            <h4 class="text-center">Registered Student</h5>
        </td>
    </tr>
    <tr>
        <td colspan="4" class="">
            <div class="d-flex">
                <div class="l d-flex" style="gap: 4px;">
                    <form method="post" class="d-flex">
                        <input type="hidden" name="layout" value="table">
                        <button type="submit" class="btn <?= ($lay == 'table')?"btn-dark":"btn-secondary"?>"><i class="fa-solid fa-table"></i></button>
                    </form>
                    <form method="post" class="d-flex">
                        <input type="hidden" name="layout" value="grid">
                        <button type="submit" class="btn <?= ($lay == 'grid')?"btn-dark":"btn-secondary"?>"><i class="fa-brands fa-buromobelexperte"></i></button>
                    </form>
                </div>
                <div class="r d-flex ms-auto" style="gap: 4px;">
                    <button class="btn btn-danger" data-bs-target="#mod_ref" data-bs-toggle="modal"><i class="fa-solid fa-refresh"></i></button>
                    <button class="btn btn-success">
                       <a href="addSt.php"><i class="fa-brands fa-plus fw-bolder text-light"></i></a>
                    </button>
                </div>
                
            </div>
        </td>
    </tr>
</table>
    <?php if($lay == "table"):?>
    <table class="table">
    <tr class="fw-bold">
        <td>ID</td>
        <td>Name</td>
        <td>Age</td>
        <td>Birthdate</td>
        <td>Action</td>
    </tr>
    <!-- <tr class="<?= $n?>">
        <td><?= $def_id?></td>
        <td><?= $def_nm?></td>
        <td><?= $def_ag?></td>
        <td><?= $def_frmt?></td>
        <td colspan="">
         <form action="array.php" method="post">
             <button type="submit" class="btn btn-warning"  name="up">
                 <i class="fa-solid fa-pen-to-square"></i>
                </button>
         </form>
         <form action="<?= $_SERVER['PHP_SELF']?>" method="post">
             <button type="submit" class="btn btn-danger" name="def_del">
                 <i class="fa-solid fa-trash"></i>
                </button>
        </form>
      </td>
    </tr> -->
   <?php 
    while($arr = mysqli_fetch_assoc($r)){
        $def_frmt =  date("F j, Y", strtotime($arr['bd']));?>
    <tr class="">
        <td><?= $arr['id']?></td>
        <td><?= $arr['nm']?></td>
        <td><?= $arr['age']?></td>
        <td><?= $def_frmt?></td>
        <td colspan="" class="d-flex">
         <form action="up.php" method="post">
            <input type="hidden" name="ed_id" value="<?= $arr['id']?>">
            <input type="hidden" name="ed_nm" value="<?= $arr['nm']?>">
            <input type="hidden" name="ed_age" value="<?= $arr['age']?>">
            <input type="hidden" name="ed_bd" value="<?= $arr['bd']?>">
             <button class="btn btn-warning"  name="up">
                 <i class="fa-solid fa-pen-to-square"></i>
                </button>
         </form>
         <form action="del.php" method="post" class="ms-2">
            <input type="hidden" name="hid_del" value="<?= $arr['id']?>">
             <button type="submit" class="btn btn-danger" name="del"">
                 <i class="fa-solid fa-trash"></i>
                </button>
        </form>

      </td>
    </tr>
    <?php }?>
    <?php else:?>
 <div class="row">
     <!-- <div class="col-4 mt-3">
        <div class="card">
            <div class="card-body position-relative">
                <div class="h4"><?= $def_id?></div>
                <div class="card-title h5"><?= $def_nm?></div>
                <div><?= $def_frmt?></div>
                <div class="card-text d-flex justify-content-between"><div><?= $def_ag?> years old</div></div>
                <form action="<?= $_SERVER['PHP_SELF']?>" method="post">
                  <button class="btn btn-danger position-absolute" style="right: 12px;top:12px;" name="def_del">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </form>
            </div>
        </div>
     </div> -->
   <?php while($arr = mysqli_fetch_array($r)){
    $def_frmt =  date("F j, Y", strtotime($arr['bd']));?>
    <div class="col-4 mt-3">
        <div class="card">
            <div class="card-body position-relative">
                <div class="h4"><?= $arr['id']?></div>
                <div class="card-title h5"><?= $arr['nm']?></div>
                <div><?= $def_frmt?></div>
                <div class="card-text d-flex justify-content-between"><div><?= $arr['age']?> years old</div></div>
         <form action="up.php" method="post" class="position-absolute" style="right: 63px;top:12px;">
            <input type="hidden" name="ed_id" value="<?= $arr['id']?>">
            <input type="hidden" name="ed_nm" value="<?= $arr['nm']?>">
            <input type="hidden" name="ed_age" value="<?= $arr['age']?>">
            <input type="hidden" name="ed_bd" value="<?= $arr['bd']?>">
             <button type="submit" class="btn btn-warning"  name="up">
                 <i class="fa-solid fa-pen-to-square"></i>
                </button>
         </form>
         <form action="del.php" method="post" class="ms-2 position-absolute"  style="right: 12px;top:12px;">
            <input type="hidden" name="hid_del" value="<?= $arr['id']?>">
             <button type="submit" class="btn btn-danger" name="del">
                 <i class="fa-solid fa-trash"></i>
                </button>
        </form>
            </div>
        </div>
    </div>
    <?php }?>
 </div>
<?php endif?>
    </table>
    <table class="table">
    <tr>
        <td colspan="5" class="w-100">
            <div class="d-flex">
                <div class="l d-flex" style="gap: 4px;">
                    <form method="post" class="d-flex">
                        <input type="hidden" name="layout" value="table">
                        <button type="submit" class="btn <?= ($lay == 'table')?"btn-dark":"btn-secondary"?>"><i class="fa-solid fa-table"></i></button>
                    </form>
                    <form method="post" class="d-flex">
                        <input type="hidden" name="layout" value="grid">
                        <button type="submit" class="btn <?= ($lay == 'grid')?"btn-dark":"btn-secondary"?>"><i class="fa-brands fa-buromobelexperte"></i></button>
                    </form>
                </div>
                <div class="r d-flex ms-auto" style="gap: 4px;">
                    <button class="btn btn-danger" data-bs-target="#mod_ref" data-bs-toggle="modal"><i class="fa-solid fa-refresh"></i></button>
                    <button class="btn btn-success">
                       <a href="addSt.php"><i class="fa-brands fa-plus fw-bolder text-light"></i></a>
                    </button>
                </div>
                
            </div>
        </td>
        
    </tr>
</table>






<!-- MODAL -->
 <div class="modal fade" id="mod_ref">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <form action="<?= $_SERVER['PHP_SELF']?>" method="post">
              <div class="modal-body">
                  <h3 class="text-center">Are you sure to reset the student list?</h3>
                  <div class="d-flex justify-content-center mt-4">
                      <button class="btn btn-danger me-2" name="yes_del">Yes</button>
                      <button class="btn btn-primary" data-bs-dismiss="modal">No</button>
                 </div>
                </div>
            </form>
        </div>
    </div>
 </div>
</div>

<script src="bootstrap-5.3.3-dist/js/bootstrap.min.js"></script>
</body>
</html>

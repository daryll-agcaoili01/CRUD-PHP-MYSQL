<?php 
if(isset($_POST['gen'])){
    $from =(int) $_POST['from'];
    $to =(int) $_POST['to'];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap-5.3.3-dist/css/bootstrap.min.css">
</head>
<body>
 <div class="container">
        
        <form action="mult.php" method="post" class="was-validated py-3 px-2 shadow" style="width: 380px;margin:0 auto;">
         <div class="p-2 text-bg-dark h3 py-3 text-center">Multiplication Loop</div>
        <input type="number" name="from" value="" min="0" max="100" class="form-control my-1" required>
        <input type="number" name="to" value="" min="0" max="100" class="form-control my-1" required>
        <button class="btn btn-dark w-100 my-1" name="gen">Generate</button>
    </form>
    <div class="row mt-3">
      <?php if(isset($_POST['gen'])){?>
        <?php if($from < $to){?>
            <?php for($i = $from;$i <= $to;$i++){?>
             <?php $color1 = ($i % 2 ==0)?"table-primary":"table-success";?>
             <?php $color2 = ($i % 2 ==0)?"table-dark":"table-secondary";?>
            <div class="col-4">
                <table class="table">
                    <tr class="p-3 <?= $color1?>">
                        <th>Table of <?= $i?></th>
                    </tr>
                    <?php for($j=1;$j<=10;$j++){?>
                       <tr class="p-2 <?=$color2?>">
                        <td><?= "$i * $j =". $j*$i?></td>
                       </tr>
                    <?php }?>
                </table>

            </div>
          <?php }?>
        <?php }else{?>
         <div class="sticky-top p-3 bg-danger h4 fw-bold text-center text-light">The value of From must be lower than the value of To!</div>
        <?php }?>
        <?php }?>
    </div>
 </div>
</body>
</html>
<?php
include "conn.php";

if(isset($_POST['del'])){
$h_del = $_POST['hid_del'];
// $h_del1 = $_POST['hid_del1'];

 mysqli_query($conn,"DELETE FROM info WHERE id =$h_del");
 header('Location: array.php');
}
?>
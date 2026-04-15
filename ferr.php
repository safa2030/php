<?php
include('insert.php');
$ID=$_GET['id'];
 mysqli_query($con,"delete from addcard where id=$ID");
header('location:dell.php');

?>
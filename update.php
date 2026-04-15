<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="ind.css">
  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>   update!تعديل منتج</title>
   
</head>
<body>
    <?php
    include('insert.php');
    $ID=$_GET['id'];
    $up = mysqli_query($con,"select * from prod where id =$ID");
    $data = mysqli_fetch_array($up); 
    
    ?>
   <center>
   <div class="main" >
    <form action="up.php" method="post" enctype="multipart/form-data">
    <h2>  تعديل المنتجات</h2>
    <img src="gre.jpg" alt="logo" width="450px">
    <input type="text" name='id' value='<?php echo $data['id']?>'>
    <br>
    <input type="text" name='name'  value='<?php echo $data['name']?>'>
    <br>
        <input type="text" name='price'  value='<?php echo $data['price']?>'>
        <br>
            <input type="file" id="file" name='images' style='display:none;'>
            <label for="file">تحديد صورة المنتج </label>
<button name='update' type='submit' while='40%'>تعديل المنتج</button>
<br><br>
<a href="product.php">عرض جميع المنتجات</a>


           
    </form>
   </div>
   <p>Devloper By SAFA</p>
   

   </dive>
</center>
</body>
</html>

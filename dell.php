<?php
include("insert.php");
$result = mysqli_query($con, "SELECT * FROM addcard");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="ind.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عربتي|منتجاتي </title>
    <style>
        h3{
            font-weight:bold;
        }
        main{
            width: 40%;
            margin-top:30px;
        }
        table{
            box-shadow:1px 1px 10px silver;
        }
    </style>
</head>
<body>
    <center>
        <main class="table">
           <form action="checkout.php" method="post">
<table class="table">
    <thead>
        <tr>
            <th>اختيار</th>
            <th>اسم المنتج</th>
            <th>السعر</th>
            <th>الكمية</th>
            <th>الإجمالي</th>
        </tr>
    </thead>
    <tbody>
                <tbody>
                    <?php while ($row = mysqli_fetch_array($result)) { ?>
                        <tr>
    <td>
        <input type="checkbox" name="products[]" value="<?php echo $row['id']; ?>">
    </td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['price']; ?></td>
    <td>
        <input type="number" name="qty[<?php echo $row['id']; ?>]" value="1" min="1">
    </td>
    <td><?php echo $row['price']; ?></td>
</tr>
                    <?php } ?>
               </tbody>
</table>

<button type="submit" class="btn btn-success">
    شراء المنتجات المحددة
</button>
</form>
        </main>
    </center>

    <script>
        function updateTotal(input, price, totalId) {
            let quantity = input.value;
            let totalCell = document.getElementById(totalId);
            totalCell.textContent = price * quantity;
        }
    </script>
</body>
</html>

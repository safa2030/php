<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

include('insert.php');

$id = $_GET['id'];

mysqli_query($con, "DELETE FROM prod WHERE id=$id");

header("Location: product.php");
exit();
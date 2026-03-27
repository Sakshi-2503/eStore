<?php
include '../config/db.php'; 

$id = $_GET['id'];

$id = intval($id);

mysqli_query($conn, "DELETE FROM products WHERE id=$id");

header("Location: ../product.php"); 
exit;
?>

<?php
include "../config/config.php";

if (!isset($_GET['id'])) die("Không có ID!");

$id = intval($_GET['id']);

mysqli_query($conn, "DELETE FROM products WHERE id=$id");

header("Location: products.php");
exit;
?>

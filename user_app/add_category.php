<?php
session_start();
if (!isset($_SESSION['autherUser'])){
     header("Location: login_page.php"); }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>add category</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
<center>
<h1>add category</h1>
<form action="add_category_logic.php" method="post">
    <input type="text" name="category_name" placeholder="category name"><br>
    <input type="submit" name="add_category" value="add">
</form>
<a href="dashboard.php">go to dashboard</a>
</center>
</body>
</html>

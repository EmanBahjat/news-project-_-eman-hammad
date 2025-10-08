<?php
session_start();
include "ConnectionOnDataBase.php";
if (!isset($_SESSION['autherUser'])){
     header("Location: login_page.php"); }



$SQL= "SELECT * FROM categories";
$result =$connection -> query($SQL);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>view categories</title>
        <link rel="stylesheet" href="style.css">

</head>

<body>
    <center>
        <h1>categories</h1>
        <table>
        <tr>
            <th>category id </th>
            <th>category name</th>
        </tr>

        <?php if ($result -> num_rows != 0 ){
               while ($row = $result -> fetch_assoc()){?>
                    <tr>
                    <td><?php echo $row["id"]; ?></td>
                    <td><?php echo $row["category_name"]; ?></td>
                    </tr>
        <?php } } ?>
        </table>
        <br>
<a href="dashboard.php"> go to dashboard</a>
    </center>
</body>
</html>







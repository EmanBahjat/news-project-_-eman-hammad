<?php
session_start();
include "ConnectionOnDataBase.php";
if (!isset($_SESSION["autherUser"])) {
    header("Location: login.php");
}
$SQL = "SELECT * FROM news  WHERE status = 'active' ORDER BY id ";
$result = $connection->query($SQL);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dashboard</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
<center>
    <h1>Welcome <?php echo $_SESSION["autherUser"]["name"]; ?> ! </h1>

    <a href="add_category.php">add category</a>
    <a href="view_categories.php">view categories</a>
    <a href="add_news.php">add news</a>
    <a href="view_news.php">view news</a>
    <a href="show_deleted_news.php">deleted news</a>
<hr>






    <h2>All The News </h2>
        <?php
        
        if ($result->num_rows != 0 ) {
            while ($row = $result->fetch_assoc()) {?>
            <div class="news">
                <h3><?php echo $row["title"];?></h3>
                <small><?php echo $row["status"];?></small>

                <p><?php echo $row["details"]; ?></p>
                <img src="uploads/<?php echo $row['image']; ?>" width="200" height="150" alt="news image"><br>

            </div><?php
            }
        } 
        
        
        else {?>
            <tr><td colspan="4">no news found</td></tr> <?php
        }
        ?>
</center>
</body>
</html>

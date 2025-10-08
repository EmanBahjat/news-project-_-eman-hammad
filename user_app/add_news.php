<?php
session_start();
include "ConnectionOnDataBase.php";
if (!isset($_SESSION["autherUser"])) {
    header("Location: login.php");
}
$result = $connection->query("SELECT id, category_name FROM categories");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>add news</title>
        <link rel="stylesheet" href="style.css">

</head>
<body>
     <center>
        <h1>add news</h1>
        <form action="add_news_logic.php" method="post" enctype="multipart/form-data"
>

            title: <input type="text" name="title"><br>


            category: <select name="category_id">


            <?php
             if ($result->num_rows != 0 ){ while($category = $result->fetch_assoc()){ ?>
            <option value="<?php echo $category["id"]; ?>"><?php echo $category["category_name"]; ?></option>
            <?php } } ?>
            </select><br>


            details:<br>
            <textarea name="details" cols="50" rows="5"></textarea><br>


            image: <input type="file" name="image"><br>

             status:
            <select name="status">
                <option value="active">active</option>
                <option value="deleted">deleted</option>
            </select><br>
            <input type="submit" name="add_news" value="add">
        </form>
            <br><br><br><a href="dashboard.php">go to dashboard</a>

    </center>
</body>
</html>















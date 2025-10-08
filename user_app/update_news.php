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
    <title>update news</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
     <center>
        <h1>update news</h1>
        <form action="update_news_logic.php" method="post" enctype="multipart/form-data">

            <input type="hidden" name="news_id" value="<?php echo $_GET['id']; ?>">

            title: 
            <input type="text" name="new_title" value="<?php echo $_GET['title']; ?>"><br>

            category: 
            <select name="new_category_id">
            <?php
            if ($result->num_rows != 0 ){
                while($category = $result->fetch_assoc()){ ?>
                <option value="<?php echo $category["id"]; ?>"
                    <?php if($category["id"] == $_GET["category_id"]) echo "selected"; ?>>
                    <?php echo $category["category_name"]; ?>
                </option>
            <?php } } ?>
            </select><br>

            details:<br>
            <textarea name="new_details" cols="50" rows="5"><?php echo $_GET['details']; ?></textarea><br>

            current image:<br>
            <img src="uploads/<?php echo $_GET['image']; ?>" width="150"><br>

            image: 
            <input type="file" name="new_image"><br>
            <input type="hidden" name="old_image" value="<?php echo $_GET['image']; ?>">


            status:
            <select name="new_status">
                <option value="active"   <?php if($_GET['status'] == 'active') echo 'selected'; ?>>active</option>
                <option value="deleted"  <?php if($_GET['status'] == 'deleted') echo 'selected'; ?>>deleted</option>
            </select><br>

            <input type="submit" name="update_news" value="update">
        </form>

        <br><br><br><a href="dashboard.php">go to dashboard</a>
    </center>
</body>
</html>

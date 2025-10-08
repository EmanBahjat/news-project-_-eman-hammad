<?php
session_start();
include "ConnectionOnDataBase.php";
if (!isset($_SESSION["autherUser"])) {
    header("Location: login.php");
}
$SQL = "SELECT * FROM news WHERE status = 'active' ORDER BY id  ";
$result = $connection->query($SQL);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>viwe</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>    
    
    <center>
        <h2>All The News </h2>
    <table >
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Category_id</th>
            <th>User_id</th>
            <th>Imge</th>
            <th>Details</th>
            <th>Status</th>
            <th>operation</th>
        </tr>
        <?php
        if ($result->num_rows != 0 ) {
            while ($row = $result->fetch_assoc()) {?>
                <tr>
                    <td> <?php echo $row["id"] ?></td>
                    <td> <?php echo $row["title"]?></td>
                    <td> <?php echo $row["category_id"] ?></td>
                    <td> <?php echo $row["user_id"] ?></td>
                    <td>
                        <img src="uploads/<?php echo $row['image']; ?>" width="100" height="80" alt="news image">
                    </td>
                    <td> <?php echo $row["details"] ?></td>
                    <td> <?php echo $row["status"] ?></td>
                    <td><a href="update_news.php?
                        id=<?php echo $row['id']; ?>
                        &title=<?php echo urlencode($row['title']); ?>
                        &category_id=<?php echo $row['category_id']; ?>
                        &details=<?php echo urlencode($row['details']); ?>
                        &image=<?php echo urlencode($row['image']); ?>
                        &status=<?php echo $row['status']; ?>">
                        update news</a>
                        <a href="delete_news.php?id=<?php echo $row['id']; ?>">delete news</a></td>
                </tr>
                <?php
            }
        } else {?>
            <tr>
                 <td colspan="8">No news found</td>
            </tr><?php
        }
        ?>
    </table>
    <br><br><br><a href="dashboard.php">go to dashboard</a>

    </center>
</body>
</html>
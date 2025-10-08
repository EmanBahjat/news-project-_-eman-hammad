
<?php
session_start();
include "ConnectionOnDataBase.php";


if (!isset($_SESSION['autherUser'])){
     header("Location: login_page.php"); }
?>
<?php
$id = $_GET["id"];
$SQL= "UPDATE news SET status='deleted' WHERE id=$id";
$result = $connection -> query($SQL);
if($result == true){
    header("location:view_news.php?deleted=true");
}else{
    echo "<h1>deleted failed </h1>";
    echo $connection->error;
}
?>
<?php
session_start();
include "ConnectionOnDataBase.php";

if($connection -> error == false){
    if(isset($_POST["add_news"])){
        $t = $_POST["title"];
        $c   = $_POST["category_id"];
        $d = $_POST["details"];
        $u = $_SESSION["autherUser"]["id"];
        $i = $_FILES["image"]["name"];
        $s = $_POST["status"];

        move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/" . $i);
        
        $SQL= "INSERT INTO news(title, category_id, details, image, user_id, status)
               VALUES ('$t', '$c', '$d', '$i', '$u', '$s')";
        $result = $connection -> query($SQL);
        if($result == true){
           header("location:view_news.php?created=true");
        }else{
            echo "<h1>news add failed </h1>";
            echo $connection->error;
        }
    }
}
?>
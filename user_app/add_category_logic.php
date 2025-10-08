<?php
session_start();
include "ConnectionOnDataBase.php";



if($connection -> error == false){
    if(isset($_POST["add_category"])){


        $c_name = $_POST["category_name"];
        $SQL= "INSERT INTO categories(category_name) VALUES ('$c_name')";


        $result = $connection -> query($SQL);
        if($result == true){
           header("location:view_categories.php?created=true");
        }else{
            echo "<h1>category added failed</h1>";
            echo $connection->error;
        }
    }
}
?>
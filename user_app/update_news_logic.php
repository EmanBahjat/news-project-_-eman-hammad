<?php
session_start();
include "ConnectionOnDataBase.php";

if ($connection->error == false) {
    if (isset($_POST["update_news"])) {

        $i    = $_POST["news_id"];
        $t    = $_POST["new_title"];
        $c    = $_POST["new_category_id"];
        $d     = $_POST["new_details"];
        $s     = $_POST["new_status"];
        $n_m = !empty($_POST["old_image"]) ? $_POST["old_image"] : "";


        if (!empty($_FILES["new_image"]["name"])) {
    $n_m = $_FILES["new_image"]["name"];
    move_uploaded_file($_FILES["new_image"]["tmp_name"], "uploads/" . $n_m);
}
if (empty($n_m)) {
    $n_m = $_POST["old_image"];
}


        $SQL = "UPDATE news 
                SET title='$t', category_id='$c', details='$d', image='$n_m', status='$s'
                WHERE id=$i";

        $result = $connection->query($SQL);

        if ($result == true) {
            header("Location: view_news.php?updated=true");
            
        } else {
            echo "<h1>update failed</h1>";
            echo $connection->error;
        }
    }
}
?>

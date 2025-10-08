<?php  
session_start();
include "ConnectionOnDataBase.php";


if($connection -> error == false){


    if(isset($_POST["login"])){
        $em=$_POST["email"];
        $ps=$_POST["password"]; 
        $SQL = "SELECT * FROM users WHERE email='$em'";
        $result = $connection -> query($SQL);
        // print_r($result)  ;


        
         if( $result ->num_rows > 0 ){
            $DATA= $result->fetch_assoc();
             if (password_verify($ps,$DATA["password"])){
                $_SESSION["autherUser"]=$DATA;
                 header("location:dashboard.php");
             }else{
            echo "Wrong password";
            }



        }else{
            echo "Email not exist ";
        }
    }
}
?>
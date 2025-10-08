<?php
include "ConnectionOnDataBase.php";

function validate_data($data){
    $data = trim ($data);
    $data = htmlspecialchars($data);
    return $data ; 
}


if ($connection -> error == false){

    if (isset($_POST["creat_account"] )){

                        $n =     validate_data( $_POST["name"]) ;
                        $e =     validate_data($_POST["email"]) ;
                        $p =     password_hash( validate_data($_POST["password"]),PASSWORD_BCRYPT) ;


    $SQL= "INSERT INTO users(name , email , password)
           VALUES ('$n' , '$e' , '$p')";

    $result = $connection -> query($SQL);
    if($result == true){
        // echo"create account done";
        header("Location:login.php?statusCode=201");   
    }else{
        echo"create account faild";
    }
} }

?>
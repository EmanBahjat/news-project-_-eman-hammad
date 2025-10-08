<?php
$connection = new mysqli ("localhost","root","","news_db");

if( $connection -> error == true){
    print "connection failed ";
}else{
    print "connected ";
} ;
?>












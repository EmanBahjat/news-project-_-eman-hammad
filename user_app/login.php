<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login page</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
<center>            
    <?php
    // print_r($_GET);
    if(isset($_GET["statusCode"])){
        if($_GET["statusCode"]=="201"){
            echo "account created sccesfuly ! ";
        }
    }
    
    ?>
        <h1>login page</h1>
        <form action="login_logic.php" method="post">
            email :
            <input type="email" name="email"><br>
            password:
            <input type ="password" name="password" ><br> 
            <input type ="submit" name="login" value="login"><br>
        </form>

</center>
</body>
</html>
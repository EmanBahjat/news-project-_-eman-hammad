<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> create account </title>
        <link rel="stylesheet" href="style.css">

</head>
<body>
    <center>
        <form action="create_account_logic.php" method="post">
            <h1>create your account </h1>
            <input type ="text" name="name" placeholder="name"><br>
            <input type ="email" name="email" placeholder="email"><br>
            <input type ="password" name="password" placeholder="password"><br>
            <input type ="submit" name="creat_account" value="create">
        </form>
    </center>
</body>
</html>
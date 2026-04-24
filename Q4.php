<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <form method="GET" action="process_get.php">
    Username: <input type="text" name="username"><br>
    Password: <input type="password" name="password"><br>

    Agree to Terms:
    <input type="checkbox" name="agree" value="yes"><br>

    <input type="submit" value="Submit">
</form> 
</body>
</html>

<?php
if($_SERVER['REQUEST_METHOD']==='GET'){
     $user=$_GET['username'];
      $pass=$_GET['password'];
      $agree=isset($_GET['agree'])?"agreed":"not agreed";

      echo "Welcome, $user. You have $agree to the terms and conditions.";
      
}

?>
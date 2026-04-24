<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST" action="process.php">
    Full Name:
     <input type="text" name="fullname"><br>
    Phone Number: 
    <input type="text" name="phone"><br>

    Preferred Car Brand:
    <select name="brand">
        <option>Toyota</option>
        <option>Ford</option>
        <option>Tesla</option>
    </select><br><br>

    <button type="submit">submit</button>
</form>
</body>
</html>

<?php
$name = $_POST['fullname'];
$phone = $_POST['phone'];
$brand = $_POST['brand'];

echo "Hello, $name. Your phone number is $phone and your preferred car brand is $brand.";
?>
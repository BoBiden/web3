<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php
if (isset($_POST['submit_form'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $theme=$_POST['theme'];
    $department=$_POST['department_id'];
}

?>
<h2>Enter application</h2>
<form method="POST">
<input type="text" name="name" placeholder="Imya" require>
<input type="text" name="email" placeholder="Imya" require>
<input type="number" name="phone">
<input type="text" name="theme">
<select name="department_id" require>
    <option value="1">1</option>
    <option value="2">2</option>
    <option value="3">3</option>
    <option value="4">4</option>
</select>
<input type="checkbox" name="subscription" value="yes">
<button type="submit" name="submit_form">Submit</button>
</form>
<br>
<h2>Your application</h2>
name: <?php echo $name . "<br>"?>
email: <?php echo $email. "<br>"?>
phone: <?php echo $phone . "<br>"?>
theme: <?php echo $theme . "<br>"?>
department: <?php echo $department. "<br>"?>
</body>
</html>
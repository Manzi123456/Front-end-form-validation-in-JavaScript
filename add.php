<?php
include "db.php";

if (isset($_POST['save'])) {
    $name = $_POST['employee_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $position = $_POST['position'];
    $address = $_POST['address'];

    mysqli_query($conn, "INSERT INTO employees 
    (employee_name,email,phone,position,address)
    VALUES ('$name','$email','$phone','$position','$address')");

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Add Employee</h2>

<form method="POST">
<input type="text" name="employee_name" placeholder="Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="phone" placeholder="Phone" required>
<input type="text" name="position" placeholder="Position" required>
<textarea name="address" placeholder="Address"></textarea>
<button name="save">Save</button>
</form>

</div>
</body>
</html>

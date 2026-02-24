<?php
include "db.php";
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM employees WHERE id=$id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $name = $_POST['employee_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $position = $_POST['position'];
    $address = $_POST['address'];

    mysqli_query($conn, "UPDATE employees SET
    employee_name='$name',
    email='$email',
    phone='$phone',
    position='$position',
    address='$address'
    WHERE id=$id");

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
<h2>Edit Employee</h2>

<form method="POST">
<input type="text" name="employee_name" value="<?= $row['employee_name']; ?>">
<input type="email" name="email" value="<?= $row['email']; ?>">
<input type="text" name="phone" value="<?= $row['phone']; ?>">
<input type="text" name="position" value="<?= $row['position']; ?>">
<textarea name="address"><?= $row['address']; ?></textarea>
<button name="update">Update</button>
</form>

</div>
</body>
</html>

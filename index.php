<?php
include "db.php";
$result = mysqli_query($conn, "SELECT * FROM employees");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>Employees</title>
</head>
<body>
<div class="container">
<h2>Employees List</h2>
<a href="add.php">Add Employee</a>
<br><br>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Position</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['employee_name']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['phone']; ?></td>
    <td><?= $row['position']; ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id']; ?>">Edit</a>
        <a href="delete.php?id=<?= $row['id']; ?>" class="delete">Delete</a>
    </td>
</tr>
<?php } ?>

</table>
</div>
</body>
</html>

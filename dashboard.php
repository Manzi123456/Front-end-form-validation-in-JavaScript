<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<body>
<h2>Welcome <?= $_SESSION['user']['username']; ?></h2>
<a href="logout.php">Logout</a>
</body>
</html>

<?php
include("config.php");
if (isset($_POST['login'])) {
    $conn->query("INSERT INTO utilisateurs(login,password) VALUES('$_POST[login]','$_POST[password]')");
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="style.css">
</head>
<body>

<form method="post">
Login: <input name="login"><br>
Password: <input name="password"><br>
<button>S'inscrire</button>
</form>

</body>
</html>


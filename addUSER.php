<?php
include("config.php");
if (isset($_POST['login'])) {
    $conn->query("INSERT INTO utilisateurs(login,password) VALUES('$_POST[login]','$_POST[password]')");
    header("Location: listeuser.php");
}
?>
<form method="post">
Login: <input name="login"><br>
Password: <input name="password"><br>
<button>Ajouter</button>
</form>

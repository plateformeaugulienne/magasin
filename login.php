<?php
session_start();
include("config.php");
if (isset($_POST['login'])) {
    $login = $_POST['login'];
    $password = $_POST['password'];
    $sql = "SELECT * FROM utilisateurs WHERE login='$login' AND password='$password'";
    $res = $conn->query($sql);
    if ($res->num_rows > 0) {
        $_SESSION['login'] = $login;
        header("Location: accueil.php");
    } else {
        echo "Compte inexistant";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form method="post">
Login: <input type="text" name="login"><br>
Mot de passe: <input type="password" name="password"><br>
<button type="submit">Se connecter</button>
</form>
<a href="inscription.php">S'inscrire</a>

</body>
</html>


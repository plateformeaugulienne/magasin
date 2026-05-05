<?php
include("config.php");
$res = $conn->query("SELECT * FROM utilisateurs");
?>
<a href="accueil.php">Quitter</a>
<a href="adduser.php">Ajouter</a>
<table border="1">
<tr><th>ID</th><th>Login</th></tr>
<?php while($row = $res->fetch_assoc()) { ?>
<tr><td><?= $row['id'] ?></td><td><?= $row['login'] ?></td></tr>
<?php } ?>
</table>

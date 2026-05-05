<?php
include("config.php");
$res = $conn->query("SELECT * FROM articles");
?>
<a href="accueil.php">Quitter</a>
<a href="addarticle.php">Ajouter</a>
<table border="1">
<tr><th>Code</th><th>Désignation</th><th>Prix</th><th>Catégorie</th></tr>
<?php while($row = $res->fetch_assoc()) { ?>
<tr>
<td><?= $row['code_article'] ?></td>
<td><?= $row['designation'] ?></td>
<td><?= $row['prix'] ?></td>
<td><?= $row['categorie'] ?></td>
</tr>
<?php } ?>
</table>

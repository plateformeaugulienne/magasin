<?php
include("config.php");
$res = $conn->query("SELECT * FROM commande");
?>
<a href="accueil.php">Quitter</a>
<a href="addvente.php">Ajouter</a>
<table border="1">
<tr><th>Code</th><th>Date</th><th>Client</th><th>Montant</th></tr>
<?php while($row = $res->fetch_assoc()) { ?>
<tr>
<td><?= $row['code_commande'] ?></td>
<td><?= $row['date_commande'] ?></td>
<td><?= $row['code_client'] ?></td>
<td><?= $row['montant'] ?></td>
</tr>
<?php } ?>
</table>

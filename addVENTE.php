<?php
include("config.php");
if(isset($_POST['client'])){
    $date = date("Y-m-d");
    $conn->query("INSERT INTO commande(date_commande,code_client,montant) VALUES('$date','$_POST[client]','$_POST[montant]')");
    header("Location: listevente.php");
}
?>
<form method="post">
Client: <input name="client"><br>
Montant: <input name="montant"><br>
<button>Ajouter</button>
</form>

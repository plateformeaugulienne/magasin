<?php
include("config.php");
if(isset($_POST['article'])){
    $client = $_POST['client'];
    $article = $_POST['article'];
    $qte = $_POST['qte'];
    $res = $conn->query("SELECT prix FROM articles WHERE code_article='$article'");
    $data = $res->fetch_assoc();
    $montant = $data['prix'] * $qte;
    $conn->query("INSERT INTO commande(date_commande,code_client,montant) VALUES(NOW(),'$client','$montant')");
    $id = $conn->insert_id;
    $conn->query("INSERT INTO contenir(code_commande,code_article,quantite) VALUES('$id','$article','$qte')");
    echo "Vente enregistrée";
}
?>
<form method="post">
Client: <input name="client"><br>
Article: <input name="article"><br>
Quantité: <input name="qte"><br>
<button>Valider</button>
</form>

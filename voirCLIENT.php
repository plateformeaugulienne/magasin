<?php
include("config.php");

// AJOUT CLIENT
if (isset($_POST['nom'])) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $age = $_POST['age'];
    $adresse = $_POST['adresse'];
    $ville = $_POST['ville'];
    $mail = $_POST['mail'];

    $conn->query("INSERT INTO clients(nom, prenom, age, adresse, ville, mail)
                  VALUES('$nom','$prenom','$age','$adresse','$ville','$mail')");
}

// AFFICHER CLIENTS
$res = $conn->query("SELECT * FROM clients");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Liste Clients</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Liste des clients</h2>

<a href="accueil.php">Quitter</a>
<a href="?action=add">Ajouter</a>

<br><br>

<?php
if (isset($_GET['action']) && $_GET['action'] == "add") {
?>
    <h3>Ajouter un client</h3>
    <form method="post">
        Nom: <input type="text" name="nom"><br>
        Prénom: <input type="text" name="prenom"><br>
        Age: <input type="number" name="age"><br>
        Adresse: <input type="text" name="adresse"><br>
        Ville: <input type="text" name="ville"><br>
        Mail: <input type="email" name="mail"><br><br>

        <button type="submit">Enregistrer</button>
    </form>
    <hr>
<?php
}
?>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Prénom</th>
    <th>Age</th>
    <th>Adresse</th>
    <th>Ville</th>
    <th>Mail</th>
</tr>

<?php while($row = $res->fetch_assoc()) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['nom'] ?></td>
    <td><?= $row['prenom'] ?></td>
    <td><?= $row['age'] ?></td>
    <td><?= $row['adresse'] ?></td>
    <td><?= $row['ville'] ?></td>
    <td><?= $row['mail'] ?></td>
    
</tr>
<?php } ?>

</table>

</body>
</html>






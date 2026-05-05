<?php
include("config.php");
if(isset($_POST['code'])){
    $conn->query("INSERT INTO articles VALUES('$_POST[code]','$_POST[des]','$_POST[prix]','$_POST[cat]')");
    header("Location: voirarticle.php");
}
?>
<form method="post">
Code: <input name="code"><br>
Designation: <input name="des"><br>
Prix: <input name="prix"><br>
Categorie: <input name="cat"><br>
<button>Ajouter</button>
</form>

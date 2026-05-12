<?php
require_once("../config/Database.php");

$db = new Database();
$conn = $db->connect();

if(isset($_POST["ajouter"])) {

    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $nationalite = $_POST["nationalite"];

    $sql = "INSERT INTO auteurs(nom, prenom, nationalite)
            VALUES(?, ?, ?)";

    $req = $conn->prepare($sql);
    $req->execute([$nom, $prenom, $nationalite]);
}

if(isset($_GET["supprimer"])) {

    $id = $_GET["supprimer"];

    $sql = "DELETE FROM auteurs WHERE id=?";
    $req = $conn->prepare($sql);
    $req->execute([$id]);
}

$liste = $conn->query("SELECT * FROM auteurs");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Auteurs</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="sidebar">

    <div>
        <div class="logo">
            Bibliothèque
            <span>Gestion CRUD</span>
        </div>

        <ul class="menu">
            <li><a href="auteurs.php">Auteurs</a></li>
            <li><a href="categories.php">Catégories</a></li>
            <li><a href="livres.php">Livres</a></li>
            <li><a href="emprunts.php">Emprunts</a></li>
        </ul>
    </div>

</div>
<div class="main">

<h1>Gestion des auteurs</h1>

<form method="POST">

    <input type="text" name="nom" placeholder="Nom" required><br><br>

    <input type="text" name="prenom" placeholder="Prénom" required><br><br>

    <input type="text" name="nationalite" placeholder="Nationalité" required><br><br>

    <button type="submit" name="ajouter">Ajouter</button>

</form>

<hr>

<h2>Liste des auteurs</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Prénom</th>
    <th>Nationalité</th>
    <th>Action</th>
</tr>

<?php while($auteur = $liste->fetch()) { ?>

<tr>
    <td><?= $auteur["id"] ?></td>
    <td><?= $auteur["nom"] ?></td>
    <td><?= $auteur["prenom"] ?></td>
    <td><?= $auteur["nationalite"] ?></td>
    <td>
        <a href="?supprimer=<?= $auteur["id"] ?>">
            Supprimer
        </a>
    </td>
</tr>

<?php } ?>

</table>

<br>
<a class="back" href="../index.php">Retour accueil</a>

</div>
</body>
</html>
<?php
require_once("../config/Database.php");

$db = new Database();
$conn = $db->connect();

/* AJOUT */
if(isset($_POST["ajouter"])) {

    $libelle = $_POST["libelle"];

    $sql = "INSERT INTO categories(libelle) VALUES(?)";
    $req = $conn->prepare($sql);
    $req->execute([$libelle]);
}

/* SUPPRESSION */
if(isset($_GET["supprimer"])) {

    $id = $_GET["supprimer"];

    $sql = "DELETE FROM categories WHERE id=?";
    $req = $conn->prepare($sql);
    $req->execute([$id]);
}

/* LISTE */
$liste = $conn->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Catégories</title>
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

<h1>Gestion des catégories</h1>

<form method="POST">

    <input type="text" name="libelle" placeholder="Nom catégorie" required>

    <button type="submit" name="ajouter">Ajouter</button>

</form>

<hr>

<h2>Liste des catégories</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Libellé</th>
    <th>Action</th>
</tr>

<?php while($cat = $liste->fetch()) { ?>

<tr>
    <td><?= $cat["id"] ?></td>
    <td><?= $cat["libelle"] ?></td>
    <td>
        <a href="?supprimer=<?= $cat["id"] ?>">Supprimer</a>
    </td>
</tr>

<?php } ?>

</table>

<br>
<a class="back" href="../index.php">Retour accueil</a>

</div>
</body>
</html>
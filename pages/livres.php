<?php
require_once("../config/Database.php");

$db = new Database();
$conn = $db->connect();

/* AJOUT LIVRE */
if(isset($_POST["ajouter"])) {

    $titre = $_POST["titre"];
    $isbn = $_POST["isbn"];
    $annee = $_POST["annee"];
    $quantite = $_POST["quantite"];
    $auteur_id = $_POST["auteur_id"];
    $categorie_id = $_POST["categorie_id"];

    $sql = "INSERT INTO livres(titre, isbn, annee, quantite, auteur_id, categorie_id)
            VALUES(?,?,?,?,?,?)";

    $req = $conn->prepare($sql);
    $req->execute([$titre, $isbn, $annee, $quantite, $auteur_id, $categorie_id]);
}

/* SUPPRESSION */
if(isset($_GET["supprimer"])) {

    $id = $_GET["supprimer"];

    $sql = "DELETE FROM livres WHERE id=?";
    $req = $conn->prepare($sql);
    $req->execute([$id]);
}

/* LISTE LIVRES */
$sql = "SELECT livres.*, auteurs.nom AS auteur_nom, categories.libelle AS cat_libelle
        FROM livres
        LEFT JOIN auteurs ON livres.auteur_id = auteurs.id
        LEFT JOIN categories ON livres.categorie_id = categories.id";

$liste = $conn->query($sql);

/* POUR LES SELECT */
$auteurs = $conn->query("SELECT * FROM auteurs");
$categories = $conn->query("SELECT * FROM categories");

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Livres</title>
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

<h1>Gestion des livres</h1>

<form method="POST">

    <input type="text" name="titre" placeholder="Titre" required><br><br>

    <input type="text" name="isbn" placeholder="ISBN" required><br><br>

    <input type="number" name="annee" placeholder="Année" required><br><br>

    <input type="number" name="quantite" placeholder="Quantité" required><br><br>

    <select name="auteur_id" required>
        <option value="">Choisir auteur</option>
        <?php while($a = $auteurs->fetch()) { ?>
            <option value="<?= $a["id"] ?>">
                <?= $a["nom"] ?>
            </option>
        <?php } ?>
    </select><br><br>

    <select name="categorie_id" required>
        <option value="">Choisir catégorie</option>
        <?php while($c = $categories->fetch()) { ?>
            <option value="<?= $c["id"] ?>">
                <?= $c["libelle"] ?>
            </option>
        <?php } ?>
    </select><br><br>

    <button type="submit" name="ajouter">Ajouter livre</button>

</form>

<hr>

<h2>Liste des livres</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Titre</th>
    <th>ISBN</th>
    <th>Année</th>
    <th>Quantité</th>
    <th>Auteur</th>
    <th>Catégorie</th>
    <th>Action</th>
</tr>

<?php while($livre = $liste->fetch()) { ?>

<tr>
    <td><?= $livre["id"] ?></td>
    <td><?= $livre["titre"] ?></td>
    <td><?= $livre["isbn"] ?></td>
    <td><?= $livre["annee"] ?></td>
    <td><?= $livre["quantite"] ?></td>
    <td><?= $livre["auteur_nom"] ?></td>
    <td><?= $livre["cat_libelle"] ?></td>
    <td>
        <a href="?supprimer=<?= $livre["id"] ?>">Supprimer</a>
    </td>
</tr>

<?php } ?>

</table>

<br>
<a class="back" href="../index.php">Retour accueil</a>

</div>
</body>
</html>
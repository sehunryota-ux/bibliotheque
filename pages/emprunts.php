<?php
require_once("../config/Database.php");

$db = new Database();
$conn = $db->connect();

/* AJOUT */
if(isset($_POST["ajouter"])) {

    $livre_id = $_POST["livre_id"];
    $date_emprunt = $_POST["date_emprunt"];
    $date_retour = $_POST["date_retour"];

    $sql = "INSERT INTO emprunts(livre_id, date_emprunt, date_retour)
            VALUES(?,?,?)";

    $req = $conn->prepare($sql);
    $req->execute([$livre_id, $date_emprunt, $date_retour]);
}

/* SUPPRESSION */
if(isset($_GET["supprimer"])) {

    $id = $_GET["supprimer"];

    $sql = "DELETE FROM emprunts WHERE id=?";
    $req = $conn->prepare($sql);
    $req->execute([$id]);
}

/* LISTE */
$sql = "SELECT emprunts.*, livres.titre
        FROM emprunts
        LEFT JOIN livres ON emprunts.livre_id = livres.id";

$liste = $conn->query($sql);

/* LIVRES POUR SELECT */
$livres = $conn->query("SELECT * FROM livres");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Emprunts</title>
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

<h1>Gestion des emprunts</h1>

<form method="POST">

    <select name="livre_id" required>
        <option value="">Choisir livre</option>
        <?php while($l = $livres->fetch()) { ?>
            <option value="<?= $l["id"] ?>">
                <?= $l["titre"] ?>
            </option>
        <?php } ?>
    </select><br><br>

    <input type="date" name="date_emprunt" required><br><br>

    <input type="date" name="date_retour" required><br><br>

    <button type="submit" name="ajouter">Ajouter emprunt</button>

</form>

<hr>

<h2>Liste des emprunts</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Livre</th>
    <th>Date emprunt</th>
    <th>Date retour</th>
    <th>Action</th>
</tr>

<?php while($e = $liste->fetch()) { ?>

<tr>
    <td><?= $e["id"] ?></td>
    <td><?= $e["titre"] ?></td>
    <td><?= $e["date_emprunt"] ?></td>
    <td><?= $e["date_retour"] ?></td>
    <td>
        <a href="?supprimer=<?= $e["id"] ?>">Supprimer</a>
    </td>
</tr>

<?php } ?>

</table>

<br>
<a class="back" href="../index.php">Retour accueil</a>

</div>
</body>
</html>
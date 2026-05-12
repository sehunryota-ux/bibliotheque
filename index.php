<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bibliothèque</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div>
        <div class="logo">
            Bibliothèque
            <span>Gestion CRUD</span>
        </div>

        <ul class="menu">
            <li><a href="pages/auteurs.php">Auteurs</a></li>
            <li><a href="pages/categories.php">Catégories</a></li>
            <li><a href="pages/livres.php">Livres</a></li>
            <li><a href="pages/emprunts.php">Emprunts</a></li>
        </ul>
    </div>

</div>

<!-- MAIN -->
<div class="main">

    <div class="topbar">
        <input class="search" type="text" placeholder="Rechercher...">

        <div class="user">
            <div class="avatar">B</div>
        </div>
    </div>

    <h1>Dashboard Bibliothèque</h1>
    <p class="subtitle">Gestion complète des livres et emprunts</p>

    <!-- CARDS -->
    <div class="cards">

        <a href="pages/livres.php" class="card">
            <div class="card-icon">📚</div>
            <h3>Livres</h3>
            <p>Gérer tous les livres disponibles</p>
        </a>

        <a href="pages/auteurs.php" class="card">
            <div class="card-icon">👨‍💼</div>
            <h3>Auteurs</h3>
            <p>Gestion des auteurs de livres</p>
        </a>

        <a href="pages/catégories.php" class="card">
            <div class="card-icon">🏷️</div>
            <h3>Catégories</h3>
            <p>Organisation des catégories</p>
        </a>

        <a href="pages/emprunts.php" class="card">
            <div class="card-icon">🔄</div>
            <h3>Emprunts</h3>
            <p>Suivi des emprunts de livres</p>
        </a>

    </div>

</div>

</body>
</html>
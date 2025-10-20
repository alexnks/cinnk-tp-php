<?php
session_start();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>BLOG PHP</title>
</head>
<body>
<nav>
    <a href="blog.php">Accueil</a>
    <a href="ajout_article.php">Ajouter un article</a>

    <?php if (empty($_SESSION['est_connecte']) || $_SESSION['est_connecte'] !== true): ?>
        <a href="connexion.php">Connexion</a>
    <?php else: ?>
        <span>Connecté en tant que <strong><?php echo htmlspecialchars($_SESSION['pseudo']); ?></strong></span>
        <a href="deconnexion.php">Se déconnecter</a>
    <?php endif; ?>
</nav>
<hr>

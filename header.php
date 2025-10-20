<?php
if (session_status() === PHP_SESSION_NONE) {    
    session_start();
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>BLOG PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav style="display:flex; gap:15px; align-items:center;">
    <a href="blog.php">Accueil</a>
    <a href="ajout_article.php">Ajouter un article</a>
    <a href="contact.php">Contact</a>

    <?php if (empty($_SESSION['est_connecte']) || $_SESSION['est_connecte'] !== true): ?>
        <a href="connexion.php">Connexion</a>
    <?php else: ?>
        <a href="admin.php" style="font-weight:bold;">Admin</a>
        <span>Connecté en tant que <strong><?= htmlspecialchars($_SESSION['pseudo']); ?></strong></span>
        <a href="deconnexion.php" style="color:red;">Se déconnecter</a>
    <?php endif; ?>
</nav>
<hr>

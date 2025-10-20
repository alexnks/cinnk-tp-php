<?php
session_start();
if (empty($_SESSION['est_connecte']) || $_SESSION['est_connecte'] !== true) {
    header("Location: connexion.php");
    exit;
}

require 'connexion_db.php';

/** @var $pdo PDO */
if (!empty($_POST['id'])) {
    $id = (int) $_POST['id'];

    
    $requete = $pdo->prepare("DELETE FROM messages WHERE id = :id");
    $requete->execute([':id' => $id]);
}

header("Location: admin.php");
exit;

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

    $requete = $pdo->prepare("UPDATE messages SET lu = 1 WHERE id = :id");
    $requete->execute([':id' => $id]);
}

header("Location: admin.php?lu=1");
exit;

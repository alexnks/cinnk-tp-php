<?php
$dsn = "mysql:host=localhost;dbname=tpblog;charset=utf8";
$user = "root";   
$password = "";     

try {
    $pdo = new PDO($dsn, $user, $password);
    // afficher les erreurs SQL
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $erreur) {
    die("Erreur de connexion : " . $erreur->getMessage());
}
?>

<?php
session_start();

if (!empty($_SESSION['est_connecte'])) {
     $_SESSION = [];

     session_destroy();

     header("Location: connexion.php");
     exit;
} else {
    header("Location: connexion.php");
    exit;
}

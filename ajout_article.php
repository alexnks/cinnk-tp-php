<?php
session_start();

//  Protection : seuls les utilisateurs connectés peuvent ajouter un article
if (empty($_SESSION['est_connecte']) || $_SESSION['est_connecte'] !== true) {
    header("Location: connexion.php");
    exit;
}

require 'connexion_db.php';
include 'header.php';

$message = '';

// Traitement du formulaire POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $contenu = trim($_POST['contenu'] ?? '');

    if ($titre === '' || $contenu === '') {
        $message = '<div class="alert alert-error">⚠️ Merci de remplir tous les champs.</div>';
    } else {
        $requete = $pdo->prepare("INSERT INTO articles (titre, contenu, date_creation) VALUES (?, ?, NOW())");
        $requete->execute([$titre, $contenu]);

        $message = '<div class="alert alert-success">✅ Article ajouté avec succès !</div>';

        
        echo "<meta http-equiv='refresh' content='2;url=blog.php'>";
    }
}
?>

<h1>📝 Ajouter un nouvel article</h1>

<?= $message ?>

<form class="form-ajout" method="post">
    <label for="titre">Titre de l'article</label>
    <input type="text" id="titre" name="titre" placeholder="Entrez le titre de votre article" required>

    <label for="contenu">Contenu</label>
    <textarea id="contenu" name="contenu" rows="10" placeholder="Écrivez votre article ici..." required></textarea>

    <button type="submit">Publier</button>
</form>

<?php include 'footer.php'; ?>

<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Connexion à la base
require 'connexion_db.php';
include 'header.php';

/** @var $pdo PDO */
$erreurs = [];

$confirmation = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

 
    if ($nom === '' || $email === '' || $message === '') {
        $erreurs[] = 'Tous les champs sont obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'Adresse e-mail invalide.';
    }

   
    if (empty($erreurs)) {
        $requete = $pdo->prepare("
            INSERT INTO messages (nom, email, contenu)
            VALUES (:nom, :email, :contenu)
        ");
        $requete->execute([
            ':nom' => $nom,
            ':email' => $email,
            ':contenu' => $message
        ]);

        $confirmation = '✅ Votre message a bien été envoyé ! Merci.';
        
        $nom = $email = $message = '';
    }
}
?>

<h1>📬 Contactez-nous</h1>

<?php if (!empty($erreurs)): ?>
    <div style="color:red; margin-bottom:15px;">
        <?php foreach ($erreurs as $err): ?>
            <p><?= htmlspecialchars($err) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($confirmation): ?>
    <div style="color:green; margin-bottom:15px;">
        <p><?= htmlspecialchars($confirmation) ?></p>
    </div>
<?php endif; ?>

<form method="post" action="" style="display:flex;flex-direction:column;gap:10px;max-width:400px;">
    <label>Nom :</label>
    <input type="text" name="nom" value="<?= htmlspecialchars($nom ?? '') ?>" required>

    <label>Email :</label>
    <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required>

    <label>Message :</label>
    <textarea name="message" rows="5" required><?= htmlspecialchars($message ?? '') ?></textarea>

    <button type="submit" style="margin-top:10px;">Envoyer</button>
</form>

<?php include 'footer.php'; ?>

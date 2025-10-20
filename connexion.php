<?php
session_start();

// ✅ Empêche l’erreur "Undefined array key"
if (!empty($_SESSION['est_connecte']) && $_SESSION['est_connecte'] === true) {
    header("Location: blog.php");
    exit;
}

// 🧾 Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['pseudo']) && !empty($_POST['password'])) {
        require 'connexion_db.php';

        $requete = $pdo->prepare("SELECT * FROM auteurs WHERE pseudo = ?");
        $requete->execute([$_POST['pseudo']]);
        $auteur = $requete->fetch(PDO::FETCH_ASSOC);

        if ($auteur) {
            // Vérifie le mot de passe haché
            if (password_verify($_POST['password'], $auteur['password'])) {
                $_SESSION['pseudo'] = $auteur['pseudo'];
                $_SESSION['est_connecte'] = true;

                header("Location: blog.php");
                exit;
            } else {
                // si password incorrect
                $erreur = "Mot de passe incorrect";
            }
        } else {
            // si pseudo incorrect
            $erreur = "Identifiant incorrect";
        }
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}

include 'header.php';
?>

<h2>Connexion</h2>

<?php if (!empty($erreur)): ?>
    <p style="color: red; font-weight: bold; font-size: 18px;">
        <?= htmlspecialchars($erreur) ?>
    </p>
<?php endif; ?>

<form style="display: flex; flex-direction: column; gap: 10px" method="post">
    <input type="text" name="pseudo" placeholder="Votre pseudo" required>
    <input type="password" name="password" placeholder="Votre mot de passe" required>
    <button type="submit">Se connecter</button>
</form>

<?php include 'footer.php'; ?>

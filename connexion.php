<?php
session_start();


if (!empty($_SESSION['est_connecte']) && $_SESSION['est_connecte'] === true) {
    header("Location: blog.php");
    exit;
}

$erreur = ''; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['pseudo']) && !empty($_POST['password'])) {
        require 'connexion_db.php';

        
        $requete = $pdo->prepare("SELECT * FROM auteurs WHERE pseudo = ? ");
        $requete->execute([$_POST['pseudo']]);
        $auteur = $requete->fetch(PDO::FETCH_ASSOC);

        if ($auteur) {
          
            if (password_verify($_POST['password'], $auteur['password'])) {
                $_SESSION['pseudo'] = $auteur['pseudo'];
                $_SESSION['est_connecte'] = true;
                header("Location: blog.php");
                exit;
            } else {
                $erreur = "Mot de passe incorrect";
            }
        } else {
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

<form style="display: flex; flex-direction: column; gap: 10px; max-width: 300px;" method="post">
    <label for="pseudo">Pseudo :</label>
    <input type="text" id="pseudo" name="pseudo" required>

    <label for="password">Mot de passe :</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Se connecter</button>
</form>

<?php include 'footer.php'; ?>

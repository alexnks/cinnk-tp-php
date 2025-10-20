<?php
session_start();

if (empty($_SESSION['est_connecte']) || $_SESSION['est_connecte'] !== true) {
    header("Location: connexion.php");
    exit;
}
require 'connexion_db.php';
include 'header.php';

/** @var $pdo PDO */
$requete = $pdo->query("SELECT * FROM messages ORDER BY date_reception DESC");
$messages = $requete->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>📨 Administration du blog – Messages reçus</h1>

<?php if (!empty($_GET['deleted'])): ?>
    <p style="color:green;">✅ Message supprimé avec succès.</p>
<?php elseif (!empty($_GET['lu'])): ?>
    <p style="color:blue;">ℹ️ Message marqué comme lu.</p>
<?php endif; ?>

<?php if (empty($messages)): ?>
    <p>Aucun message reçu pour le moment.</p>
<?php else: ?>
    <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse; width:100%;">
        <thead style="background-color:#f2f2f2;">
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Date de réception</th>
                <th>Message</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($messages as $msg): ?>
            <tr style="<?= $msg['lu'] ? '' : 'font-weight:bold; background-color:#fffbe6;' ?>">
                <td><?= htmlspecialchars($msg['nom'] ?? '') ?></td>
                <td><?= htmlspecialchars($msg['email'] ?? '') ?></td>
                <td><?= htmlspecialchars($msg['date_reception'] ?? '') ?></td>
                <td><?= nl2br(htmlspecialchars($msg['contenu'] ?? '')) ?></td>
                <td><?= $msg['lu'] ? '✅ Lu' : '📩 Non lu' ?></td>
                <td style="display:flex; gap:5px;">
                    <?php if (!$msg['lu']): ?>
                        <form action="marquer_lu.php" method="post" style="margin:0;">
                            <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                            <button type="submit">Marquer comme lu</button>
                        </form>
                    <?php endif; ?>

                <form action="supprimer_message.php" method="post" onsubmit="return confirm('Supprimer ce message ?');" style="margin:0;">
                    <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                    <button type="submit" class="btn btn-danger">🗑️ Supprimer</button>
                </form>

                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include 'footer.php'; ?>

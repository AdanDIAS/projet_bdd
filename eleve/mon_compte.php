<?php
/**
 * Page Mon Compte - Gestion des données personnelles
 * Permet à l'élève de supprimer ses données (RGPD - Droit à l'oubli)
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(['eleve', 'admin']);

$base = getBasePath();
$pdo = getConnexion();

$erreur = '';
$succes = '';
$confirmation_requise = false;

// Statistiques de l'utilisateur
$stats = getStatistiquesEleve(getIdUtilisateur());

// Traitement de la suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'demander_suppression') {
        $confirmation_requise = true;
    }

    if ($action === 'confirmer_suppression') {
        $confirmation = $_POST['confirmation'] ?? '';

        if ($confirmation !== 'SUPPRIMER') {
            $erreur = "Veuillez taper exactement 'SUPPRIMER' pour confirmer.";
            $confirmation_requise = true;
        } else {
            try {
                $id_utilisateur = getIdUtilisateur();

                // 1. Supprimer les fichiers justificatifs
                $stmt = $pdo->prepare("SELECT fichier_justificatif FROM absences WHERE id_utilisateur = ? AND fichier_justificatif IS NOT NULL");
                $stmt->execute([$id_utilisateur]);
                $fichiers = $stmt->fetchAll();

                foreach ($fichiers as $fichier) {
                    $chemin = __DIR__ . '/../uploads/' . $fichier['fichier_justificatif'];
                    if (file_exists($chemin)) {
                        unlink($chemin);
                    }
                }

                // 2. Supprimer les absences
                $stmt = $pdo->prepare("DELETE FROM absences WHERE id_utilisateur = ?");
                $stmt->execute([$id_utilisateur]);
                $nb_absences_supprimees = $stmt->rowCount();

                // 3. Supprimer l'utilisateur
                $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id_utilisateur = ?");
                $stmt->execute([$id_utilisateur]);

                // 4. Déconnecter l'utilisateur
                session_destroy();

                // Rediriger vers une page de confirmation
                header('Location: ' . $base . '/suppression_confirmee.php');
                exit;

            } catch (PDOException $e) {
                $erreur = "Erreur lors de la suppression : " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mon compte - Gestion des Absences</title>
</head>

<body>
    <h1>Mon compte</h1>

    <p><a href="dashboard.php">&larr; Retour au tableau de bord</a></p>

    <?php if ($erreur): ?>
        <p style="color: red;"><strong>Erreur :</strong> <?php echo e($erreur); ?></p>
    <?php endif; ?>

    <?php if ($succes): ?>
        <p style="color: green;"><strong>Succès :</strong> <?php echo e($succes); ?></p>
    <?php endif; ?>

    <hr>

    <h2>Informations personnelles</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Identifiant</th>
            <td><?php echo e(getIdUtilisateur()); ?></td>
        </tr>
        <tr>
            <th>Rôle</th>
            <td><?php echo e(getLibelleRole(getRole())); ?></td>
        </tr>
    </table>

    <hr>

    <h2>Vos données stockées</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Nombre d'absences déclarées</th>
            <td><?php echo $stats['total_absences']; ?></td>
        </tr>
        <tr>
            <th>Total de demi-journées</th>
            <td><?php echo $stats['total_demi_journees']; ?></td>
        </tr>
    </table>
    <p><a href="mes_absences.php">Voir le détail de mes absences</a></p>

    <hr>

    <h2>Vos droits (RGPD)</h2>
    <ul>
        <li><strong>Droit d'accès :</strong> Consultez vos absences via "<a href="mes_absences.php">Mes absences</a>"
        </li>
        <li><strong>Droit de rectification :</strong> Contactez le secrétariat</li>
        <li><strong>Droit à l'effacement :</strong> Utilisez le bouton ci-dessous</li>
    </ul>

    <hr>

    <h2 style="color: red;">Supprimer mes données</h2>

    <?php if (!$confirmation_requise): ?>
        <p><strong>Attention :</strong> Cette action est irréversible. Elle supprimera :</p>
        <ul>
            <li>Toutes vos absences (<?php echo $stats['total_absences']; ?> enregistrement(s))</li>
            <li>Tous vos justificatifs uploadés</li>
            <li>Votre compte utilisateur</li>
        </ul>

        <form method="POST">
            <input type="hidden" name="action" value="demander_suppression">
            <button type="submit" style="background-color: #ffcccc; color: red; padding: 10px; cursor: pointer;">
                🗑️ Demander la suppression de mes données
            </button>
        </form>
    <?php else: ?>
        <div style="border: 2px solid red; padding: 20px; background-color: #fff0f0;">
            <p><strong>⚠️ CONFIRMATION REQUISE</strong></p>
            <p>Pour confirmer la suppression définitive de toutes vos données, tapez <strong>SUPPRIMER</strong> ci-dessous :
            </p>

            <form method="POST">
                <input type="hidden" name="action" value="confirmer_suppression">
                <input type="text" name="confirmation" placeholder="Tapez SUPPRIMER" required
                    style="padding: 10px; font-size: 16px; width: 200px;">
                <br><br>
                <button type="submit" style="background-color: red; color: white; padding: 10px; cursor: pointer;">
                    ✓ Confirmer la suppression définitive
                </button>
                <a href="mon_compte.php" style="margin-left: 10px;">Annuler</a>
            </form>
        </div>
    <?php endif; ?>

    <hr>

    <p><a href="<?php echo $base; ?>/mentions_legales.php">Mentions légales et politique de confidentialité</a></p>
    <p><a href="<?php echo $base; ?>/logout.php">Se déconnecter</a></p>
</body>

</html>
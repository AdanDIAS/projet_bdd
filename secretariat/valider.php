<?php
/**
 * Validation d'une absence - Secrétariat
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(['secretariat', 'admin']);

$base = getBasePath();
$pdo = getConnexion();

$id_absence = intval($_GET['id'] ?? 0);
$erreur = '';
$succes = '';

if ($id_absence <= 0) {
    header('Location: absences.php');
    exit;
}

// Récupérer l'absence
$stmt = $pdo->prepare("SELECT * FROM absences WHERE id_absence = ?");
$stmt->execute([$id_absence]);
$absence = $stmt->fetch();

if (!$absence) {
    header('Location: absences.php');
    exit;
}

// Traitement de la validation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'valider' || $action === 'refuser') {
        $nouveau_statut = ($action === 'valider') ? 'justifiee' : 'refusee';

        $stmt = $pdo->prepare("
            UPDATE absences 
            SET statut = ?, valide_par = ?, date_validation = NOW()
            WHERE id_absence = ?
        ");

        try {
            $stmt->execute([$nouveau_statut, getIdUtilisateur(), $id_absence]);
            $succes = "L'absence a été " . ($action === 'valider' ? 'validée' : 'refusée') . " avec succès.";

            // Recharger l'absence
            $stmt = $pdo->prepare("SELECT * FROM absences WHERE id_absence = ?");
            $stmt->execute([$id_absence]);
            $absence = $stmt->fetch();
        } catch (PDOException $e) {
            $erreur = "Erreur lors de la mise à jour : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Valider une absence - Secrétariat</title>
</head>

<body>
    <h1>Détails de l'absence #<?php echo $id_absence; ?></h1>

    <p><a href="absences.php">&larr; Retour à la liste</a></p>

    <?php if ($erreur): ?>
        <p style="color: red;"><strong>Erreur :</strong> <?php echo e($erreur); ?></p>
    <?php endif; ?>

    <?php if ($succes): ?>
        <p style="color: green;"><strong>Succès :</strong> <?php echo e($succes); ?></p>
    <?php endif; ?>

    <h2>Informations</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Élève</th>
            <td><?php echo e($absence['id_utilisateur']); ?></td>
        </tr>
        <tr>
            <th>Date de début</th>
            <td><?php echo formaterDate($absence['date_debut']); ?></td>
        </tr>
        <tr>
            <th>Date de fin</th>
            <td><?php echo formaterDate($absence['date_fin']); ?></td>
        </tr>
        <tr>
            <th>Demi-journées déclarées</th>
            <td><?php echo e($absence['nb_demi_journees']); ?></td>
        </tr>
        <tr>
            <th>Raison</th>
            <td><?php echo nl2br(e($absence['raison'])); ?></td>
        </tr>
        <tr>
            <th>Statut actuel</th>
            <td>
                <?php
                $couleur = '';
                switch ($absence['statut']) {
                    case 'justifiee':
                        $couleur = 'green';
                        break;
                    case 'refusee':
                        $couleur = 'red';
                        break;
                    default:
                        $couleur = 'orange';
                }
                ?>
                <strong style="color: <?php echo $couleur; ?>;">
                    <?php echo getLibelleStatut($absence['statut']); ?>
                </strong>
            </td>
        </tr>
        <tr>
            <th>Date de déclaration</th>
            <td><?php echo formaterDateTime($absence['date_declaration']); ?></td>
        </tr>
        <tr>
            <th>Justificatif</th>
            <td>
                <?php if ($absence['fichier_justificatif']): ?>
                    <a href="<?php echo $base; ?>/uploads/<?php echo e($absence['fichier_justificatif']); ?>"
                        target="_blank">
                        Voir le justificatif
                    </a>
                <?php else: ?>
                    Aucun justificatif fourni
                <?php endif; ?>
            </td>
        </tr>
        <?php if ($absence['valide_par']): ?>
            <tr>
                <th>Validé par</th>
                <td><?php echo e($absence['valide_par']); ?></td>
            </tr>
            <tr>
                <th>Date de validation</th>
                <td><?php echo formaterDateTime($absence['date_validation']); ?></td>
            </tr>
        <?php endif; ?>
    </table>

    <?php if ($absence['statut'] === 'en_attente'): ?>
        <h2>Actions</h2>
        <form method="POST" style="display: inline;">
            <button type="submit" name="action" value="valider"
                style="background-color: green; color: white; padding: 10px;">
                ✓ Valider (Justifier)
            </button>
        </form>

        <form method="POST" style="display: inline;">
            <button type="submit" name="action" value="refuser" style="background-color: red; color: white; padding: 10px;">
                ✗ Refuser
            </button>
        </form>
    <?php else: ?>
        <p><em>Cette absence a déjà été traitée.</em></p>
    <?php endif; ?>

    <hr>
    <p><a href="<?php echo $base; ?>/logout.php">Se déconnecter</a></p>
</body>

</html>
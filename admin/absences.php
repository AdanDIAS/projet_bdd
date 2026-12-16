<?php
/**
 * Gestion des absences - Administrateur
 * Inclut toutes les fonctionnalités du secrétariat + suppression
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(['admin']);

$base = getBasePath();
$pdo = getConnexion();

$erreur = '';
$succes = '';

// Traitement de la suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'supprimer') {
    $id_absence = intval($_POST['id_absence'] ?? 0);

    if ($id_absence > 0) {
        // Supprimer le fichier associé si existant
        $stmt = $pdo->prepare("SELECT fichier_justificatif FROM absences WHERE id_absence = ?");
        $stmt->execute([$id_absence]);
        $absence = $stmt->fetch();

        if ($absence && $absence['fichier_justificatif']) {
            $chemin_fichier = __DIR__ . '/../uploads/' . $absence['fichier_justificatif'];
            if (file_exists($chemin_fichier)) {
                unlink($chemin_fichier);
            }
        }

        $stmt = $pdo->prepare("DELETE FROM absences WHERE id_absence = ?");
        $stmt->execute([$id_absence]);
        $succes = "L'absence #$id_absence a été supprimée.";
    }
}

// Filtres
$filtre_statut = $_GET['statut'] ?? '';
$filtre_eleve = $_GET['eleve'] ?? '';

// Construction de la requête
$sql = "SELECT * FROM absences WHERE 1=1";
$params = [];

if ($filtre_statut && in_array($filtre_statut, ['en_attente', 'justifiee', 'refusee'])) {
    $sql .= " AND statut = ?";
    $params[] = $filtre_statut;
}

if ($filtre_eleve) {
    $sql .= " AND id_utilisateur LIKE ?";
    $params[] = '%' . $filtre_eleve . '%';
}

$sql .= " ORDER BY date_declaration DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$absences = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion des absences - Administrateur</title>
</head>

<body>
    <h1>Gestion des absences (Admin)</h1>

    <p><a href="dashboard.php">&larr; Retour au tableau de bord</a></p>

    <?php if ($erreur): ?>
        <p style="color: red;"><strong>Erreur :</strong> <?php echo e($erreur); ?></p>
    <?php endif; ?>

    <?php if ($succes): ?>
        <p style="color: green;"><strong>Succès :</strong> <?php echo e($succes); ?></p>
    <?php endif; ?>

    <h2>Filtres</h2>
    <form method="GET">
        <label for="statut">Statut :</label>
        <select name="statut" id="statut">
            <option value="">Tous</option>
            <option value="en_attente" <?php echo $filtre_statut === 'en_attente' ? 'selected' : ''; ?>>En attente
            </option>
            <option value="justifiee" <?php echo $filtre_statut === 'justifiee' ? 'selected' : ''; ?>>Justifiée</option>
            <option value="refusee" <?php echo $filtre_statut === 'refusee' ? 'selected' : ''; ?>>Refusée</option>
        </select>

        <label for="eleve">Élève :</label>
        <input type="text" name="eleve" id="eleve" placeholder="ID élève" value="<?php echo e($filtre_eleve); ?>">

        <button type="submit">Filtrer</button>
        <a href="absences.php">Réinitialiser</a>
    </form>

    <hr>

    <p><strong><?php echo count($absences); ?></strong> absence(s) trouvée(s)</p>

    <?php if (empty($absences)): ?>
        <p>Aucune absence trouvée.</p>
    <?php else: ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Élève</th>
                    <th>Dates</th>
                    <th>Demi-journées</th>
                    <th>Raison</th>
                    <th>Statut</th>
                    <th>Justificatif</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($absences as $absence): ?>
                    <tr>
                        <td><?php echo e($absence['id_absence']); ?></td>
                        <td><?php echo e($absence['id_utilisateur']); ?></td>
                        <td>
                            <?php echo formaterDate($absence['date_debut']); ?>
                            <?php if ($absence['date_debut'] !== $absence['date_fin']): ?>
                                &rarr; <?php echo formaterDate($absence['date_fin']); ?>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($absence['nb_demi_journees']); ?></td>
                        <td><?php echo e(substr($absence['raison'], 0, 50)); ?><?php echo strlen($absence['raison']) > 50 ? '...' : ''; ?>
                        </td>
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
                            <span style="color: <?php echo $couleur; ?>;">
                                <?php echo getLibelleStatut($absence['statut']); ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($absence['fichier_justificatif']): ?>
                                <a href="<?php echo $base; ?>/uploads/<?php echo e($absence['fichier_justificatif']); ?>"
                                    target="_blank">Voir</a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <a
                                href="<?php echo $base; ?>/secretariat/valider.php?id=<?php echo $absence['id_absence']; ?>">Valider</a>
                            |
                            <form method="POST" style="display: inline;"
                                onsubmit="return confirm('Supprimer cette absence ?');">
                                <input type="hidden" name="action" value="supprimer">
                                <input type="hidden" name="id_absence" value="<?php echo $absence['id_absence']; ?>">
                                <button type="submit"
                                    style="color: red; border: none; background: none; cursor: pointer;">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <hr>
    <p><a href="<?php echo $base; ?>/logout.php">Se déconnecter</a></p>
</body>

</html>
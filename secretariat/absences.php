<?php
/**
 * Liste de toutes les absences - Secrétariat
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(['secretariat', 'admin']);

$base = getBasePath();
$pdo = getConnexion();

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
    <title>Liste des absences - Secrétariat</title>
</head>

<body>
    <h1>Liste des absences</h1>

    <p><a href="dashboard.php">&larr; Retour au tableau de bord</a></p>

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
                            <a href="valider.php?id=<?php echo $absence['id_absence']; ?>">Détails</a>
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
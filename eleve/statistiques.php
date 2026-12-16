<?php
/**
 * Statistiques personnelles de l'élève
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(['eleve', 'admin']);

$base = getBasePath();
$stats = getStatistiquesEleve(getIdUtilisateur());

// Récupérer les absences par mois
$pdo = getConnexion();
$stmt = $pdo->prepare("
    SELECT 
        DATE_FORMAT(date_debut, '%Y-%m') as mois,
        COUNT(*) as nb_absences,
        SUM(nb_demi_journees) as total_demi_journees
    FROM absences 
    WHERE id_utilisateur = ?
    GROUP BY DATE_FORMAT(date_debut, '%Y-%m')
    ORDER BY mois DESC
    LIMIT 12
");
$stmt->execute([getIdUtilisateur()]);
$absences_par_mois = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mes statistiques - Élève</title>
</head>

<body>
    <h1>Mes statistiques</h1>

    <p><a href="dashboard.php">&larr; Retour au tableau de bord</a></p>

    <h2>Résumé global</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Total d'absences déclarées</th>
            <td><?php echo $stats['total_absences']; ?></td>
        </tr>
        <tr>
            <th>Total de demi-journées déclarées</th>
            <td><?php echo $stats['total_demi_journees']; ?></td>
        </tr>
        <tr>
            <th>Demi-journées justifiées</th>
            <td><?php echo $stats['demi_journees_justifiees']; ?></td>
        </tr>
        <tr>
            <th>Absences justifiées</th>
            <td style="color: green;"><?php echo $stats['absences_justifiees']; ?></td>
        </tr>
        <tr>
            <th>Absences en attente</th>
            <td style="color: orange;"><?php echo $stats['absences_en_attente']; ?></td>
        </tr>
        <tr>
            <th>Absences refusées</th>
            <td style="color: red;"><?php echo $stats['absences_refusees']; ?></td>
        </tr>
    </table>

    <h2>Absences par mois</h2>
    <?php if (empty($absences_par_mois)): ?>
        <p>Aucune donnée disponible.</p>
    <?php else: ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>Mois</th>
                    <th>Nombre d'absences</th>
                    <th>Total demi-journées</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($absences_par_mois as $ligne): ?>
                    <tr>
                        <td><?php echo e($ligne['mois']); ?></td>
                        <td><?php echo $ligne['nb_absences']; ?></td>
                        <td><?php echo $ligne['total_demi_journees']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <hr>
    <p><a href="<?php echo $base; ?>/logout.php">Se déconnecter</a></p>
</body>

</html>
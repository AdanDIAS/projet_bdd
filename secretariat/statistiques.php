<?php
/**
 * Statistiques globales - Secrétariat
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(['secretariat', 'admin']);

$base = getBasePath();
$pdo = getConnexion();
$stats = getStatistiquesGlobales();

// Top élèves par nombre de demi-journées
$stmt = $pdo->query("
    SELECT id_utilisateur, 
           COUNT(*) as nb_absences, 
           SUM(nb_demi_journees) as total_demi_journees
    FROM absences
    GROUP BY id_utilisateur
    ORDER BY total_demi_journees DESC
    LIMIT 10
");
$top_eleves = $stmt->fetchAll();

// Répartition par statut
$stmt = $pdo->query("
    SELECT statut, COUNT(*) as nb, SUM(nb_demi_journees) as total_demi_journees
    FROM absences
    GROUP BY statut
");
$repartition = $stmt->fetchAll();

// Absences par mois (derniers 12 mois)
$stmt = $pdo->query("
    SELECT DATE_FORMAT(date_debut, '%Y-%m') as mois,
           COUNT(*) as nb_absences,
           SUM(nb_demi_journees) as total_demi_journees
    FROM absences
    GROUP BY DATE_FORMAT(date_debut, '%Y-%m')
    ORDER BY mois DESC
    LIMIT 12
");
$absences_par_mois = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Statistiques globales - Secrétariat</title>
</head>

<body>
    <h1>Statistiques globales</h1>

    <p><a href="dashboard.php">&larr; Retour au tableau de bord</a></p>

    <h2>Résumé général</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Total d'absences</th>
            <td><?php echo $stats['general']['total_absences']; ?></td>
        </tr>
        <tr>
            <th>Total de demi-journées</th>
            <td><?php echo $stats['general']['total_demi_journees']; ?></td>
        </tr>
        <tr>
            <th>Élèves ayant au moins une absence</th>
            <td><?php echo $stats['nb_eleves_concernes']; ?> / <?php echo $stats['nb_eleves_total']; ?></td>
        </tr>
    </table>

    <h2>Répartition par statut</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>Statut</th>
                <th>Nombre d'absences</th>
                <th>Demi-journées</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($repartition as $ligne): ?>
                <tr>
                    <td><?php echo getLibelleStatut($ligne['statut']); ?></td>
                    <td><?php echo $ligne['nb']; ?></td>
                    <td><?php echo $ligne['total_demi_journees']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Top 10 des élèves (par demi-journées)</h2>
    <?php if (empty($top_eleves)): ?>
        <p>Aucune donnée disponible.</p>
    <?php else: ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Élève</th>
                    <th>Nombre d'absences</th>
                    <th>Total demi-journées</th>
                </tr>
            </thead>
            <tbody>
                <?php $rang = 1;
                foreach ($top_eleves as $eleve): ?>
                    <tr>
                        <td><?php echo $rang++; ?></td>
                        <td><?php echo e($eleve['id_utilisateur']); ?></td>
                        <td><?php echo $eleve['nb_absences']; ?></td>
                        <td><?php echo $eleve['total_demi_journees']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <h2>Évolution mensuelle</h2>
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
<?php
/**
 * Tableau de bord Élève
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(['eleve', 'admin']);

$stats = getStatistiquesEleve(getIdUtilisateur());
$base = getBasePath();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Tableau de bord - Élève</title>
</head>

<body>
    <h1>Tableau de bord - Élève</h1>

    <p>Bienvenue, <strong><?php echo e(getIdUtilisateur()); ?></strong></p>

    <hr>

    <h2>Résumé de vos absences</h2>
    <ul>
        <li>Total d'absences déclarées : <strong><?php echo $stats['total_absences']; ?></strong></li>
        <li>Total de demi-journées : <strong><?php echo $stats['total_demi_journees']; ?></strong></li>
        <li>Absences justifiées : <strong><?php echo $stats['absences_justifiees']; ?></strong></li>
        <li>Absences en attente : <strong><?php echo $stats['absences_en_attente']; ?></strong></li>
        <li>Absences refusées : <strong><?php echo $stats['absences_refusees']; ?></strong></li>
    </ul>

    <hr>

    <h2>Menu</h2>
    <ul>
        <li><a href="declarer.php">Déclarer une absence</a></li>
        <li><a href="mes_absences.php">Voir mes absences</a></li>
        <li><a href="statistiques.php">Mes statistiques</a></li>
        <li><a href="mon_compte.php">Mon compte (RGPD)</a></li>
    </ul>

    <hr>

    <p><a href="<?php echo $base; ?>/logout.php">Se déconnecter</a></p>
    <p><small><a href="<?php echo $base; ?>/mentions_legales.php">Mentions légales</a></small></p>
</body>

</html>
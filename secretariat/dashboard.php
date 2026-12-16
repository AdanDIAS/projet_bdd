<?php
/**
 * Tableau de bord Secrétariat
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(['secretariat', 'admin']);

$base = getBasePath();
$stats = getStatistiquesGlobales();

// Absences en attente
$pdo = getConnexion();
$stmt = $pdo->query("SELECT COUNT(*) as nb FROM absences WHERE statut = 'en_attente'");
$absences_en_attente = $stmt->fetch()['nb'];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Tableau de bord - Secrétariat</title>
</head>

<body>
    <h1>Tableau de bord - Secrétariat</h1>

    <p>Bienvenue, <strong><?php echo e(getIdUtilisateur()); ?></strong> (<?php echo getLibelleRole(getRole()); ?>)</p>

    <hr>

    <h2>Résumé</h2>
    <ul>
        <li><strong style="color: orange;"><?php echo $absences_en_attente; ?></strong> absence(s) en attente de
            validation</li>
        <li>Total d'absences : <?php echo $stats['general']['total_absences']; ?></li>
        <li>Total de demi-journées : <?php echo $stats['general']['total_demi_journees']; ?></li>
        <li>Élèves concernés : <?php echo $stats['nb_eleves_concernes']; ?> / <?php echo $stats['nb_eleves_total']; ?>
        </li>
    </ul>

    <hr>

    <h2>Menu</h2>
    <ul>
        <li><a href="absences.php">Voir toutes les absences</a></li>
        <li><a href="absences.php?statut=en_attente">Absences à valider (<?php echo $absences_en_attente; ?>)</a></li>
        <li><a href="statistiques.php">Statistiques globales</a></li>
    </ul>

    <hr>

    <p><a href="<?php echo $base; ?>/logout.php">Se déconnecter</a></p>
    <p><small><a href="<?php echo $base; ?>/mentions_legales.php">Mentions légales</a></small></p>
</body>

</html>
<?php
/**
 * Tableau de bord Administrateur
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(['admin']);

$base = getBasePath();
$pdo = getConnexion();
$stats = getStatistiquesGlobales();

// Nombre d'utilisateurs par rôle
$stmt = $pdo->query("
    SELECT role, COUNT(*) as nb
    FROM utilisateurs
    GROUP BY role
");
$utilisateurs_par_role = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Absences en attente
$stmt = $pdo->query("SELECT COUNT(*) as nb FROM absences WHERE statut = 'en_attente'");
$absences_en_attente = $stmt->fetch()['nb'];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Tableau de bord - Administrateur</title>
</head>

<body>
    <h1>Tableau de bord - Administrateur</h1>

    <p>Bienvenue, <strong><?php echo e(getIdUtilisateur()); ?></strong> (Administrateur)</p>

    <hr>

    <h2>Résumé système</h2>

    <h3>Utilisateurs</h3>
    <ul>
        <li>Élèves : <strong><?php echo $utilisateurs_par_role['eleve'] ?? 0; ?></strong></li>
        <li>Secrétariat : <strong><?php echo $utilisateurs_par_role['secretariat'] ?? 0; ?></strong></li>
        <li>Administrateurs : <strong><?php echo $utilisateurs_par_role['admin'] ?? 0; ?></strong></li>
    </ul>

    <h3>Absences</h3>
    <ul>
        <li><strong style="color: orange;"><?php echo $absences_en_attente; ?></strong> absence(s) en attente</li>
        <li>Total d'absences : <?php echo $stats['general']['total_absences']; ?></li>
        <li>Total de demi-journées : <?php echo $stats['general']['total_demi_journees']; ?></li>
    </ul>

    <hr>

    <h2>Menu Administration</h2>
    <ul>
        <li><a href="utilisateurs.php">Gérer les utilisateurs</a></li>
        <li><a href="absences.php">Gérer les absences</a></li>
    </ul>

    <h2>Accès rapide</h2>
    <ul>
        <li><a href="<?php echo $base; ?>/eleve/dashboard.php">Espace Élève</a></li>
        <li><a href="<?php echo $base; ?>/secretariat/dashboard.php">Espace Secrétariat</a></li>
    </ul>

    <hr>

    <p><a href="<?php echo $base; ?>/logout.php">Se déconnecter</a></p>
    <p><small><a href="<?php echo $base; ?>/mentions_legales.php">Mentions légales</a></small></p>
</body>

</html>
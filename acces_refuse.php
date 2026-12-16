<?php
/**
 * Page d'accès refusé
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$base = getBasePath();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Accès refusé - Gestion des Absences</title>
</head>

<body>
    <h1>Accès refusé</h1>

    <p>Vous n'avez pas les droits nécessaires pour accéder à cette page.</p>

    <?php if (estConnecte()): ?>
        <p>Vous êtes connecté en tant que : <strong><?php echo e(getIdUtilisateur()); ?></strong>
            (<?php echo e(getLibelleRole(getRole())); ?>)</p>
        <p><a href="<?php echo $base; ?>/index.php">Retour à l'accueil</a></p>
    <?php else: ?>
        <p><a href="<?php echo $base; ?>/includes/cas.php">Se connecter</a></p>
    <?php endif; ?>
</body>

</html>
<?php
/**
 * Page de confirmation de suppression des données
 */
require_once __DIR__ . '/includes/auth.php';

$base = getBasePath();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Données supprimées - Gestion des Absences</title>
</head>

<body>
    <h1>Vos données ont été supprimées</h1>

    <p style="color: green;"><strong>✓ Suppression effectuée avec succès</strong></p>

    <p>Conformément à votre demande et au RGPD (droit à l'effacement), les données suivantes ont été supprimées :</p>
    <ul>
        <li>Votre compte utilisateur</li>
        <li>Toutes vos déclarations d'absence</li>
        <li>Tous les fichiers justificatifs que vous aviez uploadés</li>
    </ul>

    <p>Vous avez été automatiquement déconnecté.</p>

    <hr>

    <p><a href="<?php echo $base; ?>/includes/cas.php">Retour à la page de connexion</a></p>
    <p><a href="<?php echo $base; ?>/mentions_legales.php">Mentions légales</a></p>

</body>

</html>
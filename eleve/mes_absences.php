<?php
/**
 * Liste des absences de l'élève
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(['eleve', 'admin']);

$base = getBasePath();

// Récupération des absences
$pdo = getConnexion();
$stmt = $pdo->prepare("
    SELECT * FROM absences 
    WHERE id_utilisateur = ? 
    ORDER BY date_declaration DESC
");
$stmt->execute([getIdUtilisateur()]);
$absences = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mes absences - Élève</title>
</head>

<body>
    <h1>Mes absences</h1>

    <p><a href="dashboard.php">&larr; Retour au tableau de bord</a></p>

    <?php if (empty($absences)): ?>
        <p>Vous n'avez déclaré aucune absence.</p>
    <?php else: ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>Dates</th>
                    <th>Demi-journées</th>
                    <th>Raison</th>
                    <th>Statut</th>
                    <th>Justificatif</th>
                    <th>Date déclaration</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($absences as $absence): ?>
                    <tr>
                        <td>
                            <?php echo formaterDate($absence['date_debut']); ?>
                            <?php if ($absence['date_debut'] !== $absence['date_fin']): ?>
                                &rarr; <?php echo formaterDate($absence['date_fin']); ?>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($absence['nb_demi_journees']); ?></td>
                        <td><?php echo e($absence['raison']); ?></td>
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
                        <td><?php echo formaterDateTime($absence['date_declaration']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <hr>
    <p><a href="declarer.php">Déclarer une nouvelle absence</a></p>
    <p><a href="<?php echo $base; ?>/logout.php">Se déconnecter</a></p>
</body>

</html>
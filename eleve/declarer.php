<?php
/**
 * Déclaration d'une absence - Élève
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(['eleve', 'admin']);

$base = getBasePath();
$erreur = '';
$succes = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date_debut = $_POST['date_debut'] ?? '';
    $date_fin = $_POST['date_fin'] ?? '';
    $nb_demi_journees = intval($_POST['nb_demi_journees'] ?? 0);
    $raison = trim($_POST['raison'] ?? '');

    // Validation
    if (empty($date_debut) || empty($date_fin)) {
        $erreur = "Les dates sont obligatoires.";
    } elseif ($date_fin < $date_debut) {
        $erreur = "La date de fin doit être supérieure ou égale à la date de début.";
    } elseif ($nb_demi_journees < 1) {
        $erreur = "Le nombre de demi-journées doit être au moins 1.";
    } elseif (empty($raison)) {
        $erreur = "La raison est obligatoire.";
    } else {
        // Upload du justificatif
        $upload_result = ['success' => true, 'filename' => null];
        if (isset($_FILES['justificatif']) && $_FILES['justificatif']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload_result = uploaderJustificatif($_FILES['justificatif']);
        }

        if (!$upload_result['success']) {
            $erreur = $upload_result['error'];
        } else {
            // Insertion en base
            $pdo = getConnexion();
            $stmt = $pdo->prepare("
                INSERT INTO absences (id_utilisateur, date_debut, date_fin, nb_demi_journees, raison, fichier_justificatif)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            try {
                $stmt->execute([
                    getIdUtilisateur(),
                    $date_debut,
                    $date_fin,
                    $nb_demi_journees,
                    $raison,
                    $upload_result['filename']
                ]);
                $succes = "Votre absence a été déclarée avec succès.";
                // Reset des variables
                $date_debut = $date_fin = $raison = '';
                $nb_demi_journees = 0;
            } catch (PDOException $e) {
                $erreur = "Erreur lors de l'enregistrement : " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Déclarer une absence - Élève</title>
</head>

<body>
    <h1>Déclarer une absence</h1>

    <p><a href="dashboard.php">&larr; Retour au tableau de bord</a></p>

    <?php if ($erreur): ?>
        <p style="color: red;"><strong>Erreur :</strong> <?php echo e($erreur); ?></p>
    <?php endif; ?>

    <?php if ($succes): ?>
        <p style="color: green;"><strong>Succès :</strong> <?php echo e($succes); ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <p>
            <label for="date_debut">Date de début :</label><br>
            <input type="date" name="date_debut" id="date_debut" required value="<?php echo e($date_debut ?? ''); ?>">
        </p>

        <p>
            <label for="date_fin">Date de fin :</label><br>
            <input type="date" name="date_fin" id="date_fin" required value="<?php echo e($date_fin ?? ''); ?>">
        </p>

        <p>
            <label for="nb_demi_journees">Nombre de demi-journées manquées :</label><br>
            <input type="number" name="nb_demi_journees" id="nb_demi_journees" min="1" required
                value="<?php echo e($nb_demi_journees ?? ''); ?>">
            <br><small>Indiquez le nombre réel de demi-journées selon votre emploi du temps</small>
        </p>

        <p>
            <label for="raison">Raison de l'absence :</label><br>
            <textarea name="raison" id="raison" rows="4" cols="50" required><?php echo e($raison ?? ''); ?></textarea>
        </p>

        <p>
            <label for="justificatif">Justificatif (optionnel) :</label><br>
            <input type="file" name="justificatif" id="justificatif" accept=".pdf,.jpg,.jpeg,.png,.gif">
            <br><small>Formats acceptés : PDF, JPG, PNG, GIF (max 5 Mo)</small>
        </p>

        <p>
            <button type="submit">Déclarer l'absence</button>
        </p>
    </form>

    <hr>
    <p><a href="<?php echo $base; ?>/logout.php">Se déconnecter</a></p>
</body>

</html>
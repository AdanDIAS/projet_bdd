<?php
/**
 * Gestion des utilisateurs - Administrateur
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(['admin']);

$base = getBasePath();
$pdo = getConnexion();

$erreur = '';
$succes = '';

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Modifier le rôle d'un utilisateur
    if ($action === 'modifier_role') {
        $id_utilisateur = $_POST['id_utilisateur'] ?? '';
        $nouveau_role = $_POST['nouveau_role'] ?? '';

        if ($id_utilisateur && in_array($nouveau_role, ['eleve', 'secretariat', 'admin'])) {
            // Empêcher de se modifier soi-même
            if ($id_utilisateur === getIdUtilisateur()) {
                $erreur = "Vous ne pouvez pas modifier votre propre rôle.";
            } else {
                $stmt = $pdo->prepare("UPDATE utilisateurs SET role = ? WHERE id_utilisateur = ?");
                $stmt->execute([$nouveau_role, $id_utilisateur]);
                $succes = "Le rôle de $id_utilisateur a été modifié en " . getLibelleRole($nouveau_role);
            }
        }
    }

    // Supprimer un utilisateur
    if ($action === 'supprimer') {
        $id_utilisateur = $_POST['id_utilisateur'] ?? '';

        if ($id_utilisateur) {
            if ($id_utilisateur === getIdUtilisateur()) {
                $erreur = "Vous ne pouvez pas supprimer votre propre compte.";
            } else {
                $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id_utilisateur = ?");
                $stmt->execute([$id_utilisateur]);
                $succes = "L'utilisateur $id_utilisateur a été supprimé.";
            }
        }
    }

    // Ajouter un utilisateur
    if ($action === 'ajouter') {
        $id_utilisateur = trim($_POST['id_utilisateur'] ?? '');
        $role = $_POST['role'] ?? 'eleve';

        if (!preg_match('/^[a-zA-Z][0-9]+$/', $id_utilisateur)) {
            $erreur = "Format d'identifiant invalide.";
        } elseif (!in_array($role, ['eleve', 'secretariat', 'admin'])) {
            $erreur = "Rôle invalide.";
        } else {
            // Vérifier si l'utilisateur existe déjà
            $stmt = $pdo->prepare("SELECT id_utilisateur FROM utilisateurs WHERE id_utilisateur = ?");
            $stmt->execute([$id_utilisateur]);

            if ($stmt->fetch()) {
                $erreur = "Cet utilisateur existe déjà.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO utilisateurs (id_utilisateur, role) VALUES (?, ?)");
                $stmt->execute([$id_utilisateur, $role]);
                $succes = "L'utilisateur $id_utilisateur a été créé avec le rôle " . getLibelleRole($role);
            }
        }
    }
}

// Récupérer tous les utilisateurs
$stmt = $pdo->query("SELECT * FROM utilisateurs ORDER BY role, id_utilisateur");
$utilisateurs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion des utilisateurs - Administrateur</title>
</head>

<body>
    <h1>Gestion des utilisateurs</h1>

    <p><a href="dashboard.php">&larr; Retour au tableau de bord</a></p>

    <?php if ($erreur): ?>
        <p style="color: red;"><strong>Erreur :</strong> <?php echo e($erreur); ?></p>
    <?php endif; ?>

    <?php if ($succes): ?>
        <p style="color: green;"><strong>Succès :</strong> <?php echo e($succes); ?></p>
    <?php endif; ?>

    <h2>Ajouter un utilisateur</h2>
    <form method="POST">
        <input type="hidden" name="action" value="ajouter">
        <label for="id_utilisateur">Identifiant :</label>
        <input type="text" name="id_utilisateur" id="id_utilisateur" placeholder="p12345678" required>

        <label for="role">Rôle :</label>
        <select name="role" id="role">
            <option value="eleve">Élève</option>
            <option value="secretariat">Secrétariat</option>
            <option value="admin">Administrateur</option>
        </select>

        <button type="submit">Ajouter</button>
    </form>

    <hr>

    <h2>Liste des utilisateurs (<?php echo count($utilisateurs); ?>)</h2>

    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>Identifiant</th>
                <th>Rôle actuel</th>
                <th>Date création</th>
                <th>Modifier le rôle</th>
                <th>Supprimer</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($utilisateurs as $user): ?>
                <tr>
                    <td>
                        <?php echo e($user['id_utilisateur']); ?>
                        <?php if ($user['id_utilisateur'] === getIdUtilisateur()): ?>
                            <em>(vous)</em>
                        <?php endif; ?>
                    </td>
                    <td><?php echo getLibelleRole($user['role']); ?></td>
                    <td><?php echo formaterDateTime($user['date_creation']); ?></td>
                    <td>
                        <?php if ($user['id_utilisateur'] !== getIdUtilisateur()): ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="modifier_role">
                                <input type="hidden" name="id_utilisateur" value="<?php echo e($user['id_utilisateur']); ?>">
                                <select name="nouveau_role">
                                    <option value="eleve" <?php echo $user['role'] === 'eleve' ? 'selected' : ''; ?>>Élève
                                    </option>
                                    <option value="secretariat" <?php echo $user['role'] === 'secretariat' ? 'selected' : ''; ?>>
                                        Secrétariat</option>
                                    <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin
                                    </option>
                                </select>
                                <button type="submit">Modifier</button>
                            </form>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($user['id_utilisateur'] !== getIdUtilisateur()): ?>
                            <form method="POST" style="display: inline;"
                                onsubmit="return confirm('Supprimer cet utilisateur ?');">
                                <input type="hidden" name="action" value="supprimer">
                                <input type="hidden" name="id_utilisateur" value="<?php echo e($user['id_utilisateur']); ?>">
                                <button type="submit" style="color: red;">Supprimer</button>
                            </form>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <hr>
    <p><a href="<?php echo $base; ?>/logout.php">Se déconnecter</a></p>
</body>

</html>
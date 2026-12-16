<?php
/**
 * Gestion de l'authentification et des sessions
 * Intégration avec le système CAS (cas.php)
 */

// Démarrer la session si pas déjà fait
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

/**
 * Retourne le chemin de base du projet
 */
function getBasePath()
{
    // Détecte automatiquement le chemin de base
    $script = $_SERVER['SCRIPT_NAME'];
    $path = dirname(dirname($script));
    return ($path === '\\' || $path === '/') ? '' : $path;
}

/**
 * Vérifie si l'utilisateur est connecté via CAS
 * @return bool
 */
function estConnecte()
{
    return isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true && isset($_SESSION['user']);
}

/**
 * Convertit le rôle CAS vers le rôle de notre application
 * @param string $roleCas Rôle du système CAS (etudiant, secretariat, admin)
 * @return string Rôle de l'application (eleve, secretariat, admin)
 */
function convertirRole($roleCas)
{
    $mapping = [
        'etudiant' => 'eleve',
        'secretariat' => 'secretariat',
        'admin' => 'admin'
    ];
    return $mapping[$roleCas] ?? 'eleve';
}

/**
 * Vérifie si l'utilisateur a l'un des rôles autorisés
 * @param array $roles_autorises Liste des rôles autorisés (eleve, secretariat, admin)
 * @return bool
 */
function verifierRole($roles_autorises)
{
    if (!estConnecte()) {
        return false;
    }
    $role = getRoleUtilisateur();
    return in_array($role, $roles_autorises);
}

function exigerConnexion()
{
    if (!estConnecte()) {
        // Redirige vers la page d'authentification CAS
        $base = getBasePath();
        $redirect = urlencode($_SERVER['REQUEST_URI']);
        header('Location: ' . $base . '/includes/cas.php?redirect=' . $redirect);
        exit;
    }

    // Synchroniser l'utilisateur avec la base de données
    synchroniserUtilisateur();
}

/**
 * Synchronise l'utilisateur CAS avec notre base de données
 */
function synchroniserUtilisateur()
{
    if (!estConnecte()) {
        return;
    }

    $id_utilisateur = strtolower($_SESSION['user']); // Normaliser en minuscules
    $role_cas = $_SESSION['role'] ?? 'etudiant';
    $role_app = convertirRole($role_cas);

    $pdo = getConnexion();

    // Vérifier si l'utilisateur existe
    $stmt = $pdo->prepare("SELECT id_utilisateur, role FROM utilisateurs WHERE LOWER(id_utilisateur) = ?");
    $stmt->execute([$id_utilisateur]);
    $utilisateur = $stmt->fetch();

    if (!$utilisateur) {
        // Créer l'utilisateur avec le rôle du CAS
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (id_utilisateur, role) VALUES (?, ?)");
        $stmt->execute([$id_utilisateur, $role_app]);
    }
}

/**
 * Exige un rôle spécifique, redirige vers accès refusé sinon
 * @param array $roles_autorises Liste des rôles autorisés
 */
function exigerRole($roles_autorises)
{
    exigerConnexion();
    if (!verifierRole($roles_autorises)) {
        header('Location: ' . getBasePath() . '/acces_refuse.php');
        exit;
    }
}

/**
 * Retourne l'ID de l'utilisateur connecté (depuis CAS)
 * @return string|null
 */
function getIdUtilisateur()
{
    return $_SESSION['user'] ?? null;
}

/**
 * Retourne le rôle de l'utilisateur (converti depuis CAS)
 * @return string|null
 */
function getRoleUtilisateur()
{
    if (!isset($_SESSION['role'])) {
        return null;
    }
    return convertirRole($_SESSION['role']);
}

/**
 * Alias pour getRoleUtilisateur (compatibilité)
 */
function getRole()
{
    return getRoleUtilisateur();
}

/**
 * Redirige vers le dashboard selon le rôle
 */
function redirigerSelonRole()
{
    $base = getBasePath();

    if (!estConnecte()) {
        // Redirige vers CAS
        $redirect = urlencode($_SERVER['REQUEST_URI']);
        header('Location: ' . $base . '/includes/cas.php?redirect=' . $redirect);
        exit;
    }

    $role = getRoleUtilisateur();

    switch ($role) {
        case 'admin':
            header('Location: ' . $base . '/admin/dashboard.php');
            break;
        case 'secretariat':
            header('Location: ' . $base . '/secretariat/dashboard.php');
            break;
        case 'eleve':
        default:
            header('Location: ' . $base . '/eleve/dashboard.php');
            break;
    }
    exit;
}

/**
 * Déconnecte l'utilisateur (redirige vers CAS logout)
 */
function deconnecter()
{
    $base = getBasePath();
    // Redirige vers le logout CAS avec redirection vers login
    header('Location: ' . $base . '/includes/cas.php?action=logout&redirect=' . urlencode($base . '/includes/cas.php'));
    exit;
}
?>
<?php
/**
 * Fonctions utilitaires
 */

require_once __DIR__ . '/../config/database.php';

// Configuration des uploads
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('EXTENSIONS_AUTORISEES', ['pdf', 'jpg', 'jpeg', 'png', 'gif']);
define('TAILLE_MAX', 5 * 1024 * 1024); // 5 Mo

/**
 * Gère l'upload d'un fichier justificatif
 * @param array $fichier $_FILES['nom_du_champ']
 * @return array ['success' => bool, 'filename' => string|null, 'error' => string|null]
 */
function uploaderJustificatif($fichier)
{
    // Vérifier si un fichier a été envoyé
    if (!isset($fichier) || $fichier['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => true, 'filename' => null, 'error' => null];
    }

    // Vérifier les erreurs d'upload
    if ($fichier['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'filename' => null, 'error' => 'Erreur lors de l\'upload du fichier'];
    }

    // Vérifier la taille
    if ($fichier['size'] > TAILLE_MAX) {
        return ['success' => false, 'filename' => null, 'error' => 'Le fichier est trop volumineux (max 5 Mo)'];
    }

    // Vérifier l'extension
    $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, EXTENSIONS_AUTORISEES)) {
        return ['success' => false, 'filename' => null, 'error' => 'Extension non autorisée (PDF, JPG, PNG, GIF uniquement)'];
    }

    // Créer le dossier uploads si nécessaire
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    // Générer un nom unique
    $nouveau_nom = uniqid('justif_') . '_' . time() . '.' . $extension;
    $chemin_destination = UPLOAD_DIR . $nouveau_nom;

    // Déplacer le fichier
    if (move_uploaded_file($fichier['tmp_name'], $chemin_destination)) {
        return ['success' => true, 'filename' => $nouveau_nom, 'error' => null];
    }

    return ['success' => false, 'filename' => null, 'error' => 'Impossible de sauvegarder le fichier'];
}

/**
 * Formate une date pour l'affichage
 * @param string $date Date au format Y-m-d ou datetime
 * @return string Date formatée
 */
function formaterDate($date)
{
    if (empty($date)) {
        return '-';
    }
    $timestamp = strtotime($date);
    return date('d/m/Y', $timestamp);
}

/**
 * Formate une date avec heure
 * @param string $datetime Datetime
 * @return string
 */
function formaterDateTime($datetime)
{
    if (empty($datetime)) {
        return '-';
    }
    $timestamp = strtotime($datetime);
    return date('d/m/Y à H:i', $timestamp);
}

/**
 * Retourne le libellé d'un statut
 * @param string $statut
 * @return string
 */
function getLibelleStatut($statut)
{
    $libelles = [
        'en_attente' => 'En attente',
        'justifiee' => 'Justifiée',
        'refusee' => 'Refusée'
    ];
    return $libelles[$statut] ?? $statut;
}

/**
 * Retourne le libellé d'un rôle
 * @param string $role
 * @return string
 */
function getLibelleRole($role)
{
    $libelles = [
        'eleve' => 'Élève',
        'secretariat' => 'Secrétariat',
        'admin' => 'Administrateur'
    ];
    return $libelles[$role] ?? $role;
}

/**
 * Calcule les statistiques d'un élève
 * @param string $id_utilisateur
 * @return array
 */
function getStatistiquesEleve($id_utilisateur)
{
    $pdo = getConnexion();

    $stats = [
        'total_absences' => 0,
        'total_demi_journees' => 0,
        'absences_justifiees' => 0,
        'absences_en_attente' => 0,
        'absences_refusees' => 0,
        'demi_journees_justifiees' => 0
    ];

    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_absences,
            COALESCE(SUM(nb_demi_journees), 0) as total_demi_journees,
            SUM(CASE WHEN statut = 'justifiee' THEN 1 ELSE 0 END) as absences_justifiees,
            SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as absences_en_attente,
            SUM(CASE WHEN statut = 'refusee' THEN 1 ELSE 0 END) as absences_refusees,
            COALESCE(SUM(CASE WHEN statut = 'justifiee' THEN nb_demi_journees ELSE 0 END), 0) as demi_journees_justifiees
        FROM absences 
        WHERE id_utilisateur = ?
    ");
    $stmt->execute([$id_utilisateur]);
    $result = $stmt->fetch();

    if ($result) {
        $stats = $result;
    }

    return $stats;
}

/**
 * Calcule les statistiques globales
 * @return array
 */
function getStatistiquesGlobales()
{
    $pdo = getConnexion();

    $stats = [];

    // Statistiques générales
    $stmt = $pdo->query("
        SELECT 
            COUNT(*) as total_absences,
            COALESCE(SUM(nb_demi_journees), 0) as total_demi_journees,
            SUM(CASE WHEN statut = 'justifiee' THEN 1 ELSE 0 END) as absences_justifiees,
            SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as absences_en_attente,
            SUM(CASE WHEN statut = 'refusee' THEN 1 ELSE 0 END) as absences_refusees
        FROM absences
    ");
    $stats['general'] = $stmt->fetch();

    // Nombre d'élèves avec au moins une absence
    $stmt = $pdo->query("SELECT COUNT(DISTINCT id_utilisateur) as nb_eleves FROM absences");
    $stats['nb_eleves_concernes'] = $stmt->fetch()['nb_eleves'];

    // Nombre total d'élèves
    $stmt = $pdo->query("SELECT COUNT(*) as nb FROM utilisateurs WHERE role = 'eleve'");
    $stats['nb_eleves_total'] = $stmt->fetch()['nb'];

    return $stats;
}

/**
 * Échappe une valeur pour l'affichage HTML
 * @param string $valeur
 * @return string
 */
function e($valeur)
{
    return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8');
}
?>
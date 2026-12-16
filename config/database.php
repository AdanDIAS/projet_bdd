<?php
/**
 * Configuration de la connexion à la base de données
 * Modifier les paramètres selon votre environnement
 */

// Paramètres de connexion
define('DB_HOST', 'localhost');
define('DB_NAME', 'gestion_absences');
define('DB_USER', 'root');           // À modifier selon votre config
define('DB_PASS', '');               // À modifier selon votre config
define('DB_CHARSET', 'utf8mb4');

/**
 * Fonction pour obtenir une connexion PDO
 * @return PDO Instance de connexion
 */
function getConnexion()
{
    static $pdo = null;

    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Erreur de connexion à la base de données : " . $e->getMessage());
        }
    }

    return $pdo;
}
?>
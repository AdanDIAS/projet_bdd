<?php
/**
 * Page d'accueil - Redirige selon l'état de connexion
 * Utilise le système CAS pour l'authentification
 */
require_once __DIR__ . '/includes/auth.php';

// Si connecté, redirige vers le dashboard approprié
// Sinon, exigerConnexion() redirigera automatiquement vers CAS
exigerConnexion();
redirigerSelonRole();
?>
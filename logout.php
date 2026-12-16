<?php
/**
 * Page de déconnexion
 * Redirige vers le logout CAS
 */
require_once __DIR__ . '/includes/auth.php';

// La fonction deconnecter() gère la redirection vers CAS
deconnecter();
?>
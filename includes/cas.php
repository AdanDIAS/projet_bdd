<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Vérifie si l'utilisateur est connecté et possède l'un des rôles autorisés.
 * @param array $rolesAutorises Tableau des rôles acceptés (ex: ['admin', 'prof'])
 */
function verifierAcces($rolesAutorises = [])
{
    // 1. S'assurer que l'utilisateur est authentifié via CAS
    $auth = Authent();

    // 2. Vérifier si un rôle est défini dans la session
    if (!isset($_SESSION['role'])) {
        // Si pas de rôle, on renvoie à l'accueil pour qu'il soit attribué
        header("Location: /accueil.php");
        exit();
    }

    // 3. Vérifier si le rôle de l'utilisateur fait partie des rôles autorisés
    // Si $rolesAutorises est vide, on accepte tout le monde (juste connecté)
    if (!empty($rolesAutorises) && !in_array($_SESSION['role'], $rolesAutorises)) {
        // Rôle non autorisé -> Stop et affichage d'erreur
        die("<h1>Accès Interdit</h1><p>Vous n'avez pas les droits (Rôle actuel : " . htmlspecialchars($_SESSION['role']) . "). <a href='/accueil.php'>Retour</a></p>");
    }
}


// Tableau des utilisateurs autorisés avec leurs rôles
$users = [
    'p12345678' => '12345678',
    'p00000000' => '000',
    'prof' => 'prof+',
    // Utilisateurs de test
    'P12345678' => 'test',
    'P11111111' => 'test',
    'P22222222' => 'test',
    'S00000001' => 'test',
    'A00000001' => 'test',
];

// Rôles associés aux utilisateurs
$userRoles = [
    'P12345678' => 'etudiant',
    'P11111111' => 'etudiant',
    'P22222222' => 'etudiant',
    'S00000001' => 'secretariat',
    'A00000001' => 'admin',
    // Anciens utilisateurs
    'p12345678' => 'etudiant',
    'p00000000' => 'etudiant',
    'prof' => 'secretariat',
];

// Gestion de la déconnexion
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();

    // Modification : On vérifie si un paramètre 'redirect' est passé dans l'URL
    if (isset($_GET['redirect']) && !empty($_GET['redirect'])) {
        $redirect = $_GET['redirect'];
    } else {
        // Comportement par défaut (si pas de redirect spécifié)
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $redirect = rtrim(dirname($path), '/') . '/';
    }

    header("Location: $redirect");
    exit();
}

// Fonction pour simuler l'authentification CAS
function Authent($url = '')
{
    if (isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true) {
        return [
            'username' => $_SESSION['user'],
            'ticket' => $_SESSION['cas_ticket'] ?? null,
        ];
    } else {
        // Redirige vers la page d'authentification
        $redirect = urlencode($_SERVER['REQUEST_URI']);
        if ($url)
            $redirect = $url;

        header("Location: cas.php?redirect=$redirect");
        exit();
    }
}

// Traitement du formulaire de connexion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login']) && isset($_POST['password']) && isset($_POST['redirect'])) {
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';
    $redirect = $_POST['redirect'] ?? '';

    // Si redirect est vide ou pointe vers index.php local, rediriger vers la racine du projet
    if (empty($redirect) || $redirect === 'index.php') {
        // Calculer le chemin de base du projet (remonter d'un niveau depuis includes/)
        $script = $_SERVER['SCRIPT_NAME'];
        $base = dirname(dirname($script));
        $redirect = ($base === '\\' || $base === '/') ? '/' : $base . '/';
    }

    if (isset($users[$login]) && $users[$login] === $password) {
        $_SESSION['user'] = $login;
        $_SESSION['authenticated'] = true;
        $_SESSION['cas_ticket'] = 'TKT_' . uniqid(); // Simulation d'un ticket CAS
        // Attribution du rôle
        $_SESSION['role'] = $userRoles[$login] ?? 'etudiant';
        header("Location: $redirect");
        exit();
    } else {
        $error = "Identifiants incorrects.";
    }
}

// Affichage du formulaire si non authentifié
if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true):
    ?>
    <!DOCTYPE html>
    <html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Portail d'authentification</title>
        <style>
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background-color: #f4f4f9;
                margin: 0;
                padding: 0;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                color: #333;
            }

            .login-container {
                background: white;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                padding: 30px;
                width: 100%;
                max-width: 400px;
                text-align: center;
            }

            .logo {
                margin-bottom: 20px;
            }

            .logo img {
                max-width: 120px;
            }

            h1 {
                margin: 0 0 20px;
                color: #2c3e50;
                font-size: 22px;
            }

            .form-group {
                margin-bottom: 20px;
                text-align: left;
            }

            label {
                display: block;
                margin-bottom: 8px;
                font-weight: 600;
                color: #555;
            }

            input[type="text"],
            input[type="password"] {
                width: 100%;
                padding: 10px;
                border: 1px solid #ddd;
                border-radius: 4px;
                font-size: 16px;
                box-sizing: border-box;
            }

            button {
                background-color: #3498db;
                color: white;
                border: none;
                padding: 12px;
                border-radius: 4px;
                cursor: pointer;
                font-size: 16px;
                width: 100%;
                transition: background-color 0.3s;
            }

            button:hover {
                background-color: #2980b9;
            }

            .error {
                color: #e74c3c;
                margin-bottom: 15px;
                font-weight: 600;
            }

            .footer {
                margin-top: 20px;
                font-size: 14px;
                color: #7f8c8d;
            }
        </style>
    </head>

    <body>
        <div class="login-container">
            <div class="logo">
                <svg xmlns="http://www.w3.org/2000/svg" width="120" height="80" viewBox="0 0 120 80">
                    <rect x="0" y="20" width="120" height="40" rx="5" fill="#2c3e50" />
                    <text x="60" y="50" font-family="Arial, sans-serif" font-size="24" font-weight="bold"
                        text-anchor="middle" fill="white">GEII</text>
                    <path d="M30 30 L40 10 L50 30 L45 30 L40 40 L35 30 Z" fill="#f1c40f" />
                    <text x="60" y="75" font-family="Arial, sans-serif" font-size="8" text-anchor="middle" fill="#7f8c8d">
                        GEII Lyon
                    </text>
                </svg>
            </div>
            <h1>Connexion au portail</h1>

            <?php if (isset($error)): ?>
                <p class="error"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form method="post">
                <input type="hidden" name="redirect"
                    value="<?php echo htmlspecialchars($_GET['redirect'] ?? 'index.php'); ?>">

                <div class="form-group">
                    <label for="login">Identifiant</label>
                    <input type="text" id="login" name="login" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit">Se connecter</button>

                <div class="footer">
                    <p>© 2025 GEII Lyon. Tous droits réservés.</p>
                </div>
            </form>
        </div>
    </body>

    </html>
<?php endif; ?>
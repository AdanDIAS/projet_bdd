<?php
/**
 * MENTIONS LÉGALES GÉNÉRÉES PAR CHATGPT
 * 
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$base = getBasePath();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mentions Légales - Gestion des Absences</title>
</head>

<body>
    <h1>Mentions Légales et Politique de Confidentialité</h1>

    <p style="background-color: #fff3cd; border: 1px solid #ffc107; padding: 10px; border-radius: 5px;">
        <strong>⚠️ Note :</strong> Cette page a été générée par ChatGPT et doit être adaptée selon votre établissement.
    </p>

    <p><a href="<?php echo $base; ?>/">&larr; Retour à l'accueil</a></p>

    <hr>

    <h2>1. Responsable du traitement</h2>
    <p>
        <strong>Établissement :</strong> IUT Gratte Ciel - Département GEII<br>
        <strong>Adresse :</strong> 17 Rue de France, 69100 Villeurbanne<br>
    </p>
    <p>
        <strong>Délégué à la Protection des Données (DPO) :</strong><br>
        Pour toute question concernant vos données personnelles, contactez :
    </p>

    <hr>

    <h2>2. Données collectées</h2>
    <p>Dans le cadre de la gestion des absences, nous collectons les données suivantes :</p>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Donnée</th>
            <th>Finalité</th>
            <th>Base légale</th>
        </tr>
        <tr>
            <td>Identifiant utilisateur</td>
            <td>Identification de l'élève</td>
            <td>Exécution d'une mission d'intérêt public (suivi scolaire)</td>
        </tr>
        <tr>
            <td>Dates d'absence</td>
            <td>Suivi des absences</td>
            <td>Exécution d'une mission d'intérêt public</td>
        </tr>
        <tr>
            <td>Nombre de demi-journées</td>
            <td>Calcul des statistiques</td>
            <td>Exécution d'une mission d'intérêt public</td>
        </tr>
        <tr>
            <td>Raison de l'absence</td>
            <td>Justification de l'absence</td>
            <td>Exécution d'une mission d'intérêt public</td>
        </tr>
        <tr>
            <td>Justificatif (fichier)</td>
            <td>Preuve documentaire</td>
            <td>Exécution d'une mission d'intérêt public</td>
        </tr>
    </table>

    <hr>

    <h2>3. Durée de conservation</h2>
    <p>Les données sont conservées pendant la durée de la scolarité de l'élève, puis archivées conformément aux
        obligations légales de l'établissement.</p>

    <hr>

    <h2>4. Vos droits (RGPD)</h2>
    <p>Conformément au Règlement Général sur la Protection des Données (RGPD), vous disposez des droits suivants :</p>
    <ul>
        <li><strong>Droit d'accès :</strong> Vous pouvez consulter toutes vos données via la page "Mes absences".</li>
        <li><strong>Droit de rectification :</strong> Contactez le secrétariat pour corriger des informations erronées.
        </li>
        <li><strong>Droit à l'effacement :</strong> Vous pouvez demander la suppression de vos données via la page "Mon
            compte".</li>
        <li><strong>Droit à la portabilité :</strong> Vous pouvez demander l'export de vos données.</li>
        <li><strong>Droit d'opposition :</strong> Vous pouvez vous opposer au traitement de vos données.</li>
    </ul>
    <p>Pour exercer ces droits, contactez le DPO à l'adresse indiquée ci-dessus.</p>

    <hr>

    <h2>5. Sécurité des données</h2>
    <p>Nous mettons en œuvre les mesures techniques suivantes pour protéger vos données :</p>
    <ul>
        <li>Authentification sécurisée via le système CAS de l'établissement</li>
        <li>Chiffrement des communications (HTTPS)</li>
        <li>Contrôle d'accès basé sur les rôles</li>
        <li>Protection contre les injections SQL (requêtes préparées)</li>
        <li>Protection contre les failles XSS (échappement des données)</li>
    </ul>

    <hr>

    <h2>6. Cookies</h2>
    <p>Ce site utilise uniquement un cookie de session technique nécessaire au fonctionnement de l'application. Aucun
        cookie publicitaire ou de tracking n'est utilisé.</p>



    <p><em>Dernière mise à jour : <?php echo date('d/m/Y'); ?></em></p>

</body>

</html>
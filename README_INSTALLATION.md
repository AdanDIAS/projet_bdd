# Gestion des Absences - Guide d'Installation

## Prérequis

- **Debian** 11 ou 12 (ou Ubuntu 20.04+)
- **Apache2** avec mod_rewrite
- **PHP** 8.0+ avec extensions : `pdo`, `pdo_mysql`
- **MariaDB** ou **MySQL** 5.7+

---

## Installation sur Debian

### 1. Installer les paquets nécessaires

```bash
sudo apt update
sudo apt install apache2 php php-pdo php-mysql mariadb-server -y
```

### 2. Activer Apache et MariaDB

```bash
sudo systemctl enable apache2 mariadb
sudo systemctl start apache2 mariadb
```

### 3. Sécuriser MariaDB

```bash
sudo mysql_secure_installation
```

Répondez `Y` à toutes les questions et définissez un mot de passe root.

### 4. Créer la base de données

```bash
sudo mysql -u root -p
```

Dans le shell MySQL :

```sql
CREATE DATABASE gestion_absences CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'absence_user'@'localhost' IDENTIFIED BY 'votre_mot_de_passe';
GRANT ALL PRIVILEGES ON gestion_absences.* TO 'absence_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 5. Copier les fichiers du projet

```bash
sudo cp -r projet_bdd /var/www/html/absences
sudo chown -R www-data:www-data /var/www/html/absences
sudo chmod -R 755 /var/www/html/absences
sudo chmod -R 775 /var/www/html/absences/uploads
```

### 6. Importer les tables SQL

```bash
mysql -u absence_user -p gestion_absences < /var/www/html/absences/sql/create_tables.sql
mysql -u absence_user -p gestion_absences < /var/www/html/absences/sql/insert_test_data.sql
```

### 7. Configurer la connexion à la BDD

Éditez le fichier `config/database.php` :

```bash
sudo nano /var/www/html/absences/config/database.php
```

Modifiez les lignes :

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'gestion_absences');
define('DB_USER', 'absence_user');
define('DB_PASS', 'votre_mot_de_passe');
```

### 8. Configurer Apache (optionnel)

Pour un accès direct via `http://monserveur/` :

```bash
sudo nano /etc/apache2/sites-available/absences.conf
```

```apache
<VirtualHost *:80>
    ServerName absences.local
    DocumentRoot /var/www/html/absences
    
    <Directory /var/www/html/absences>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

```bash
sudo a2ensite absences.conf
sudo a2enmod rewrite
sudo systemctl reload apache2
```

---

## Vérification

1. Accédez à `http://votre-ip/absences/`
2. Vous devriez voir la page de connexion CAS
3. Connectez-vous avec un compte test (voir README_UTILISATION.md)

---

## Dépannage

| Problème | Solution |
|----------|----------|
| Page blanche | `sudo tail -f /var/log/apache2/error.log` |
| Erreur BDD | Vérifiez `config/database.php` |
| Upload échoue | `sudo chmod 775 uploads/` |
| Session perdue | Vérifiez que `php-session` est installé |

---

## Structure des fichiers

```
/var/www/html/absences/
├── config/database.php      # Configuration BDD
├── includes/
│   ├── auth.php             # Authentification
│   ├── cas.php              # Simulation CAS
│   └── functions.php        # Fonctions utilitaires
├── eleve/                   # Pages élève
├── secretariat/             # Pages secrétariat
├── admin/                   # Pages admin
├── uploads/                 # Fichiers justificatifs
└── sql/                     # Scripts SQL
```

---

## Conformité RGPD

### Pourquoi ce projet doit respecter le RGPD ?

Ce projet utilise des **données pseudonymisées** (identifiants `P12345678`), mais cela **ne dispense pas** du respect du RGPD.

| Concept | Définition | RGPD applicable ? |
|---------|------------|-------------------|
| **Pseudonymisation** | Les données utilisent un identifiant qui *peut être rattaché* à une personne (via le CAS) | ✅ **Oui** |
| **Anonymisation** | Les données sont *irréversiblement* anonymisées et ne peuvent plus jamais être rattachées à une personne | ❌ Non |

### Raisons de l'application du RGPD

1. **Identifiants rattachables** : L'authentification CAS permet de relier `P12345678` à un étudiant réel
2. **Données personnelles indirectes** : Dates d'absence et raisons permettent d'identifier indirectement une personne
3. **Données sensibles** : Les justificatifs médicaux sont des données de santé (catégorie spéciale RGPD Art. 9)

### Mesures de conformité implémentées

| Obligation RGPD | Implémentation |
|-----------------|----------------|
| **Information** | Page `mentions_legales.php` accessible depuis toutes les pages |
| **Droit d'accès** | Page "Mes absences" affiche toutes les données de l'élève |
| **Droit à l'effacement** | Bouton "Supprimer mes données" dans l'espace élève |
| **Minimisation** | Seul l'identifiant est stocké (pas de nom/prénom en base) |
| **Sécurité** | Requêtes préparées, échappement XSS, contrôle d'accès par rôle |

### Avantages de la pseudonymisation

La pseudonymisation n'exempte pas du RGPD, mais elle offre des **avantages de sécurité** :

- ✅ En cas de fuite de données, les noms ne sont pas directement exposés
- ✅ Minimisation des données (principe RGPD)
- ✅ Séparation des responsabilités (l'identité est gérée par le CAS externe)

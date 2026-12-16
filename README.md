# Gestion des Absences - IUT Lyon

> Projet réalisé dans le cadre de ma formation à l'**IUT Lyon** (Département GEII)

---

## Description du projet

Ce projet est une **application web de gestion des absences étudiantes** développée en PHP/MySQL. Il permet de gérer le cycle complet de déclaration, validation et suivi des absences dans un établissement d'enseignement supérieur.

### Fonctionnalités principales

| Rôle | Fonctionnalités |
|------|-----------------|
| **Élève** | Déclarer une absence, uploader un justificatif, consulter l'historique |
| **Secrétariat** | Valider/refuser les absences, consulter les statistiques |
| **Administrateur** | Gestion des utilisateurs, accès complet |

---

## Technologies utilisées

- **Backend** : PHP 8.0+
- **Base de données** : MySQL
- **Frontend** : HTML, CSS
- **Serveur** : Apache2
- **Authentification** : Simulation CAS (Central Authentication Service)

---

## Schéma de la Base de Données

![Schéma de la base de données](./DataBase.png)

---

## Tests Effectués

| Type de test | Description | Statut |
|--------------|-------------|--------|
| **Vérification des rôles** | Test des accès selon le rôle (élève, secrétariat, admin) | Validé |
| **Vérification des permissions** | Contrôle des actions autorisées par rôle | Validé |
| **Compatibilité navigateur** | Tests sur Chrome, Firefox, Edge, Safari | Validé |

---

## Documentation

Pour plus d'informations, consultez les guides détaillés :

| Guide | Description |
|-------|-------------|
| [CAHIER_DES_CHARGES.md](./CAHIER_DES_CHARGES.md) | Cahier des charges du projet |
| [README_INSTALLATION.md](./README_INSTALLATION.md) | Guide complet d'installation sur Debian/Ubuntu |
| [README_UTILISATION.md](./README_UTILISATION.md) | Guide d'utilisation de l'application |

---

## Conformité RGPD

Ce projet respecte le **Règlement Général sur la Protection des Données** (RGPD) :

- Page de mentions légales accessible
- Droit d'accès aux données personnelles
- Droit à l'effacement ("droit à l'oubli")
- Minimisation des données (pseudonymisation)
- Sécurité des données (requêtes préparées, contrôle d'accès)

> Pour plus de détails sur la conformité RGPD, consultez la section dédiée dans le [README d'installation](./README_INSTALLATION.md#conformité-rgpd).

---

## Démarrage rapide

1. Clonez le dépôt
2. Suivez le [guide d'installation](./README_INSTALLATION.md)
3. Consultez le [guide d'utilisation](./README_UTILISATION.md) pour les comptes de test
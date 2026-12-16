# Cahier des Charges - Gestion des Absences

> Projet IUT Gratte Ciel - Département GEII

---

## 1. Contexte et Objectifs

### 1.1 Contexte
Application web de gestion des absences pour un établissement d'enseignement supérieur.

### 1.2 Objectifs
- Permettre aux élèves de déclarer leurs absences
- Permettre au secrétariat de valider/refuser les absences
- Fournir des statistiques sur les absences
- Assurer la conformité RGPD

---

## 2. Acteurs du Système

| Acteur | Description |
|--------|-------------|
| **Élève** | Déclare ses absences et consulte son historique |
| **Secrétariat** | Valide ou refuse les absences déclarées |
| **Administrateur** | Gère les utilisateurs et a un accès complet |

---

## 3. Fonctionnalités

### 3.1 Élève
- [ ] Se connecter via CAS
- [ ] Déclarer une absence (dates, motif)
- [ ] Uploader un justificatif (PDF, JPG, PNG)
- [ ] Consulter l'historique de ses absences
- [ ] Voir les statistiques personnelles
- [ ] Supprimer ses données (droit à l'oubli RGPD)

### 3.2 Secrétariat
- [ ] Consulter la liste des absences
- [ ] Valider ou refuser une absence
- [ ] Consulter les statistiques globales

### 3.3 Administrateur
- [ ] Gérer les utilisateurs
- [ ] Modifier les rôles des utilisateurs
- [ ] Accès à toutes les fonctionnalités

---

## 4. Contraintes Techniques

### 4.1 Technologies
| Composant | Technologie |
|-----------|-------------|
| Backend | PHP |
| Base de données | MySQL |
| Frontend | HTML, CSS |
| Serveur | Apache2 |
| Authentification | CAS (simulé) |

### 4.2 Sécurité
- Requêtes préparées (protection SQL injection)
- Échappement des données (protection XSS)
- Contrôle d'accès basé sur les rôles
- Sessions sécurisées

---

## 5. Conformité RGPD

- Mentions légales accessibles
- Droit d'accès aux données
- Droit à l'effacement
- Minimisation des données
- Sécurité des données


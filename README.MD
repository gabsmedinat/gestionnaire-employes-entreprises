# Gestionnaire d'Employés et Entreprises

*Projet académique réalisé dans le cadre du cours de **Programmation Web-Serveur**.*

Un système de gestion développé en PHP et MySQL permettant d'administrer un annuaire d'entreprises et de leurs employés associés. Ce projet permet d'ajouter, modifier, consulter et supprimer des fiches d'entreprises ainsi que les coordonnées des employés (adresses multiples, numéros de téléphone, etc.).

> **Note :** La structure et le schéma de la base de données ont été fournis par l'équipe enseignante.

## 🛠️ Technologies Utilisées
* **Backend :** PHP (PDO)
* **Base de données :** MySQL
* **Frontend :** HTML, CSS, JQuery
* **Architecture :** Modèle relationnel avec clés étrangères

## ✨ Fonctionnalités Principales
* **Authentification sécurisée :** Système de connexion vérifiant l'existence et les accès de l'utilisateur.
* **Création de compte :** Page d'inscription permettant aux nouveaux utilisateurs de se créer un profil (courriel et mot de passe).
* **Messagerie intégrée :** Formulaire de contact (`contact.php`) permettant d'envoyer des messages directs.
* **Gestion complète des entreprises :** Ajout, modification, consultation et suppression.
* **Gestion des employés :** Administration des profils employés rattachés aux différentes entreprises.
* **Gestion des coordonnées :** Système avancé pour les types de contacts (téléphones, adresses physiques).
* **Sécurité des données :** Interface protégée utilisant des requêtes PDO préparées pour prévenir les injections SQL.
---

## 🚀 Guide d'Installation

Suivez ces étapes pour installer et exécuter ce projet sur votre machine locale.

### 1. Prérequis
Vous devez avoir un serveur web local d'installé (comme **XAMPP**, **WAMP**, ou **MAMP**) incluant PHP et MySQL.

### 2. Cloner le dépôt
Ouvrez votre terminal et clonez ce projet dans le dossier racine de votre serveur local (ex: `htdocs` pour XAMPP ou `www` pour WAMP)

### 3. Exécuter fichier SQL
Executez le fichier `SQLQueryCreationTables.sql` afin d'établir le corps et les règles de la base de données du projet.

### 4. Configurer les identifiants locaux
- Dupliquer `includes/config.exemple.php` et renommez-le `config.php`.

- Remplir ces nouveaux fichiers (`$host`, `$utilisateur`, `$mdp`) avec les accès de votre serveur web local.
(NB: Si vous changez le nom de votre base de données dans le SQL, assurez-vous de le changer aussi dans la variable `$db_nom`).

### 5. Première approche
- Ouvrir le projet dans un navigateur
- Créer un premier utilisateur dans la section d'inscription
- Valider dans la base de données (table user)
- Se connecter avec le courriel et le mot de passe saisi

## Remerciements
Un grand merci aux professeurs Mohammed Airouche et Souley Madougou pour leur enseignement, leur encadrement, ainsi que pour avoir fourni la structure de base de données utilisée dans ce projet.

## Auteur
Gabriel Andrés Medina Aguilar
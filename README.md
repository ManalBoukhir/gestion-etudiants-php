
# Gestion des étudiants

## Description
Application web de gestion des étudiants développée avec PHP et MySQL.
Elle permet de gérer les étudiants, les cours et les notes.

## Fonctionnalités
- Authentification des utilisateurs
- Gestion des étudiants : ajout, affichage, modification et suppression
- Gestion des cours : ajout, affichage, modification et suppression
- Gestion des notes : ajout, affichage, modification et suppression
- Tableau de bord

## Technologies utilisées
- PHP
- MySQL
- HTML
- CSS

## Installation

1. Cloner le projet :
   ```bash
   git clone https://github.com/ManalBoukhir/gestion-etudiants-php.git
   ```

2. Copier le dossier `gestion_etudiants` dans le dossier `htdocs` de XAMPP.

3. Importer le fichier `database.sql` dans MySQL.

4. Copier `config/database.example.php` et renommer la copie `database.php`.

5. Vérifier les paramètres de connexion à MySQL.

6. Démarrer Apache et MySQL depuis XAMPP.

7. Ouvrir dans le navigateur :
   http://localhost/gestion_etudiants/auth/login.php

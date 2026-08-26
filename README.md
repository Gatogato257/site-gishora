# Site Gishora

## Objectif
Ce projet est un site touristique dynamique pour promouvoir un lieu touristique. Il utilise PHP, MySQL et du HTML/CSS simple.

## Pré-requis
- XAMPP installé sur Windows
- Visual Studio Code
- Navigateur web

## Installation
1. Placer le dossier `site-gishora` dans `C:\xampp\htdocs\`.
2. Démarrer Apache et MySQL depuis le panneau de contrôle XAMPP.
3. Ouvrir phpMyAdmin via `http://localhost/phpmyadmin`.
4. Importer `install.sql` :
   - Cliquer sur la base de données `site_gishora` si elle existe sinon créer une nouvelle base.
   - Aller dans l'onglet `Importer`.
   - Choisir le fichier `install.sql` dans le dossier `site-gishora`.
   - Cliquer sur `Exécuter`.

## Structure des fichiers
- `config.php` : connexion à la base de données et gestion de session
- `header.php` : en-tête, menu de navigation et messages flash
- `footer.php` : pied de page
- `index.php` : page d'accueil et liste de contenus
- `page.php` : affichage d'une page avec ses commentaires
- `login.php` / `register.php` / `logout.php` : gestion des membres
- `style.css` : styles du site
- `install.sql` : script SQL d'installation

## Utilisation dans Visual Studio Code
1. Ouvrir le dossier `site-gishora` dans VS Code.
2. Modifier `config.php` si nécessaire :
   - `$host = '127.0.0.1';`
   - `$dbname = 'site_gishora';`
   - `$user = 'root';`
   - `$pass = ''`.
3. Lancer le site dans le navigateur :
   - `http://localhost/site-gishora/index.php`

## Ajouter du contenu
1. Se connecter à phpMyAdmin.
2. Aller à la table `pages`.
3. Cliquer sur `Insérer` et ajouter un nouveau titre, slug et contenu.

## Tester les commentaires
1. S'inscrire via `register.php`.
2. Se connecter via `login.php`.
3. Aller sur une page et poster un commentaire.

## Résumé des fonctionnalités
- En-tête et pied de page communs à toutes les pages
- Menu de navigation simple
- Pages de contenu dynamiques
- Commentaires visibles sous chaque page
- Seuls les membres connectés peuvent commenter

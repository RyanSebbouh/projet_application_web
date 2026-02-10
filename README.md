# Projet Blog Symfony

Ce projet est un blog realise avec Symfony. Il comprend une gestion d'articles, une authentification securisee et un espace d'administration.

## Installation

1. Cloner le projet ou decompresser l'archive dans votre dossier de travail.

2. Installer les dependances PHP :
Ouvrez un terminal dans le dossier du projet et lancez la commande suivante :
composer install

3. Configurer la base de donnees :
Ouvrez le fichier .env a la racine du projet.
Verifiez la ligne DATABASE_URL pour qu'elle corresponde a votre configuration MySQL (utilisateur root, mot de passe, etc.).

4. Creer la base de donnees et les tables :
Lancez les commandes suivantes dans le terminal :
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

5. Charger les fausses donnees (Fixtures) :
Cette etape est necessaire pour creer les comptes Administrateur et Utilisateur, ainsi que des articles de test.
php bin/console doctrine:fixtures:load
(Repondre yes a la demande de confirmation)

6. Lancer le serveur :
symfony server:start

## Identifiants de test

Les fixtures creent automatiquement deux utilisateurs pour tester le site.

1. Administrateur (Acces au Back-office /admin)
Email : admin@test.com
Mot de passe : 123456

2. Utilisateur classique
Email : user@test.com
Mot de passe : 123456

## Fonctionnalites

- Page d'accueil (/) : Liste de tous les articles publics.
- Securite : Inscription et Connexion.
- Espace Admin (/admin) : Tableau de bord pour gerer les articles (Editer et Supprimer).
- Voter : Un utilisateur ne peut modifier que ses propres articles.
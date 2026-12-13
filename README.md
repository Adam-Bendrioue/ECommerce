# ECommerce - Adam-Tech

## Présentation du projet

Ce projet est réalisé dans le cadre du module Programmation Full Stack.

Il s'agit d'un site e-commerce spécialisé dans la vente de produits
électroniques comme les smartphones, les ordinateurs portables
et les montres connectées.

L'objectif de ce projet est de mettre en pratique les notions
étudiées pendant le cours et les travaux pratiques de Laravel.

## Informations

- Réalisé par : Adam Bendrioue
- Encadré par : Pr. Mohamed Kouissi
- Établissement : Faculté Polydisciplinaire de Larache
- Année universitaire : 2026/2027

## Technologies utilisées

- Laravel
- PHP
- MySQL
- HTML / CSS
- JavaScript
- Blade
- Docker
- Laravel Sanctum
- Git et GitHub
- Postman

## Fonctionnalités

### Client

- Création d'un compte et connexion
- Consultation des produits
- Recherche et filtrage des produits
- Consultation des catégories
- Ajout des produits aux favoris
- Ajout des produits au panier
- Modification des quantités
- Suppression d'un produit du panier
- Validation d'une commande
- Consultation de l'historique des commandes

### Administrateur

- Consultation du tableau de bord
- Ajout, modification et suppression des produits
- Gestion des catégories
- Gestion des commandes
- Consultation des clients

## Base de données

La base de données utilisée est MySQL.

Les principaux modèles du projet sont :

- User
- Category
- Product
- Cart
- CartItem
- Order
- OrderItem

Les migrations permettent de créer les tables de la base de données.
Les seeders permettent d'ajouter des données pour tester l'application.

## Installation du projet

Il faut avoir PHP, Composer et Docker installés sur l'ordinateur.

### 1. Télécharger le projet

```bash
git clone https://github.com/Adam-Bendrioue/ECommerce.git
cd ECommerce
```

### 2. Créer le fichier .env

```powershell
Copy-Item .env.example .env
```

### 3. Installer les dépendances

```bash
composer install
```

### 4. Générer la clé de l'application

```bash
php artisan key:generate
```

### 5. Démarrer Docker

```bash
docker compose up -d
```

### 6. Créer et remplir la base de données

```bash
php artisan migrate --seed
```

### 7. Lancer le projet

```bash
php artisan serve
```

Le site sera accessible à l'adresse suivante :

http://127.0.0.1:8000

## Comptes de test

Administrateur :

- Email : admin@ecommerce.test

Client :

- Email : client@ecommerce.test

Mot de passe initial des comptes de test : ECommerce2026!

Ces comptes sont destinés uniquement aux tests en local.

## API REST

Le projet contient également une API REST sécurisée avec
Laravel Sanctum.

Les requêtes API peuvent être testées avec Postman.

## Sécurité

Pour la sécurité de l'application, j'ai utilisé :

- La validation des formulaires
- Le hachage des mots de passe
- La protection CSRF
- Les middlewares
- Les Gates et Policies
- L'authentification avec Laravel Sanctum

## Conclusion

Ce mini-projet m'a permis de mettre en pratique les connaissances
acquises dans le module Programmation Full Stack, notamment
l'architecture MVC, la gestion des bases de données, les relations
entre les modèles et la création d'une API REST avec Laravel.
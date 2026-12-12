# ECommerce — projet Laravel complet (sources)

Laravel 13, Blade, MySQL, Docker, Sanctum. Bannière Dark Technology validée : Stencil blanc, Arial Black, illustration de fond. Tous les fichiers applicatifs et le squelette de démarrage sont inclus. Les dépendances ne sont pas embarquées ; Composer les installe et crée le fichier composer.lock. Aucun Node.js ou build Vite n’est nécessaire pour ce front-end CSS/JS natif.

## Installation sur Windows (nouveau dossier)

1. Arrêter `php artisan serve` avec Ctrl+C. Fermer VS Code. Renommer l'ancien dossier `ecommerce` en `ecommerce_backup` (sans le supprimer). Extraire le ZIP dans `C:\Users\bendr\Herd` : le dossier `ecommerce` est déjà dans l'archive. Ouvrir ce nouveau dossier dans VS Code.
2. Démarrer Docker Desktop. Conserver le conteneur et volume MySQL d'origine. Ne jamais utiliser `docker compose down -v`.
3. Dans le terminal PowerShell du nouveau dossier, exécuter :

```powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
docker compose up -d
php artisan migrate
php artisan optimize:clear
php artisan serve
```

Si les paramètres MySQL de l'ancien `.env` sont différents, reprendre uniquement ses paramètres DB avant les commandes. Le fichier `.env.example` correspond à la configuration utilisée : MySQL 127.0.0.1:3307, shoppingDB, root/root. Une nouvelle clé APP_KEY invalide les anciennes sessions ; les mots de passe et données MySQL sont conservés. Si Docker utilise un projet ou volume différent, vérifier avant de continuer (ne pas supprimer les anciens volumes). Si MySQL démarre tout juste, attendre qu'il soit prêt avant de migrer.

Ouvrir http://127.0.0.1:8000. Si la base est nouvelle ou le catalogue vide, exécuter `php artisan db:seed` une seule fois, puis recharger. Le seeder n'efface pas le catalogue et complète les entrées manquantes. Comptes de démonstration créés uniquement en local/testing : admin@ecommerce.test et client@ecommerce.test, mot de passe initial ECommerce2026! ; si un compte existait son mot de passe peut être différent. Ces comptes ne doivent pas être utilisés en production.

## Photos

La bannière est incluse localement. Les photos de produits éventuellement téléchargées dans l'ancien projet ne sont pas accessibles ici ; le catalogue conserve ses sources Wikimedia, ses crédits et ses illustrations de secours. Pour les récupérer automatiquement : `powershell -ExecutionPolicy Bypass -File .\scripts\download-originals.ps1` (selon disponibilité des sources). Les anciennes images locales peuvent facultativement être récupérées depuis le dossier de sauvegarde.

## Fonctionnalités ajoutées

Navigation, recherche, filtres (marque/famille/catégorie/prix/tri/promotions), favoris par compte, notes et avis réservés aux achats confirmés/expédiés, prix de référence facultatif, suivi de stock facultatif, panier avec photos et quantités, détails et produits similaires, tableau de bord et clients, thème clair mémorisé, formulaires avec visibilité du mot de passe, notifications, footer et pages d’information.

- Les stocks existants sont NULL (non renseignés) ; une commande de démonstration est possible sans stock suivi. L’administrateur peut renseigner les quantités. Si suivies, elles sont contrôlées et décrémentées à la commande. En cas d’annulation, le réapprovisionnement reste une décision manuelle de l’administrateur (les anciennes commandes n’ont pas d’historique de réservation).
- Les promotions apparaissent uniquement si le prix de référence renseigné par l’administrateur dépasse le prix de vente. Les notes sont issues des avis réels.
- Aucun paiement ni service de livraison réel ; les montants du tableau de bord sont des commandes confirmées/expédiées, pas des encaissements.
- Les photos existantes ne sont pas remplacées. En leur absence, le mécanisme précédent tente les sources Wikimedia et utilise une illustration de secours si nécessaire.
- Le contact est informatif : aucune adresse ou messagerie fictive.
- Les routes API et Sanctum existantes sont conservées. Les fonctionnalités favoris/avis sont Web uniquement.
- Ne jamais publier `.env`, clés ou jetons ; vérifier `.gitignore` avant publication.

## Vérifications locales

`php artisan route:list` puis `php artisan view:cache`. Pour les tests, vérifier que PHP dispose de pdo_sqlite, puis `php artisan config:clear` et `php artisan test --configuration=phpunit.xml`. La configuration impose SQLite en mémoire ; ne jamais exécuter les tests sur shoppingDB. PHP 8.3 ou supérieur, Composer et extensions Laravel/PDO MySQL sont requis ; PHPUnit 12 nécessite PHP 8.3 ou supérieur.

Vérifications de préparation : syntaxe PHP et cohérence des chemins, intégrité de l'archive. L'exécution Laravel/MySQL et les tests ne sont pas exécutés dans l'environnement de préparation (Composer et les dépendances ne sont pas disponibles). Ne jamais exécuter migrate:fresh, db:wipe ni docker compose down -v sur la base existante.

## Architecture et API

Modèles principaux : User, Category, Product, Cart, CartItem, Order, OrderItem. Modèle additionnel Review et relation favoris. Contrôleurs MVC, Blade, Eloquent, politiques ProductPolicy, Gate access-admin, sessions et CSRF. Les API existantes utilisent Sanctum : POST /api/register, /api/login ; puis Bearer token pour /api/products, /api/categories, /api/cart, /api/orders, /api/user et /api/logout. Utiliser les identifiants de votre propre compte local. Ne pas publier de jeton.

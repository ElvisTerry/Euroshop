<h1 align="center">🛍️ EuroShop</h1>

<p align="center">
  <strong>Plateforme de commerce électronique développée en PHP et MySQL</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.0%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.0+">
  <img src="https://img.shields.io/badge/MySQL-5.7%2B-4479A1?logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Architecture-MVC-blue" alt="MVC">
  <img src="https://img.shields.io/badge/D%C3%A9ploiement-InfinityFree-orange" alt="InfinityFree">
</p>

EuroShop est une application web de commerce électronique développée en **PHP** et **MySQL**. Elle permet aux clients de consulter un catalogue de produits, de gérer leur panier, de passer des commandes et de suivre leurs achats.

La plateforme dispose également d'un espace d'administration permettant de gérer les produits, les catégories, les clients, les commandes, les promotions et les différentes activités de la boutique.

Le projet a été déployé en ligne avec **InfinityFree**.

---

## 📑 Table des matières

- [Présentation](#-présentation)
- [Objectifs du projet](#-objectifs-du-projet)
- [Fonctionnalités](#-fonctionnalités)
- [Architecture du projet](#️-architecture-du-projet)
- [Technologies utilisées](#️-technologies-utilisées)
- [Base de données](#️-base-de-données)
- [Installation et configuration](#️-installation-et-configuration)
- [Sécurité](#-sécurité)
- [Tests](#-tests)
- [Déploiement](#-déploiement)
- [Perspectives d'amélioration](#-perspectives-damélioration)
- [Auteur](#-auteur)
- [Contribution](#-contribution)
- [Licence](#-licence)

---

## 📸 Présentation

EuroShop a pour objectif de proposer une solution complète de vente en ligne, avec une interface destinée aux clients et un espace de gestion réservé aux administrateurs.

Les principales fonctionnalités sont organisées autour de deux espaces :

- **Espace client** : consultation des produits, authentification, panier, commandes et fonctionnalités commerciales.
- **Espace administrateur** : gestion du catalogue, des commandes, des utilisateurs, des promotions et suivi de l'activité commerciale.

---

## 🎯 Objectifs du projet

- Développer une plateforme de commerce électronique fonctionnelle.
- Faciliter l'achat et la vente de produits en ligne.
- Permettre aux clients de gérer leurs comptes et leurs commandes.
- Automatiser la gestion des paniers et des commandes.
- Mettre à disposition un espace d'administration complet.
- Assurer la gestion des produits, des catégories et des stocks.
- Intégrer des fonctionnalités promotionnelles.
- Mettre en pratique les concepts de développement web Backend et Frontend.
- Déployer une application PHP sur un hébergement web accessible sur Internet.

---

## ✨ Fonctionnalités

### 1. Espace client

#### 🏠 Boutique et catalogue

- Page d'accueil présentant les produits.
- Affichage dynamique du catalogue.
- Organisation des produits par catégories.
- Consultation des détails des produits.
- Affichage des prix et des descriptions.
- Affichage des promotions.
- Mise en avant des ventes flash.

#### 🔎 Recherche

- Recherche de produits.
- Suggestions de recherche avec autocomplétion.
- Filtrage des produits par catégorie.
- Navigation dans le catalogue.

#### 👤 Gestion des comptes

- Inscription des utilisateurs.
- Connexion et déconnexion.
- Gestion des informations personnelles.
- Vérification des adresses électroniques.
- Récupération du mot de passe.
- Réinitialisation du mot de passe.

#### 🛒 Gestion du panier

- Ajout de produits au panier.
- Modification des quantités.
- Suppression d'articles.
- Calcul automatique du montant total.
- Gestion du panier des visiteurs.
- Fusion du panier invité avec celui du client après connexion.

#### 📦 Gestion des commandes

- Passage de commandes.
- Gestion des adresses de livraison.
- Application de codes promotionnels.
- Calcul des remises et des frais de livraison.
- Consultation de l'historique des commandes.
- Consultation des détails d'une commande.
- Annulation d'une commande lorsque son statut le permet.

#### 💳 Modes de paiement

Trois modes de paiement sont prévus :

- Paiement à la livraison.
- Mobile Money.
- Carte bancaire.

> **Remarque :** les paiements Mobile Money et par carte bancaire sont **simulés** dans cette version. Ils ne sont pas encore connectés à des passerelles de paiement réelles.

#### ⭐ Autres fonctionnalités

- Liste de souhaits (Wishlist).
- Publication d'avis sur les produits.
- Abonnement à la newsletter.
- Formulaire de contact.
- Consultation des pages informatives.

---

### 2. Espace administrateur

L'espace administrateur permet de contrôler les différentes activités de la boutique.

#### 📊 Tableau de bord

- Chiffre d'affaires.
- Nombre total de commandes.
- Nombre de clients.
- Nombre de produits.
- Évolution des revenus sur les 30 derniers jours.
- Panier moyen.
- Produits les plus vendus.
- Commandes récentes.
- Alertes de stocks faibles.
- Répartition des commandes par statut.

#### 📦 Gestion des produits

- Ajout de produits.
- Modification des produits.
- Suppression de produits.
- Gestion des prix et des promotions.
- Gestion des stocks.
- Activation et désactivation des produits.
- Ajout de plusieurs images par produit.
- Définition de l'image principale.
- Suppression des images.
- Modification rapide des informations.
- Opérations groupées.
- Recherche et filtrage.
- Exportation des données.

#### 🗂️ Gestion des catégories

- Création de catégories.
- Modification des catégories.
- Suppression des catégories.
- Organisation du catalogue.

#### 🛍️ Gestion des commandes

- Consultation des commandes.
- Recherche de commandes.
- Filtrage par période.
- Filtrage par statut.
- Consultation des détails.
- Modification du statut des commandes.
- Génération de factures imprimables.
- Exportation des commandes.

#### 👥 Gestion des utilisateurs

- Consultation des clients.
- Consultation des informations détaillées.
- Gestion des rôles utilisateurs.

#### 🎟️ Gestion des promotions

- Création de coupons.
- Modification des coupons.
- Activation et désactivation.
- Suppression des coupons.
- Gestion des réductions.
- Configuration des ventes flash.

#### ⭐ Gestion des avis

- Consultation des avis clients.
- Approbation des avis.
- Rejet des avis.

#### 📧 Gestion de la newsletter et des emails

- Consultation des abonnés.
- Exportation des abonnés.
- Suppression des abonnements.
- Consultation du journal des emails.
- Affichage des détails des emails.
- Suivi des statuts d'envoi.

#### 📝 Gestion du contenu

- Création de pages.
- Modification des pages.
- Suppression des pages.
- Gestion des messages envoyés depuis le formulaire de contact.

#### ⚙️ Paramètres

- Accès à l'interface de gestion des paramètres de la boutique.

---

## 🏗️ Architecture du projet

EuroShop utilise une architecture **MVC** (Model - View - Controller) afin de séparer les responsabilités et de faciliter la maintenance du code.

| Couche | Rôle |
|---|---|
| **Model** (Modèle) | Assure les interactions avec la base de données : récupération, insertion, modification et suppression des données. |
| **View** (Vue) | Représente l'interface visible par les utilisateurs : affichage des produits, des formulaires, des commandes et des tableaux de bord. |
| **Controller** (Contrôleur) | Reçoit les requêtes, traite les données, appelle les modèles nécessaires et transmet les résultats aux vues. |

### Arborescence

```text
EuroShop/
│
├── app/
│   ├── Config/
│   │   └── Database.php
│   │
│   ├── Controllers/
│   │   ├── AccountController.php
│   │   ├── AddressController.php
│   │   ├── AdminController.php
│   │   ├── AuthController.php
│   │   ├── CartController.php
│   │   ├── CategoryController.php
│   │   ├── ContactController.php
│   │   ├── CouponController.php
│   │   ├── EmailVerificationController.php
│   │   ├── HomeController.php
│   │   ├── NewsletterController.php
│   │   ├── OrderController.php
│   │   ├── PageController.php
│   │   ├── PasswordController.php
│   │   ├── ProductController.php
│   │   ├── ReviewController.php
│   │   ├── SearchController.php
│   │   └── WishlistController.php
│   │
│   ├── Core/
│   │   ├── Controller.php
│   │   ├── Csrf.php
│   │   ├── ErrorHandler.php
│   │   ├── helpers.php
│   │   ├── Logger.php
│   │   ├── Mailer.php
│   │   ├── Model.php
│   │   ├── Paginator.php
│   │   ├── Router.php
│   │   ├── Session.php
│   │   ├── SmtpClient.php
│   │   └── Validator.php
│   │
│   └── Models/
│       ├── Address.php
│       ├── Cart.php
│       ├── Category.php
│       ├── Contact.php
│       ├── Coupon.php
│       ├── EmailLog.php
│       ├── Newsletter.php
│       ├── Order.php
│       ├── OrderItem.php
│       ├── Page.php
│       ├── Product.php
│       ├── Review.php
│       ├── Setting.php
│       ├── User.php
│       ├── UserToken.php
│       └── Wishlist.php
│
├── public/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── main.js
│   ├── uploads/
│   │   └── products/
│   ├── .htaccess
│   ├── index.php
│   └── robots.txt
│
├── views/
│   ├── account/
│   ├── admin/
│   ├── auth/
│   ├── cart/
│   ├── checkout/
│   ├── errors/
│   ├── layouts/
│   ├── orders/
│   ├── products/
│   ├── wishlist/
│   ├── contact.php
│   ├── home.php
│   └── page.php
│
├── storage/
│   ├── logs/
│   └── mails/
│
├── tests/
│   ├── HelpersTest.php
│   ├── PaginatorTest.php
│   ├── ValidatorTest.php
│   └── run.php
│
├── config.php
├── config.local.example.php
├── .htaccess
└── README.md
```

Cette arborescence présente les principaux fichiers et répertoires de l'application.

---

## 🛠️ Technologies utilisées

| Technologie | Rôle |
|---|---|
| PHP 8.0+ | Développement Backend |
| MySQL | Gestion de la base de données |
| PDO | Connexion à la base de données |
| HTML5 | Structure des pages |
| CSS3 | Mise en forme et design |
| JavaScript | Interactivité |
| Apache | Serveur web |
| SMTP | Gestion des emails |
| Git | Gestion des versions |
| GitHub | Hébergement du code source |
| InfinityFree | Hébergement de l'application |

---

## 🗄️ Base de données

EuroShop utilise une base de données **MySQL** pour stocker les informations relatives aux utilisateurs, aux produits, aux commandes et aux différentes opérations de la boutique.

La connexion à la base de données est assurée par **PDO**, à travers le fichier `app/Config/Database.php`.

### Principales tables

| Table | Description |
|---|---|
| `users` | Comptes utilisateurs et administrateurs |
| `products` | Produits disponibles |
| `categories` | Catégories de produits |
| `product_images` | Images des produits |
| `carts` | Paniers |
| `cart_items` | Articles des paniers |
| `orders` | Commandes |
| `order_items` | Articles des commandes |
| `addresses` | Adresses de livraison |
| `coupons` | Codes promotionnels |
| `wishlists` | Listes de souhaits |
| `reviews` | Avis clients |
| `user_tokens` | Jetons de vérification et de réinitialisation |
| `newsletter_subscribers` | Abonnés à la newsletter |
| `contact_messages` | Messages de contact |
| `email_logs` | Historique des emails |
| `pages` | Pages administrables |
| `settings` | Paramètres de la boutique |

> **⚠️ Important :** le fichier SQL d'initialisation de la base de données doit être ajouté au dépôt pour permettre aux autres développeurs d'installer le projet facilement. Il doit être débarrassé de toute donnée personnelle ou confidentielle.

---

## ⚙️ Installation et configuration

### Prérequis

Avant d'installer EuroShop, il faut disposer de :

- PHP 8.0 ou supérieur.
- MySQL 5.7+ ou MariaDB compatible.
- Apache avec `mod_rewrite`.
- Extension PHP PDO MySQL.
- Extension PHP MBString.
- Un navigateur web moderne.

### 1. Cloner le dépôt

```bash
git clone https://github.com/VOTRE-USERNAME/EuroShop.git
```

Accéder au dossier :

```bash
cd EuroShop
```

### 2. Créer la base de données

Dans MySQL, exécuter :

```sql
CREATE DATABASE euroshop
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Importer ensuite le fichier SQL fourni dans le projet.

### 3. Configurer la connexion à la base de données

Modifier la configuration de la base de données avec les informations de votre environnement :

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'euroshop');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
```

Adapter les paramètres en fonction de votre serveur.

> **🔒 Ne jamais publier de véritables identifiants dans un dépôt public.**

### 4. Configurer les emails

EuroShop dispose d'un système de gestion des emails avec deux modes :

- `log` : enregistrement des emails dans les journaux.
- `smtp` : envoi des emails via un serveur SMTP.

Le fichier `config.local.example.php` fournit un exemple de configuration locale.

Pour activer l'envoi réel, renseigner les paramètres SMTP appropriés.

### 5. Configurer Apache

- Le fichier `.htaccess` situé à la racine permet de rediriger les requêtes vers le répertoire `public/`.
- Le fichier `public/.htaccess` redirige les requêtes vers `public/index.php`, qui constitue le point d'entrée de l'application.
- Le serveur Apache doit autoriser les règles de réécriture.

### 6. Exécuter les tests

Depuis la racine du projet :

```bash
php tests/run.php
```

---

## 🔐 Sécurité

Plusieurs mécanismes de sécurité sont intégrés au projet :

- Utilisation de PDO et des requêtes préparées.
- Hachage des mots de passe.
- Protection CSRF des formulaires concernés.
- Régénération de l'identifiant de session après authentification.
- Vérification des rôles et des autorisations.
- Vérification de la propriété des commandes et des adresses.
- Validation des données reçues.
- Recalcul des prix et des totaux côté serveur.
- Vérification des stocks avant la création d'une commande.
- Gestion centralisée des erreurs.
- Protection des fichiers sensibles.

### Recommandations avant publication

**Ne jamais ajouter au dépôt public :**

- Les mots de passe de la base de données.
- Les identifiants SMTP.
- Les fichiers de configuration privée.
- Les journaux contenant des informations personnelles.
- Les emails générés pendant les tests.
- Les données personnelles des clients.
- Les sauvegardes privées de la base de données.

---

## 🧪 Tests

Le projet contient des tests automatisés portant notamment sur :

- Les fonctions utilitaires.
- La validation des données.
- La pagination.

Pour les lancer :

```bash
php tests/run.php
```

---

## 🌐 Déploiement

EuroShop est actuellement déployé sur **InfinityFree**.

Le déploiement comprend :

1. Le transfert des fichiers sur l'hébergement.
2. La configuration de la base de données MySQL.
3. La configuration des paramètres de connexion.
4. La configuration du domaine.
5. La mise en place des règles de réécriture Apache.
6. La configuration des répertoires de stockage et d'images.

Le code source est hébergé sur GitHub pour faciliter son partage, sa consultation et son évolution.

> **À noter :** GitHub héberge le code source, tandis qu'InfinityFree assure l'hébergement de l'application PHP.

---

## 🚀 Perspectives d'amélioration

Plusieurs évolutions peuvent être envisagées :

- Intégration d'une véritable passerelle de paiement Mobile Money.
- Intégration d'un système de paiement par carte bancaire.
- Notifications automatiques concernant les commandes.
- Amélioration du suivi des livraisons.
- Développement d'une API REST.
- Amélioration du référencement naturel (SEO).
- Renforcement de la sécurité.
- Extension des tests automatisés.
- Ajout de statistiques commerciales avancées.
- Optimisation des performances.

---

## 👨‍💻 Auteur

- **Projet :** EuroShop
- **Domaine :** Développement web / Commerce électronique
- **Technologies principales :** PHP, MySQL, HTML5, CSS3 et JavaScript

Ce projet a été réalisé dans le but de mettre en pratique les connaissances en programmation Backend, développement Frontend, gestion des bases de données et déploiement d'applications web.

---

## 🤝 Contribution

Les contributions et suggestions d'amélioration sont les bienvenues.

Pour contribuer :

1. Forker le dépôt.
2. Créer une branche pour votre fonctionnalité.
3. Effectuer les modifications.
4. Tester les changements.
5. Soumettre une Pull Request.

---

## 📄 Licence

Les conditions de réutilisation, de modification et de distribution de ce projet restent à définir par son auteur.

---

<p align="center">
  <strong>EuroShop — Simplifier l'expérience du commerce électronique.</strong>
</p>


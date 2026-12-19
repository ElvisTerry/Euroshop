🛍️ EuroShop — Plateforme E-commerce

<p align="center">Une plateforme moderne de commerce électronique développée en PHP et MySQL.

Acheter facilement, vendre intelligemment, administrer efficacement.

</p>---

📌 1. Présentation du projet

EuroShop est une application web de commerce électronique conçue pour faciliter la vente et l'achat de produits en ligne.

Le projet consiste à mettre à la disposition des clients une boutique en ligne intuitive, leur permettant de découvrir des produits, de consulter leurs caractéristiques, de les ajouter à un panier et de passer des commandes.

Il intègre également un espace d'administration permettant au gestionnaire de la boutique de contrôler l'ensemble des activités commerciales depuis une interface centralisée.

EuroShop a été développé en PHP natif avec une architecture MVC, associé à une base de données MySQL pour la gestion et la persistance des informations.

L'application a été déployée sur Internet avec InfinityFree, afin de rendre la plateforme accessible en ligne.

🎯 Objectifs du projet

Les principaux objectifs d'EuroShop sont :

- Mettre en place une boutique électronique accessible depuis un navigateur web.
- Faciliter la consultation et la recherche de produits.
- Permettre aux utilisateurs de créer un compte et de gérer leurs informations personnelles.
- Automatiser le processus de gestion des paniers et des commandes.
- Offrir plusieurs fonctionnalités commerciales : promotions, coupons, ventes flash et avis clients.
- Centraliser la gestion des produits, des clients et des commandes dans un espace d'administration.
- Assurer une gestion cohérente des stocks et des transactions commerciales.
- Proposer une interface d'administration permettant de suivre les performances de la boutique.

---

✨ 2. Fonctionnalités principales

EuroShop est organisé autour de deux grands espaces : la boutique destinée aux clients et l'espace d'administration réservé aux gestionnaires.

🛒 A. Boutique en ligne (Frontend)

La partie publique de l'application permet aux visiteurs de découvrir les produits disponibles et d'effectuer leurs achats.

1. Accueil et catalogue

- Page d'accueil présentant la boutique et ses produits.
- Affichage dynamique des produits disponibles.
- Organisation des produits par catégories.
- Consultation des détails de chaque produit.
- Affichage des images, descriptions et prix.
- Mise en évidence des promotions et des réductions.
- Affichage des ventes flash.

2. Recherche et navigation

- Recherche de produits.
- Suggestions de recherche avec autocomplétion.
- Filtrage des produits par catégorie.
- Navigation entre les différentes pages du catalogue.

3. Gestion des comptes utilisateurs

- Création d'un compte client.
- Connexion et déconnexion.
- Gestion des informations personnelles.
- Vérification de l'adresse électronique.
- Fonctionnalité de récupération du mot de passe.
- Réinitialisation sécurisée du mot de passe.

4. Gestion du panier

- Ajout de produits au panier.
- Modification des quantités.
- Suppression d'articles.
- Consultation du récapitulatif du panier.
- Mise à jour du montant total.
- Gestion du panier des visiteurs non connectés.
- Fusion du panier invité avec le panier du client après connexion.

5. Gestion des commandes

- Passage à la commande après authentification.
- Saisie ou sélection d'une adresse de livraison.
- Enregistrement des adresses de livraison.
- Application de coupons de réduction.
- Calcul des frais de livraison et des remises.
- Récapitulatif de la commande.
- Consultation de l'historique des commandes.
- Consultation des détails d'une commande.
- Possibilité d'annuler une commande lorsque son état le permet.

6. Modes de paiement

L'application prévoit trois modes de paiement :

- Paiement à la livraison.
- Mobile Money.
- Carte bancaire.

Important : les paiements Mobile Money et par carte bancaire sont actuellement simulés dans le code. Ils génèrent des références de transaction, mais ne sont pas connectés à une passerelle de paiement réelle.

7. Autres fonctionnalités

- Liste de souhaits (Wishlist).
- Publication d'avis sur les produits.
- Gestion des abonnements à la newsletter.
- Formulaire de contact.
- Consultation des pages informatives de la boutique.

---

👨‍💼 B. Espace d'administration (Backend)

EuroShop possède un espace d'administration destiné à la gestion complète de la boutique.

L'accès à cet espace est réservé aux utilisateurs disposant du rôle administrateur.

1. Tableau de bord

Le tableau de bord fournit une vue synthétique de l'activité commerciale :

- Chiffre d'affaires.
- Nombre total de commandes.
- Nombre de clients.
- Nombre de produits.
- Chiffre d'affaires des 30 derniers jours.
- Évolution des revenus.
- Panier moyen.
- Évolution des ventes.
- Produits les plus vendus.
- Commandes récentes.
- Alertes concernant les stocks faibles.
- Répartition des commandes par statut.

2. Gestion des produits

- Ajout de nouveaux produits.
- Modification des informations d'un produit.
- Suppression de produits.
- Gestion des prix et des anciens prix.
- Gestion des quantités en stock.
- Activation et désactivation des produits.
- Ajout de plusieurs images par produit.
- Définition de l'image principale.
- Suppression des images.
- Modification rapide de certaines informations.
- Opérations groupées sur les produits.
- Exportation de données relatives aux produits.
- Filtrage et recherche dans le catalogue administratif.

3. Gestion des catégories

- Création de catégories.
- Modification des catégories.
- Suppression des catégories.
- Organisation du catalogue.

4. Gestion des commandes

- Consultation de toutes les commandes.
- Filtrage par statut.
- Recherche de commandes.
- Filtrage par période.
- Consultation des détails d'une commande.
- Modification du statut des commandes.
- Génération de factures imprimables.
- Exportation des commandes.

5. Gestion des clients

- Consultation de la liste des clients.
- Consultation des informations détaillées d'un client.
- Gestion des rôles utilisateurs.

6. Gestion des coupons

- Création de codes promotionnels.
- Modification des coupons.
- Activation et désactivation.
- Suppression des coupons.
- Gestion des réductions.

7. Gestion des ventes flash

- Configuration des ventes flash.
- Gestion des promotions temporaires.

8. Gestion des avis clients

- Consultation des avis publiés.
- Approbation des avis.
- Rejet des avis.

9. Gestion de la newsletter

- Consultation des abonnés.
- Exportation de la liste des abonnés.
- Suppression des abonnements.

10. Gestion des pages et du contenu

- Création de pages.
- Modification des pages existantes.
- Suppression de pages.
- Gestion du contenu informatif de la boutique.

11. Gestion des messages

- Consultation des messages envoyés depuis le formulaire de contact.
- Consultation du contenu des messages.
- Suppression des messages.

12. Gestion des emails

- Consultation du journal des emails.
- Affichage des détails des emails.
- Suivi des statuts d'envoi.

13. Paramètres

- Accès à l'interface de gestion des paramètres de la boutique.

---

🏗️ 3. Architecture technique du projet

EuroShop repose sur une architecture MVC (Model - View - Controller).

Cette architecture permet de séparer les différentes responsabilités de l'application et de faciliter sa maintenance.

Fonctionnement de l'architecture MVC

Model (Modèle)

Les modèles assurent les interactions avec la base de données.

Ils permettent notamment :

- La récupération des données.
- L'insertion de nouvelles données.
- La modification des enregistrements.
- La suppression des données.
- L'exécution des opérations métier.

View (Vue)

Les vues représentent la partie visible de l'application.

Elles sont responsables de :

- L'affichage des produits.
- La présentation des formulaires.
- L'affichage des informations clients.
- La présentation des commandes.
- L'affichage des tableaux de bord.

Controller (Contrôleur)

Les contrôleurs assurent la liaison entre les modèles et les vues.

Ils permettent :

- De recevoir les requêtes des utilisateurs.
- De traiter les données reçues.
- De vérifier les informations.
- D'appeler les modèles nécessaires.
- De transmettre les résultats aux vues.

Organisation des fichiers

Voici l'organisation générale du projet :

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
│   │
│   ├── js/
│   │   └── main.js
│   │
│   ├── uploads/
│   │   └── products/
│   │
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

Remarque : cette arborescence présente les principaux éléments du projet. Les fichiers de configuration et les fichiers sensibles doivent être adaptés avant publication.

---

🛠️ 4. Technologies utilisées

Technologie| Utilisation
PHP 8.0+| Logique métier et développement Backend
MySQL| Gestion de la base de données
PDO| Connexion et interaction avec MySQL
HTML5| Structure des pages web
CSS3| Mise en forme et design
JavaScript| Interactivité côté client
Apache| Serveur web et réécriture des URL
SMTP| Gestion des envois d'emails
InfinityFree| Hébergement et déploiement en ligne
Git| Gestion des versions
GitHub| Hébergement du code source

---

🗄️ 5. Base de données

EuroShop utilise MySQL pour stocker les informations nécessaires au fonctionnement de la plateforme.

La connexion à la base de données est assurée par PDO, à travers la classe :

"app/Config/Database.php"

Les principales tables utilisées par l'application sont :

Table| Rôle
users| Comptes utilisateurs et administrateurs
products| Informations sur les produits
categories| Catégories de produits
product_images| Images des produits
carts| Paniers des utilisateurs
cart_items| Articles contenus dans les paniers
orders| Commandes
order_items| Articles associés aux commandes
addresses| Adresses de livraison
coupons| Codes promotionnels
wishlists| Listes de souhaits
reviews| Avis des clients
user_tokens| Jetons de vérification et de réinitialisation
newsletter_subscribers| Abonnés à la newsletter
contact_messages| Messages des visiteurs
email_logs| Historique des emails
pages| Pages administrables
settings| Paramètres de la boutique

Les relations entre ces différentes tables permettent de conserver la cohérence des informations entre les clients, les produits, les paniers et les commandes.

Important : le fichier SQL de création de la base de données n'est pas inclus dans cette version de l'archive. Il faudra exporter le schéma de la base MySQL utilisée par la version déployée pour permettre une installation complète sur un autre environnement.

---

⚙️ 6. Installation et configuration

Pour exécuter EuroShop sur une machine locale, les éléments suivants sont nécessaires :

- PHP 8.0 ou une version supérieure.
- MySQL 5.7+ ou MariaDB compatible.
- Apache avec le module "mod_rewrite".
- Les extensions PHP PDO MySQL et MBString.
- Un navigateur web moderne.

Étape 1 : Récupérer le projet

Cloner le dépôt :

git clone https://github.com/VOTRE-USERNAME/EuroShop.git

Accéder au répertoire :

cd EuroShop

Étape 2 : Préparer la base de données

Créer une base de données MySQL :

CREATE DATABASE euroshop
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

Importer ensuite le fichier SQL contenant la structure et, si nécessaire, les données initiales de la base.

Étape 3 : Configurer la connexion à MySQL

Ouvrir le fichier "config.php" et renseigner les paramètres de connexion :

define('DB_HOST', 'localhost');
define('DB_NAME', 'euroshop');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

Adapter ces valeurs selon la configuration de votre serveur.

Ne jamais publier de véritables identifiants de connexion dans un dépôt public.

Étape 4 : Configurer les emails

Le projet dispose d'un système de gestion des emails avec deux modes :

- "log" : simulation des envois et journalisation.
- "smtp" : envoi réel à travers un serveur SMTP.

Un fichier d'exemple est fourni :

"config.local.example.php"

Il permet de préparer la configuration SMTP, notamment avec Gmail ou un serveur de messagerie compatible.

Pour utiliser un service SMTP réel, configurer correctement les identifiants et les paramètres de connexion.

Étape 5 : Configurer le serveur web

Le fichier ".htaccess" situé à la racine redirige les requêtes vers le répertoire "public/".

Le fichier "public/.htaccess" redirige ensuite les requêtes vers "public/index.php", qui constitue le point d'entrée unique de l'application.

Il est donc nécessaire d'utiliser un serveur Apache autorisant les règles de réécriture.

Étape 6 : Lancer l'application

Avec un environnement local PHP, configurer le serveur web pour que le répertoire du projet soit accessible.

Vérifier également que les dossiers de stockage et de téléversement disposent des permissions nécessaires.

---

🔐 7. Sécurité et bonnes pratiques

Plusieurs mécanismes de sécurité sont intégrés au projet :

- Utilisation de PDO et des requêtes préparées pour les interactions avec la base de données.
- Hachage et vérification des mots de passe.
- Protection CSRF des formulaires concernés.
- Régénération de l'identifiant de session après authentification.
- Vérification des rôles pour protéger l'espace administrateur.
- Vérification de la propriété des commandes et des adresses.
- Validation des données reçues.
- Vérification de la disponibilité des produits et des stocks avant la création d'une commande.
- Recalcul des prix et des totaux côté serveur.
- Gestion centralisée des erreurs.
- Journalisation des erreurs sans exposer les détails techniques aux visiteurs en production.
- Protection des répertoires et fichiers sensibles par des règles ".htaccess".

⚠️ Avant de publier sur GitHub

Il est indispensable de vérifier que le dépôt ne contient aucun élément confidentiel.

Ne pas publier :

- Les identifiants de la base de données.
- Les mots de passe SMTP.
- Les fichiers "config.local.php".
- Les journaux contenant des informations personnelles.
- Les fichiers d'emails générés pendant les tests.
- Les données personnelles des clients.
- Les sauvegardes privées de la base de données.

---

🧪 8. Tests

Le projet contient des tests automatisés simples permettant de vérifier certaines fonctionnalités indépendamment de la base de données.

Les tests couvrent notamment :

- La validation des données.
- La pagination.
- Les fonctions utilitaires.

Pour exécuter les tests depuis la racine du projet :

php tests/run.php

Le résultat indique le nombre de tests réussis et ceux ayant échoué.

---

🌍 9. Déploiement

EuroShop a été déployé sur InfinityFree, un service d'hébergement web permettant de rendre l'application accessible sur Internet.

Le déploiement comprend notamment :

- Le transfert des fichiers de l'application sur le serveur.
- La configuration de la base de données MySQL.
- La configuration des paramètres de connexion.
- La configuration du domaine.
- La mise en place des règles de réécriture Apache.
- La configuration des répertoires d'images et de stockage.

GitHub est utilisé pour héberger et versionner le code source du projet.

À noter : GitHub sert ici à la gestion et au partage du code source. L'application PHP continue de fonctionner sur son hébergement web InfinityFree ; GitHub ne remplace pas cet hébergement.

---

🚀 10. Améliorations futures

Plusieurs évolutions peuvent être envisagées pour enrichir EuroShop :

- Intégration d'une véritable passerelle de paiement Mobile Money.
- Intégration d'un système de paiement par carte bancaire sécurisé.
- Mise en place de notifications automatiques sur les commandes.
- Amélioration du suivi des livraisons.
- Développement d'une API REST pour faciliter l'intégration avec des applications mobiles.
- Amélioration du référencement naturel (SEO).
- Renforcement des mécanismes de sécurité.
- Mise en place de tests automatisés plus complets.
- Ajout de statistiques commerciales avancées.
- Optimisation des performances et de l'expérience utilisateur.

---

👨‍💻 11. Auteur et contribution

Projet : EuroShop

Développement d'une plateforme e-commerce avec PHP et MySQL.

Ce projet a été réalisé dans le but de mettre en pratique les connaissances en développement web, en gestion des bases de données, en programmation Backend et en déploiement d'applications web.

Les contributions, suggestions et propositions d'amélioration sont les bienvenues.

Pour contribuer :

1. Forker le dépôt.
2. Créer une branche pour votre fonctionnalité.
3. Effectuer vos modifications.
4. Tester les changements.
5. Soumettre une Pull Request.

---

📄 12. Licence

Ce projet est partagé à des fins de présentation, d'apprentissage et de démonstration technique.

Les conditions de réutilisation, de modification et de distribution sont à définir par l'auteur dans le cadre d'une licence appropriée.

---

<p align="center">EuroShop — Une expérience de commerce électronique pensée pour simplifier les achats en ligne.

🛍️ PHP | MySQL | HTML | CSS | JavaScript

</p>

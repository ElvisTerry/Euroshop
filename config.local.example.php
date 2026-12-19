<?php
// =====================================================
// Copiez ce fichier en "config.local.php" (même dossier que config.php) puis adaptez-le.
// Ne partagez JAMAIS config.local.php (il contient vos identifiants).
// =====================================================

// --- Option A : Laragon + Mailpit (test local, aucun email réel envoyé) ---
define('MAIL_DRIVER', 'smtp');
define('MAIL_HOST', '127.0.0.1');
define('MAIL_PORT', 1025);
define('MAIL_ENCRYPTION', '');
define('MAIL_USERNAME', '');
define('MAIL_PASSWORD', '');
define('MAIL_FROM_ADDRESS', 'no-reply@euroshop.local');
define('MAIL_FROM_NAME', 'EuroShop');

// --- Option B : Gmail (activer la validation en 2 étapes, créer un « mot de passe d'application ») ---
// define('MAIL_DRIVER', 'smtp');
// define('MAIL_HOST', 'smtp.gmail.com');
// define('MAIL_PORT', 587);
// define('MAIL_ENCRYPTION', 'tls');
// define('MAIL_USERNAME', 'votre.adresse@gmail.com');
// define('MAIL_PASSWORD', 'mot-de-passe-application');
// define('MAIL_FROM_ADDRESS', 'votre.adresse@gmail.com');   // doit correspondre au compte
// define('MAIL_FROM_NAME', 'EuroShop');

// Exiger un email confirmé avant de commander
// define('REQUIRE_EMAIL_VERIFICATION', true);

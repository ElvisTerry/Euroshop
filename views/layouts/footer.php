
</main>

<section class="newsletter-section">
    <div class="container">
        <div class="newsletter-inner">
            <div class="newsletter-text">
                <h2>Ne manquez rien</h2>
                <p>Recevez nos nouveautés et offres exclusives directement dans votre boîte mail.</p>
            </div>
            <form method="POST" action="<?= BASE_URL ?>/newsletter" class="newsletter-form">
                <input type="email" name="email" placeholder="votre@email.com" required>
                <button type="submit" class="btn btn-primary">S'inscrire</button>
            </form>
        </div>
    </div>
</section>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h3><?= APP_NAME ?></h3>
                <p>Votre boutique en ligne au Cameroun. Produits de qualité, livraison rapide.</p>
            </div>
            <div class="footer-col">
                <h3>Boutique</h3>
                <a href="<?= BASE_URL ?>/products">Catalogue</a>
                <a href="<?= BASE_URL ?>/wishlist">Mes favoris</a>
                <a href="<?= BASE_URL ?>/cart">Mon panier</a>
            </div>
            <div class="footer-col">
                <h3>Aide</h3>
                <a href="<?= BASE_URL ?>/page/faq">FAQ</a>
                <a href="<?= BASE_URL ?>/page/contact">Contact</a>
                <a href="<?= BASE_URL ?>/page/politique-retour">Retours & remboursements</a>
            </div>
            <div class="footer-col">
                <h3>Informations</h3>
                <a href="<?= BASE_URL ?>/page/a-propos">À propos</a>
                <a href="<?= BASE_URL ?>/page/cgv">CGV</a>
                <a href="<?= BASE_URL ?>/page/mentions-legales">Mentions légales</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= APP_NAME ?> — Projet pédagogique Laragon</p>
        </div>
    </div>
</footer>

<!-- Bannière cookies -->
<div class="cookie-banner" id="cookieBanner" style="display:none">
    <div class="cookie-content">
        <p>🍪 Nous utilisons des cookies pour améliorer votre expérience sur le site. En continuant, vous acceptez leur utilisation.</p>
        <div class="cookie-actions">
            <button class="btn btn-sm" onclick="cookieChoice('refused')">Refuser</button>
            <button class="btn btn-sm btn-primary" onclick="cookieChoice('accepted')">Accepter</button>
        </div>
    </div>
</div>

<script>
// Bannière cookies
(function() {
    if (!localStorage.getItem('cookie_choice')) {
        const banner = document.getElementById('cookieBanner');
        if (banner) {
            setTimeout(() => { banner.style.display = 'block'; banner.classList.add('show'); }, 800);
        }
    }
})();
function cookieChoice(choice) {
    localStorage.setItem('cookie_choice', choice);
    const banner = document.getElementById('cookieBanner');
    banner.classList.remove('show');
    setTimeout(() => banner.style.display = 'none', 400);
}
</script>

<script>window.APP_BASE_URL = <?= json_encode(BASE_URL) ?>;</script>
<script src="<?= BASE_URL ?>/js/main.js"></script>
</body>
</html>


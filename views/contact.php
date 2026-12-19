<?php 
$old = \App\Core\Session::get('contact_old', []); 
\App\Core\Session::remove('contact_old'); 
?>

<div class="page-cms">
    <div class="page-cms-header">
        <div class="container">
            <h1>Nous contacter</h1>
            <p class="page-cms-sub">Une question, une suggestion ? Écrivez-nous, nous répondons sous 24-48h.</p>
        </div>
    </div>

    <div class="container">
        <div class="contact-layout">
            <form method="POST" action="<?= BASE_URL ?>/page/contact" class="contact-form">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nom complet *</label>
                        <input type="text" name="name" required value="<?= htmlspecialchars($old['name'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" required value="<?= htmlspecialchars($old['email'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Sujet *</label>
                    <input type="text" name="subject" required value="<?= htmlspecialchars($old['subject'] ?? '') ?>"
                           placeholder="Ex: Question sur une commande">
                </div>
                <div class="form-group">
                    <label>Votre message *</label>
                    <textarea name="message" rows="7" required minlength="10"
                              placeholder="Décrivez votre demande en détail..."><?= htmlspecialchars($old['message'] ?? '') ?></textarea>
                </div>
                <button class="btn btn-primary btn-lg">Envoyer le message</button>
            </form>

            <aside class="contact-info">
                <h2>Informations</h2>

                <div class="contact-block">
                    <span class="contact-icon">📍</span>
                    <div>
                        <strong>Adresse</strong>
                        <p>Avenue de la Liberté<br>Douala, Cameroun</p>
                    </div>
                </div>

                <div class="contact-block">
                    <span class="contact-icon">📞</span>
                    <div>
                        <strong>Téléphone</strong>
                        <p>+237 6 XX XX XX XX</p>
                    </div>
                </div>

                <div class="contact-block">
                    <span class="contact-icon">✉️</span>
                    <div>
                        <strong>Email</strong>
                        <p>contact@euroshop.cm</p>
                    </div>
                </div>

                <div class="contact-block">
                    <span class="contact-icon">🕐</span>
                    <div>
                        <strong>Horaires</strong>
                        <p>Lun-Ven : 9h - 18h<br>Samedi : 10h - 14h</p>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>


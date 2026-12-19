const BASE_URL = window.APP_BASE_URL || '';
// Confirmation de suppression
document.querySelectorAll('form[onsubmit]').forEach(form => {
    form.addEventListener('submit', e => {
        if (!confirm('Confirmer cette action ?')) e.preventDefault();
    });
});

// Auto-dismiss des alertes après 5s
document.querySelectorAll('.alert').forEach(alert => {
    setTimeout(() => {
        alert.style.transition = 'opacity .5s';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
    }, 5000);
});
// Mise à jour AJAX du panier
document.querySelectorAll('form[action*="/cart/add"]').forEach(form => {
    form.addEventListener('submit', async (e) => {
        if (!form.classList.contains('ajax-cart')) return;
        e.preventDefault();
        const res = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        if (!data.success && data.message) {
            alert(data.message);
        }
        if (data.success) {
            const badge = document.getElementById('cartBadge');
            if (badge) {
                badge.textContent = data.cartCount;
                badge.classList.add('bump');
                setTimeout(() => badge.classList.remove('bump'), 400);
            }
        }
    });
});

// ─── Wishlist toggle ───
document.querySelectorAll('.wishlist-btn, .wishlist-btn-detail').forEach(btn => {
    btn.addEventListener('click', async (e) => {
        e.preventDefault();
        e.stopPropagation();

        const productId = btn.dataset.productId;
        const fd = new FormData();
        fd.append('product_id', productId);

        try {
            const res = await fetch(BASE_URL + '/wishlist/toggle', {
                method: 'POST',
                body: fd,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await res.json();

            if (data.requires_login) {
                if (confirm(data.message + '\n\nVoulez-vous vous connecter ?')) {
                    window.location.href = BASE_URL + '/login';
                }
                return;
            }

            if (data.success) {
                btn.classList.add('just-toggled');
                setTimeout(() => btn.classList.remove('just-toggled'), 500);

                if (data.added) {
                    btn.classList.add('active');
                    if (btn.classList.contains('wishlist-btn-detail')) {
                        btn.querySelector('.label').textContent = 'Retirer des favoris';
                    }
                } else {
                    btn.classList.remove('active');
                    if (btn.classList.contains('wishlist-btn-detail')) {
                        btn.querySelector('.label').textContent = 'Ajouter aux favoris';
                    }
                    // Si on est sur la page wishlist, retirer la carte
                    if (window.location.pathname.includes('/wishlist')) {
                        const card = btn.closest('.product-card');
                        if (card) {
                            card.style.transition = 'opacity .3s, transform .3s';
                            card.style.opacity = '0';
                            card.style.transform = 'scale(0.95)';
                            setTimeout(() => {
                                card.remove();
                                if (document.querySelectorAll('.product-card').length === 0) {
                                    location.reload();
                                }
                            }, 300);
                        }
                    }
                }
            }
        } catch (err) {
            console.error('Erreur wishlist', err);
        }
    });
});

// ─── Compte à rebours ventes flash ───
function initCountdowns() {
    document.querySelectorAll('.flash-countdown').forEach(el => {
        const endsAt = el.dataset.ends;
        if (!endsAt) return;

        const target = new Date(endsAt.replace(' ', 'T')).getTime();

        function tick() {
            const now = Date.now();
            const diff = target - now;

            if (diff <= 0) {
                el.textContent = '⏱ Offre terminée';
                el.classList.add('expired');
                return;
            }

            const days  = Math.floor(diff / 86400000);
            const hours = Math.floor((diff % 86400000) / 3600000);
            const mins  = Math.floor((diff % 3600000) / 60000);
            const secs  = Math.floor((diff % 60000) / 1000);

            let str = '⏱ Fin dans ';
            if (days > 0) str += days + 'j ';
            str += String(hours).padStart(2, '0') + ':'
                 + String(mins).padStart(2, '0') + ':'
                 + String(secs).padStart(2, '0');

            el.textContent = str;
        }

        tick();
        setInterval(tick, 1000);
    });
}
initCountdowns();
// =====================================================
// MODULE 5 — Autocomplete recherche
// =====================================================

(function() {
    const input    = document.getElementById('searchInput');
    const suggest  = document.getElementById('searchSuggestions');
    if (!input || !suggest) return;

    let timeout = null;

    input.addEventListener('input', () => {
        clearTimeout(timeout);
        const q = input.value.trim();

        if (q.length < 2) {
            suggest.innerHTML = '';
            suggest.classList.remove('visible');
            return;
        }

        timeout = setTimeout(async () => {
            try {
                const res = await fetch(BASE_URL + '/search/suggest?q=' + encodeURIComponent(q));
                const data = await res.json();

                if (!data.results || data.results.length === 0) {
                    suggest.innerHTML = '<div class="suggestion-empty">Aucun résultat</div>';
                    suggest.classList.add('visible');
                    return;
                }

                let html = '';
                data.results.forEach(p => {
                    const img = p.image 
                        ? '<img src="' + p.image + '" alt="">' 
                        : '<div class="suggestion-placeholder">📦</div>';
                    html += '<a href="' + BASE_URL + '/products/' + p.id + '" class="suggestion-item">'
                          + '<div class="suggestion-img">' + img + '</div>'
                          + '<div class="suggestion-info">'
                          + '<span class="suggestion-name">' + escapeHtml(p.name) + '</span>'
                          + '<span class="suggestion-cat">' + escapeHtml(p.category) + '</span>'
                          + '</div>'
                          + '<span class="suggestion-price">' + p.price + '</span>'
                          + '</a>';
                });
                suggest.innerHTML = html;
                suggest.classList.add('visible');
            } catch (err) {
                console.error('Autocomplete error', err);
            }
        }, 250);
    });

    // Fermer au clic extérieur
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.search-wrapper')) {
            suggest.classList.remove('visible');
        }
    });

    // Rouvrir quand on focus avec du texte
    input.addEventListener('focus', () => {
        if (suggest.innerHTML && input.value.trim().length >= 2) {
            suggest.classList.add('visible');
        }
    });

    // Navigation clavier
    input.addEventListener('keydown', (e) => {
        const items = suggest.querySelectorAll('.suggestion-item');
        if (!items.length) return;
        const current = suggest.querySelector('.suggestion-item.highlighted');
        let idx = current ? Array.from(items).indexOf(current) : -1;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            idx = (idx + 1) % items.length;
            items.forEach(i => i.classList.remove('highlighted'));
            items[idx].classList.add('highlighted');
            items[idx].scrollIntoView({ block: 'nearest' });
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            idx = idx <= 0 ? items.length - 1 : idx - 1;
            items.forEach(i => i.classList.remove('highlighted'));
            items[idx].classList.add('highlighted');
            items[idx].scrollIntoView({ block: 'nearest' });
        } else if (e.key === 'Enter' && current) {
            e.preventDefault();
            window.location.href = current.href;
        } else if (e.key === 'Escape') {
            suggest.classList.remove('visible');
        }
    });
})();

function escapeHtml(str) {
    if (!str) return '';
    return String(str).replace(/[&<>"']/g, c => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[c]));
}

// =====================================================
// Menu mobile, ombre du header, filtres repliables
// =====================================================
(function () {
    const header = document.querySelector('.site-header');
    if (header) {
        const toggle = document.getElementById('navToggle');
        if (toggle) {
            toggle.addEventListener('click', () => {
                const open = header.classList.toggle('nav-open');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }
        document.querySelectorAll('.nav-dropdown-toggle').forEach(a => {
            a.addEventListener('click', e => {
                if (window.matchMedia('(max-width: 900px)').matches) {
                    e.preventDefault();
                    a.closest('.nav-dropdown').classList.toggle('open');
                }
            });
        });
        const onScroll = () => header.classList.toggle('scrolled', window.scrollY > 8);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    // Catalogue : bouton « Filtres » sur mobile
    const filters = document.querySelector('.catalog-layout .filters');
    if (filters) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'filters-toggle';
        btn.textContent = '⚙ Filtres et tri';
        btn.addEventListener('click', () => filters.classList.toggle('open'));
        filters.parentNode.insertBefore(btn, filters);
    }
})();

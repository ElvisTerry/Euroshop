</main>
    </div>
</div>

<script>
// Auto-dismiss alerts
document.querySelectorAll('.alert-dismissible').forEach(a => {
    setTimeout(() => {
        a.style.transition = 'opacity .4s, transform .4s';
        a.style.opacity = '0';
        a.style.transform = 'translateY(-8px)';
        setTimeout(() => a.remove(), 400);
    }, 4000);
});
</script>
<script>
// Menu latéral (mobile)
(function () {
    const btn = document.getElementById('adminMenuToggle');
    const overlay = document.getElementById('adminOverlay');
    if (!btn) return;
    const toggle = () => document.body.classList.toggle('admin-menu-open');
    btn.addEventListener('click', toggle);
    if (overlay) overlay.addEventListener('click', toggle);
})();
</script>
</body>
</html>

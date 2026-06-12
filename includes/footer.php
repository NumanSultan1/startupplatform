<?php
/**
 * includes/footer.php — Bottom nav bar + scripts
 * Requires $activePage to be set
 */
if (!isset($baseUrl)) {
    $currentDir = basename(dirname($_SERVER['PHP_SELF']));
    $baseUrl = in_array($currentDir, ['pages', 'auth', 'api']) ? '..' : '.';
}
$activePage = $activePage ?? '';
?>
<nav class="bottom-nav z1">
  <a href="<?= $baseUrl ?>/pages/dashboard.php"
     class="nav-item <?= $activePage==='dashboard' ? 'active' : '' ?>">
    <span class="material-symbols-outlined <?= $activePage==='dashboard' ? 'msf' : '' ?>">dashboard</span>
    <span class="nav-label">Dashboard</span>
  </a>
  <a href="<?= $baseUrl ?>/pages/explore.php"
     class="nav-item <?= $activePage==='explore' ? 'active' : '' ?>">
    <span class="material-symbols-outlined <?= $activePage==='explore' ? 'msf' : '' ?>">explore</span>
    <span class="nav-label">Explore</span>
  </a>
  <a href="<?= $baseUrl ?>/pages/messages.php"
     class="nav-item <?= $activePage==='messages' ? 'active' : '' ?>">
    <span class="material-symbols-outlined <?= $activePage==='messages' ? 'msf' : '' ?>">chat_bubble</span>
    <span class="nav-label">Messages</span>
  </a>
  <a href="<?= $baseUrl ?>/pages/profile.php"
     class="nav-item <?= $activePage==='profile' ? 'active' : '' ?>">
    <span class="material-symbols-outlined <?= $activePage==='profile' ? 'msf' : '' ?>">person</span>
    <span class="nav-label">Profile</span>
  </a>
</nav>

<!-- JS -->
<script src="<?= $baseUrl ?>/assets/js/tilt3d.js"></script>
<script src="<?= $baseUrl ?>/assets/js/three-bg.js"></script>
<script>
// Scroll-reveal animation
const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.classList.add('anim-fade-up');
      observer.unobserve(e.target);
    }
  });
}, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
</script>
</body>
</html>

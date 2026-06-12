<?php
/**
 * includes/navbar.php — Top app bar
 * Requires $activePage to be set
 */
if (!isset($baseUrl)) {
    $currentDir = basename(dirname($_SERVER['PHP_SELF']));
    $baseUrl = in_array($currentDir, ['pages', 'auth', 'api']) ? '..' : '.';
}

$navbarNotifications = [];
if (isset($_SESSION['user_id'])) {
    require_once __DIR__ . '/../config/db.php';
    require_once __DIR__ . '/functions.php';
    $navbarNotifications = get_user_notifications($conn, $_SESSION['user_id']) ?: [];
}
?>
<canvas id="three-canvas"></canvas>

<header class="top-bar z1">
  <div class="flex items-center gap-3">
    <button class="icon-btn" id="menu-btn" aria-label="Menu">
      <span class="material-symbols-outlined text-[var(--clr-primary)]">menu</span>
    </button>
    <a href="<?= $baseUrl ?>/index.php" class="top-bar-logo hover:text-[var(--clr-primary)] transition-all">Collaborator</a>
  </div>
  <div class="flex items-center gap-2 relative">
    <?php if (isset($_SESSION['user_id'])): ?>
    <button class="icon-btn" id="notif-btn" aria-label="Notifications">
      <span class="material-symbols-outlined text-[var(--clr-primary)]">notifications</span>
      <?php if (!empty($navbarNotifications)): ?>
      <span class="notif-dot"></span>
      <?php endif; ?>
    </button>

    <!-- Notifications Dropdown Panel -->
    <div id="notif-dropdown" class="absolute right-0 top-14 w-80 glass rounded-2xl shadow-2xl border border-[rgba(255,255,255,0.08)] hidden opacity-0 translate-y-2 transition-all duration-300 z-50 p-4 max-h-96 overflow-y-auto no-scrollbar">
      <div class="flex items-center justify-between mb-4 border-b border-[rgba(255,255,255,0.05)] pb-2">
        <h4 class="font-bold text-sm text-on-surface">Notifications</h4>
        <?php if (!empty($navbarNotifications)): ?>
        <button onclick="clearNotifications(event)" class="text-[10px] text-primary hover:underline font-semibold">Clear All</button>
        <?php endif; ?>
      </div>
      <div class="space-y-3" id="notif-list-container">
        <?php if (!empty($navbarNotifications)): ?>
            <?php foreach ($navbarNotifications as $n): ?>
            <div class="flex gap-3 text-[11px] border-b border-[rgba(255,255,255,0.02)] pb-2 last:border-b-0 text-left">
                <div class="w-1 h-5 rounded-full bg-primary shrink-0 mt-0.5"></div>
                <p class="text-on-surface-variant leading-normal">
                    <?php 
                    $msg = htmlspecialchars($n['message']);
                    if (strpos($msg, 'Manage Talent') !== false) {
                        $msg = str_replace('Manage Talent', '<a href="' . $baseUrl . '/pages/manage-applications.php" class="text-primary hover:underline font-bold">Manage Talent</a>', $msg);
                    }
                    echo $msg;
                    ?>
                </p>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-xs opacity-40 text-center py-4">All caught up.</p>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_id'])): ?>
    <a href="<?= $baseUrl ?>/auth/logout.php" class="icon-btn" aria-label="Logout">
      <span class="material-symbols-outlined text-[var(--clr-error)]">logout</span>
    </a>
    <?php endif; ?>
  </div>
</header>

<!-- Sidebar Overlay -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[60] hidden opacity-0 transition-opacity duration-300"></div>

<!-- Sidebar Menu -->
<aside id="sidebar" class="fixed top-0 left-0 h-full w-64 glass z-[70] -translate-x-full transition-transform duration-300 p-6 flex flex-col gap-6">
  <div class="flex items-center justify-between">
    <span class="top-bar-logo">Menu</span>
    <button class="icon-btn" id="close-sidebar">
      <span class="material-symbols-outlined">close</span>
    </button>
  </div>
  <nav class="flex flex-col gap-2">
    <a href="<?= $baseUrl ?>/index.php" class="nav-item !flex-row !justify-start gap-4">
      <span class="material-symbols-outlined">home</span> <span class="text-sm">Home</span>
    </a>
    <a href="<?= $baseUrl ?>/pages/dashboard.php" class="nav-item !flex-row !justify-start gap-4">
      <span class="material-symbols-outlined">dashboard</span> <span class="text-sm">Dashboard</span>
    </a>
    <a href="<?= $baseUrl ?>/pages/explore.php" class="nav-item !flex-row !justify-start gap-4">
      <span class="material-symbols-outlined">explore</span> <span class="text-sm">Explore</span>
    </a>
    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'Founder'): ?>
    <a href="<?= $baseUrl ?>/pages/manage-applications.php" class="nav-item !flex-row !justify-start gap-4">
      <span class="material-symbols-outlined">groups</span> <span class="text-sm">Manage Talent</span>
    </a>
    <?php endif; ?>
  </nav>
</aside>

<script>
const menuBtn = document.getElementById('menu-btn');
const closeBtn = document.getElementById('close-sidebar');
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('sidebar-overlay');

function toggleSidebar() {
  sidebar.classList.toggle('-translate-x-full');
  overlay.classList.toggle('hidden');
  setTimeout(() => overlay.classList.toggle('opacity-0'), 10);
}

if (menuBtn) menuBtn.addEventListener('click', toggleSidebar);
if (closeBtn) closeBtn.addEventListener('click', toggleSidebar);
if (overlay) overlay.addEventListener('click', toggleSidebar);

// Notification Dropdown Logic
const notifBtn = document.getElementById('notif-btn');
const notifDropdown = document.getElementById('notif-dropdown');

if (notifBtn && notifDropdown) {
  notifBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    const isHidden = notifDropdown.classList.contains('hidden');
    if (isHidden) {
      notifDropdown.classList.remove('hidden');
      setTimeout(() => {
        notifDropdown.classList.remove('opacity-0', 'translate-y-2');
      }, 10);
    } else {
      closeNotifDropdown();
    }
  });

  document.addEventListener('click', (e) => {
    if (!notifDropdown.contains(e.target) && e.target !== notifBtn) {
      closeNotifDropdown();
    }
  });
}

function closeNotifDropdown() {
  if (notifDropdown && !notifDropdown.classList.contains('hidden')) {
    notifDropdown.classList.add('opacity-0', 'translate-y-2');
    setTimeout(() => {
      notifDropdown.classList.add('hidden');
    }, 300);
  }
}

async function clearNotifications(e) {
  e.stopPropagation();
  try {
    const response = await fetch('<?= $baseUrl ?>/api/clear_notifications.php', { method: 'POST' });
    const result = await response.json();
    if (result.success) {
      const container = document.getElementById('notif-list-container');
      if (container) {
        container.innerHTML = '<p class="text-xs opacity-40 text-center py-4">All caught up.</p>';
      }
      const dot = document.querySelector('.notif-dot');
      if (dot) {
        dot.remove();
      }
      const clearBtn = notifDropdown.querySelector('button');
      if (clearBtn) {
        clearBtn.remove();
      }
      showToast('Notifications cleared!', 'success');
    } else {
      showToast(result.message, 'error');
    }
  } catch (err) {
    console.error('Clear notifications error:', err);
  }
}
</script>

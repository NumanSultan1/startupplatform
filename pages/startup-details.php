<?php
session_start();
require_once '../includes/functions.php';

$startupId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$startup = null;

if ($startupId > 0) {
    $stmt = $conn->prepare("SELECT s.*, u.name as founder_name, u.avatar as founder_avatar FROM startups s JOIN users u ON s.founder_id = u.id WHERE s.id = ?");
    $stmt->bind_param("i", $startupId);
    $stmt->execute();
    $startup = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

if (!$startup) {
    header("Location: explore.php");
    exit();
}

$pageTitle = "Startup Details - " . htmlspecialchars($startup['name']);
$activePage = "explore"; // Keep explore active as it's a sub-page

include '../includes/header.php';

$roles = get_startup_roles($conn, $startupId);
$isOwner = (isset($_SESSION['user_id']) && intval($_SESSION['user_id']) === intval($startup['founder_id']));

$userRole = $_SESSION['user_role'] ?? '';
$isLoggedIn = isset($_SESSION['user_id']);

$isMember = false;
$joinedRole = '';
$isPending = false;
$pendingRole = '';

if ($isLoggedIn) {
    $stmtCheckJoined = $conn->prepare("
        SELECT r.role_name, a.status 
        FROM applications a 
        LEFT JOIN startup_roles r ON a.startup_role_id = r.id 
        WHERE a.user_id = ? AND a.startup_id = ?
    ");
    $stmtCheckJoined->bind_param("ii", $_SESSION['user_id'], $startupId);
    $stmtCheckJoined->execute();
    $joinedRes = $stmtCheckJoined->get_result();
    while ($rowJoined = $joinedRes->fetch_assoc()) {
        if ($rowJoined['status'] === 'Accepted') {
            $isMember = true;
            $joinedRole = $rowJoined['role_name'] ?? 'Team Member';
        } elseif ($rowJoined['status'] === 'Under Review') {
            $isPending = true;
            $pendingRole = $rowJoined['role_name'] ?? 'Team Member';
        }
    }
    $stmtCheckJoined->close();
}

$visibleRoles = [];
foreach ($roles as $role) {
    // Check if this role is already filled by an accepted application
    $stmtFilled = $conn->prepare("SELECT id FROM applications WHERE startup_role_id = ? AND status = 'Accepted'");
    $stmtFilled->bind_param("i", $role['id']);
    $stmtFilled->execute();
    $isFilled = ($stmtFilled->get_result()->num_rows > 0);
    $stmtFilled->close();

    if ($isFilled) {
        continue;
    }

    // Show ALL unfilled roles; tag matched ones for highlighting
    $role['is_matched'] = ($isLoggedIn && !$isOwner && is_role_matched($userRole, $role['role_name']));
    $visibleRoles[] = $role;
}
$team = get_startup_team($conn, $startupId);
$baseUrl = $baseUrl ?? '/startup-platform';
?>

<body class="bg-background text-on-surface">
<canvas id="three-canvas"></canvas>

<header class="top-bar z1">
    <div class="flex items-center gap-4">
        <a href="explore.php" class="icon-btn">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <span class="text-xl font-bold tracking-tighter">Collaborator</span>
    </div>
    <div class="flex items-center gap-2">
        <?php if ($isOwner): ?>
        <a href="edit-startup.php?id=<?= $startupId ?>" class="icon-btn" title="Edit Startup">
            <span class="material-symbols-outlined text-[var(--clr-tertiary)]">edit</span>
        </a>
        <?php endif; ?>
    </div>
</header>

<main class="page-overlay pt-20 px-4 pb-32 max-w-2xl mx-auto space-y-6">
    <!-- Hero Section -->
    <section class="space-y-4 anim-fade-up">
        <div class="h-48 w-full rounded-xl overflow-hidden relative border border-[rgba(70,69,85,0.1)] card-3d" data-tilt data-tilt-max="3">
            <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=800" alt="Office">
            <div class="absolute inset-0 bg-gradient-to-t from-[var(--clr-bg)] to-transparent"></div>
            <div class="absolute bottom-4 left-4 flex items-end gap-3">
                <div class="w-16 h-16 rounded-lg bg-[var(--clr-primary-container)] flex items-center justify-center text-white shadow-lg glow-sm">
                <span class="material-symbols-outlined text-3xl msf">rocket_launch</span>
            </div>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-white"><?= htmlspecialchars($startup['name'] ?? '') ?></h1>
                <p class="text-[var(--clr-on-surface-variant)] text-sm"><?= htmlspecialchars($startup['tagline'] ?? '') ?></p>
            </div>
            </div>
        </div>
        <div class="flex items-center justify-between">
            <span class="tag tag-hiring py-1.5 px-3 uppercase tracking-wider flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-[var(--clr-primary)] animate-pulse"></span>
                Hiring
            </span>
            <div class="relative flex gap-2">
                <button id="more-btn" class="icon-btn glass !w-10 !h-10" title="Options">
                    <span class="material-symbols-outlined">more_horiz</span>
                </button>
                
                <!-- 3-Dot Options Dropdown Menu -->
                <div id="more-dropdown" class="absolute right-0 top-12 w-48 glass rounded-xl shadow-2xl border border-[rgba(255,255,255,0.08)] hidden opacity-0 translate-y-2 transition-all duration-300 z-50 p-2 space-y-1">
                    <?php if ($isOwner): ?>
                        <a href="edit-startup.php?id=<?= $startupId ?>" class="flex items-center gap-2 px-3 py-2 text-xs rounded-lg hover:bg-white/10 text-on-surface transition-colors">
                            <span class="material-symbols-outlined text-sm text-[var(--clr-tertiary)]">edit</span>
                            Edit Startup
                        </a>
                        <a href="manage-applications.php" class="flex items-center gap-2 px-3 py-2 text-xs rounded-lg hover:bg-white/10 text-on-surface transition-colors">
                            <span class="material-symbols-outlined text-sm text-primary">groups</span>
                            Manage Talent
                        </a>
                    <?php else: ?>
                        <a href="messages.php?id=<?= $startup['founder_id'] ?>" class="flex items-center gap-2 px-3 py-2 text-xs rounded-lg hover:bg-white/10 text-on-surface transition-colors">
                            <span class="material-symbols-outlined text-sm text-primary">chat_bubble</span>
                            Contact Founder
                        </a>
                        <button onclick="showToast('Startup reported. Our moderators will review it shortly.', 'info')" class="w-full flex items-center gap-2 px-3 py-2 text-xs rounded-lg hover:bg-white/10 text-left text-red-400 transition-colors">
                            <span class="material-symbols-outlined text-sm">flag</span>
                            Report Startup
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="space-y-3 reveal">
        <h2 class="section-label">About</h2>
        <p class="text-[var(--clr-on-surface-variant)] leading-relaxed text-sm">
            <?= htmlspecialchars($startup['description'] ?? '') ?>
        </p>
    </section>

    <!-- Team & Tech Grid -->
    <div class="grid grid-cols-2 gap-4 reveal">
        <!-- Team Card -->
        <div class="glass p-4 space-y-4 lift card-3d" data-tilt data-tilt-max="10">
            <h3 class="section-label">Team</h3>
            <div class="avatar-stack scale-125 origin-left ml-2">
                <img src="<?= get_avatar_url($startup['founder_avatar'] ?? '', $baseUrl) ?: 'https://i.pravatar.cc/150?u=' . $startup['founder_id'] ?>" alt="<?= htmlspecialchars($startup['founder_name'] ?? '') ?>" title="Founder: <?= htmlspecialchars($startup['founder_name'] ?? '') ?>">
                <?php foreach (array_slice($team, 0, 3) as $member): ?>
                    <img src="<?= get_avatar_url($member['avatar'], $baseUrl) ?: 'https://i.pravatar.cc/100?u=' . $member['id'] ?>" alt="<?= htmlspecialchars($member['name']) ?>" title="<?= htmlspecialchars($member['name']) ?>: <?= htmlspecialchars($member['role']) ?>">
                <?php endforeach; ?>
                <?php if (count($team) > 3): ?>
                    <div class="avatar-count">+<?= count($team) - 3 ?></div>
                <?php endif; ?>
            </div>
            <p class="text-[10px] text-outline mt-4"><?= count($team) + 1 ?> Member(s) Total</p>
        </div>
        <!-- Tech Stack -->
        <div class="glass p-4 space-y-3 lift card-3d" data-tilt data-tilt-max="10">
            <h3 class="section-label">Tech Stack</h3>
            <div class="flex flex-wrap gap-2">
                <span class="tag tag-tech"><?= htmlspecialchars($startup['type'] ?? '') ?></span>
                <span class="tag tag-tech"><?= htmlspecialchars($startup['location'] ?? '') ?: 'Remote' ?></span>
                <span class="tag tag-tech"><?= htmlspecialchars($startup['stage'] ?? '') ?></span>
            </div>
        </div>
    </div>

    <!-- Required Roles -->
    <section id="required-roles-section" class="space-y-4 reveal">
        <h2 class="section-label">Required Roles</h2>
        <div class="space-y-3">
            <?php if (!empty($visibleRoles)): ?>
                <?php foreach ($visibleRoles as $role): ?>
                <div class="glass p-4 flex justify-between items-center role-row-item <?= $isOwner ? 'opacity-70' : 'lift group cursor-pointer' ?><?= !empty($role['is_matched']) ? ' role-matched' : '' ?>" 
                     <?= $isOwner ? 'onclick="showToast(\'As the founder of this startup, you cannot apply to your own hiring roles.\', \'error\')"' : 'onclick="applyForRole(' . $role['id'] . ', ' . $startupId . ')"' ?>>
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-bold text-on-surface"><?= htmlspecialchars($role['role_name']) ?></span>
                            <?php if ($role['is_hot']): ?>
                                <span class="tag tag-a !bg-[rgba(164,65,0,0.1)] !text-[var(--clr-tertiary)] py-0.5 px-1.5 !text-[9px]">HOT</span>
                            <?php endif; ?>
                            <?php if (!empty($role['is_matched'])): ?>
                                <span class="match-badge">⚡ Great Match</span>
                            <?php endif; ?>
                        </div>
                        <p class="text-xs text-outline"><?= htmlspecialchars($role['location_type']) ?> / <?= htmlspecialchars($role['salary_range']) ?></p>
                    </div>
                    <span class="material-symbols-outlined text-outline group-hover:text-[var(--clr-primary)] transition-colors">chevron_right</span>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="glass p-4 text-center opacity-40 text-sm">No active hiring roles.</div>
            <?php endif; ?>
        </div>
    </section>

    <script>
    async function applyForRole(roleId, startupId) {
        const formData = new FormData();
        formData.append('role_id', roleId);
        formData.append('startup_id', startupId);

        try {
            const response = await fetch('../api/apply.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            
            if (result.success) {
                showToast(result.message, 'success');
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                if (result.message === 'Unauthorized') {
                    showToast('Please log in to apply for this role.', 'error');
                    setTimeout(() => {
                        window.location.href = '../auth/login.php';
                    }, 1500);
                } else {
                    showToast(result.message, 'error');
                }
            }
        } catch (err) {
            console.error('Apply error:', err);
        }
    }
        function joinStartupAction() {
            const roleRows = document.querySelectorAll('.role-row-item');
            if (roleRows.length === 0) {
                showToast('No active matching roles are currently available.', 'info');
                return;
            }
            if (roleRows.length === 1) {
                // Trigger application for the single role
                roleRows[0].click();
            } else {
                // Scroll to roles section
                const section = document.getElementById('required-roles-section');
                if (section) {
                    section.scrollIntoView({ behavior: 'smooth' });
                }
                showToast('Please select one of the available roles below to apply.', 'info');
            }
        }
    </script>
</main>

<?php 
if (!$isOwner): 
?>
<!-- Fixed Action Bar -->
<div class="fixed bottom-0 left-0 w-full p-4 glass border-t border-[rgba(255,255,255,0.05)] z-50">
    <?php if ($isMember): ?>
        <div class="max-w-md mx-auto text-center py-3 px-4 rounded-xl bg-[rgba(52,211,153,0.1)] border border-[rgba(52,211,153,0.2)] text-[#6ee7b7] font-semibold text-sm flex items-center justify-center gap-2 glow-sm">
            <span class="material-symbols-outlined text-lg msf">verified</span>
            Joined as "<?= htmlspecialchars($joinedRole) ?>"
        </div>
    <?php elseif ($isPending): ?>
        <div class="max-w-md mx-auto text-center py-3 px-4 rounded-xl bg-[rgba(79,70,229,0.1)] border border-[rgba(79,70,229,0.2)] text-[#c3c0ff] font-semibold text-sm flex items-center justify-center gap-2">
            <span class="material-symbols-outlined text-lg animate-pulse">hourglass_empty</span>
            Application Under Review: "<?= htmlspecialchars($pendingRole) ?>"
        </div>
    <?php else: ?>
        <div class="max-w-md mx-auto flex">
            <button class="btn btn-primary flex-1 btn-lg glow" onclick="joinStartupAction()">
                <span class="material-symbols-outlined msf">bolt</span>
                Join this Startup
            </button>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<script src="../assets/js/tilt3d.js"></script>
<script src="../assets/js/three-bg.js"></script>
<script>
const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.classList.add('anim-fade-up');
      observer.unobserve(e.target);
    }
  });
}, { threshold: 0.1 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

// 3-Dot Dropdown Toggler
const moreBtn = document.getElementById('more-btn');
const moreDropdown = document.getElementById('more-dropdown');

if (moreBtn && moreDropdown) {
  moreBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    const isHidden = moreDropdown.classList.contains('hidden');
    if (isHidden) {
      moreDropdown.classList.remove('hidden');
      setTimeout(() => {
        moreDropdown.classList.remove('opacity-0', 'translate-y-2');
      }, 10);
    } else {
      closeMoreDropdown();
    }
  });

  document.addEventListener('click', (e) => {
    if (!moreDropdown.contains(e.target) && e.target !== moreBtn) {
      closeMoreDropdown();
    }
  });
}

function closeMoreDropdown() {
  if (moreDropdown && !moreDropdown.classList.contains('hidden')) {
    moreDropdown.classList.add('opacity-0', 'translate-y-2');
    setTimeout(() => {
      moreDropdown.classList.add('hidden');
    }, 300);
  }
}
</script>
</body>
</html>

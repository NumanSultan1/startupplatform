<?php
session_start();

// 2. Strict Auth Check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$pageTitle = "Collaborator - Dashboard";
$activePage = "dashboard";

// 1. Force Error Reporting for this session
error_reporting(E_ALL);
ini_set('display_errors', getenv('APP_DEBUG') ? '1' : '0');

require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/functions.php';

$userId = $_SESSION['user_id'];
$user = get_user_by_id($conn, $userId);

// Fail-safe
if (!$user) {
    die("Error: User session valid but data not found. Please log out and log in again.");
}

$role = $user['role'] ?? 'Developer';

// 3. Robust Data Loading
$ownedStartups = get_owned_startups($conn, $userId) ?: [];
$recommendedStartups = get_startups($conn, 6, $userId) ?: [];
$applications = get_user_applications($conn, $userId) ?: [];
$notifications = get_user_notifications($conn, $userId) ?: [];
?>

<main class="page page-overlay pt-24 pb-32 relative z-10 max-w-4xl mx-auto px-4">
    <!-- Header -->
    <header class="mb-12 anim-fade-up">
        <div class="flex items-center gap-5">
            <div class="w-16 h-16 rounded-2xl bg-primary-container flex items-center justify-center text-on-primary-container shadow-[0_0_30px_rgba(79,70,229,0.3)]">
                <span class="material-symbols-outlined text-4xl msf">
                    <?= ($role === 'Founder') ? 'rocket_launch' : 'terminal' ?>
                </span>
            </div>
            <div>
                <p class="text-[var(--clr-primary)] font-bold tracking-[0.2em] text-[10px] uppercase mb-1">Authenticated Hub</p>
                <h1 class="text-3xl font-bold tracking-tight">Welcome, <?= htmlspecialchars($user['name']) ?></h1>
            </div>
        </div>
    </header>

    <!-- Content Panel -->
    <div class="space-y-12">
        
        <?php if ($role === 'Founder'): ?>
        <section class="reveal">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold">Your Startups</h2>
                <a href="manage-applications.php" class="text-primary text-xs font-bold hover:underline">+ Manage Talent</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php if (!empty($ownedStartups)): ?>
                    <?php foreach ($ownedStartups as $s): ?>
                    <div class="glass p-6 lift card-3d flex flex-col justify-between" data-tilt>
                        <div>
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="font-bold text-lg leading-tight"><?= htmlspecialchars($s['name']) ?></h4>
                                <div class="flex items-center gap-3 shrink-0 ml-2">
                                    <a href="edit-startup.php?id=<?= $s['id'] ?>" class="text-[var(--clr-tertiary)] hover:underline text-xs font-semibold flex items-center gap-0.5" title="Edit Startup Profile & Roles">
                                        <span class="material-symbols-outlined text-sm">edit</span> Edit
                                    </a>
                                    <a href="manage-applications.php" class="text-primary hover:underline text-xs font-semibold flex items-center gap-0.5" title="Manage Applicant Talent">
                                        <span class="material-symbols-outlined text-sm">groups</span> Talent
                                    </a>
                                </div>
                            </div>
                            <p class="text-xs text-[var(--clr-on-surface-variant)] mb-4"><?= htmlspecialchars($s['stage']) ?></p>
                        </div>
                        <?php $prog = get_startup_hiring_progress($conn, $s['id']); ?>
                        <div class="progress h-1 w-full" title="Hiring Progress: <?= $prog ?>%"><div class="progress-fill" style="width: <?= $prog ?>%"></div></div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="glass p-12 text-center opacity-40 border-dashed border-[var(--clr-outline)]">
                        <p class="text-sm mb-4">No startups active.</p>
                        <a href="create-startup.php" class="btn btn-primary btn-sm">Launch Startup</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        <?php endif; ?>

        <section class="reveal">
            <h2 class="text-xl font-bold mb-6">Open Opportunities</h2>
            <div class="flex gap-6 overflow-x-auto pb-6 -mx-4 px-4 no-scrollbar snap-x">
                <?php if (!empty($recommendedStartups)): ?>
                    <?php foreach ($recommendedStartups as $s): ?>
                    <div class="snap-center min-w-[280px] glass p-5 space-y-4 card-3d" data-tilt>
                        <div class="h-32 rounded-xl bg-[var(--clr-surface-low)] overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1454165833767-02a6ed8a6874?auto=format&fit=crop&q=80&w=400" class="w-full h-full object-cover opacity-50">
                        </div>
                        <h4 class="font-bold"><?= htmlspecialchars($s['name']) ?></h4>
                        <a href="startup-details.php?id=<?= $s['id'] ?>" class="btn btn-secondary btn-full btn-sm">View Roles</a>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="opacity-40 italic">Finding startups for you...</p>
                <?php endif; ?>
            </div>
        </section>

        <section class="reveal">
            <h2 class="text-xl font-bold mb-6">Your Applications</h2>
            <div class="space-y-4">
                <?php if (!empty($applications)): ?>
                    <?php foreach ($applications as $app): ?>
                    <div class="glass p-5 flex justify-between items-center lift card-3d" data-tilt data-tilt-max="3">
                        <div class="flex-1">
                            <span class="text-[10px] uppercase tracking-widest text-[var(--clr-primary)] font-bold">Applied For</span>
                            <h4 class="font-bold text-sm mt-1"><?= htmlspecialchars($app['role_name'] ?? 'Team Member') ?></h4>
                            <p class="text-xs text-[var(--clr-on-surface-variant)] mt-0.5">at <?= htmlspecialchars($app['startup_name']) ?></p>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="tag <?= $app['status'] === 'Accepted' ? 'tag-status-active' : ($app['status'] === 'Rejected' ? 'tag-a' : 'tag-seed') ?> !px-4 !py-2">
                                <?= htmlspecialchars($app['status']) ?>
                            </span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="glass p-8 text-center opacity-40 italic text-sm">
                        You haven't applied to any startups yet. Explore open opportunities to apply!
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>
</main>

<!-- Create FAB -->
<a href="create-startup.php" class="fab shadow-2xl" aria-label="Add Startup">
    <span class="material-symbols-outlined text-3xl msf">add</span>
</a>

<?php include '../includes/footer.php'; ?>

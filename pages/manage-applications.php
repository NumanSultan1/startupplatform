<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$pageTitle = "Collaborator - Manage Talent";
$activePage = "dashboard";
include '../includes/header.php';
include '../includes/navbar.php';
require_once '../includes/functions.php';

$userId = $_SESSION['user_id'];

// Fetch applications for startups owned by this user
$stmt = $conn->prepare("
    SELECT a.*, u.name as applicant_name, u.role as applicant_role, u.avatar as applicant_avatar, 
           s.name as startup_name, r.role_name
    FROM applications a
    JOIN users u ON a.user_id = u.id
    JOIN startups s ON a.startup_id = s.id
    JOIN startup_roles r ON a.startup_role_id = r.id
    WHERE s.founder_id = ?
    ORDER BY a.applied_at DESC
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$apps = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<main class="page page-overlay">
    <section class="mb-8 anim-fade-up">
        <h2 class="text-2xl font-bold tracking-tight">Talent Pipeline</h2>
        <p class="text-[var(--clr-on-surface-variant)] text-sm">Review and manage candidates for your startups.</p>
    </section>

    <div class="space-y-4 reveal">
        <?php if (!empty($apps)): ?>
            <?php foreach ($apps as $app): ?>
            <div class="glass p-5 flex flex-col md:flex-row justify-between items-center gap-6 lift card-3d" data-tilt data-tilt-max="3">
                <div class="flex items-center gap-4 w-full md:w-auto">
                    <div class="w-12 h-12 rounded-full overflow-hidden border border-[var(--clr-outline-variant)]">
                        <img src="<?= get_avatar_url($app['applicant_avatar'], $baseUrl) ?: 'https://i.pravatar.cc/100?u='.$app['user_id'] ?>" alt="<?= $app['applicant_name'] ?>" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h4 class="font-bold text-on-surface"><?= htmlspecialchars($app['applicant_name']) ?></h4>
                        <p class="text-xs text-[var(--clr-on-surface-variant)]"><?= htmlspecialchars($app['applicant_role']) ?></p>
                    </div>
                </div>

                <div class="flex flex-col gap-1 flex-1">
                    <span class="text-[10px] uppercase tracking-widest text-[var(--clr-primary)] font-bold">Applied For</span>
                    <p class="text-sm font-bold"><?= htmlspecialchars($app['role_name']) ?> <span class="text-[var(--clr-outline)] font-normal ml-1">at <?= htmlspecialchars($app['startup_name']) ?></span></p>
                </div>

                <div class="flex items-center gap-3 w-full md:w-auto">
                    <?php if ($app['status'] === 'Under Review'): ?>
                        <button onclick="updateApp(<?= $app['id'] ?>, 'Accepted')" class="btn btn-primary btn-sm !py-2 !px-4 glow-sm">Accept</button>
                        <button onclick="updateApp(<?= $app['id'] ?>, 'Rejected')" class="btn btn-secondary btn-sm !py-2 !px-4">Reject</button>
                    <?php else: ?>
                        <span class="tag <?= $app['status'] === 'Accepted' ? 'tag-status-active' : 'tag-a' ?> !px-4 !py-2"><?= $app['status'] ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="glass p-12 text-center opacity-40 italic">
                No applications received yet.
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
async function updateApp(appId, status) {
    const formData = new FormData();
    formData.append('app_id', appId);
    formData.append('status', status);

    try {
        const response = await fetch('../api/update_application.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        if (result.success) {
            window.location.reload();
        } else {
            showToast(result.message, 'error');
        }
    } catch (err) {
        console.error('Update error:', err);
    }
}
</script>

<?php include '../includes/footer.php'; ?>

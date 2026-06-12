<?php
session_start();

// Authentication and redirection must happen before any output
if (!isset($_GET['id']) && !isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../includes/functions.php';

$userId = isset($_GET['id']) ? intval($_GET['id']) : intval($_SESSION['user_id']);
$user = get_user_by_id($conn, $userId) ?: [];
if (empty($user)) {
    header("Location: ../auth/login.php");
    exit();
}

$pageTitle = "Collaborator - Profile";
$activePage = "profile";

// Include after headers to avoid "headers already sent"
include '../includes/header.php';
include '../includes/navbar.php';

$skills = array_map('trim', explode(',', $user['skills'] ?? ''));
$joinedProjects = get_joined_projects($conn, $userId);

$isOwnProfile = (isset($_SESSION['user_id']) && intval($_SESSION['user_id']) === $userId);
?>

<main class="page page-overlay">
    <section class="flex flex-col items-center text-center space-y-4 pt-4 anim-fade-up">
        <div class="relative group">
            <?php if ($isOwnProfile): ?>
                <form id="avatarForm" action="../api/update_profile.php" method="POST" enctype="multipart/form-data" class="inline-block">
                    <!-- Preserve existing profile data -->
                    <input type="hidden" name="name" value="<?= htmlspecialchars($user['name'] ?? '') ?>">
                    <input type="hidden" name="location" value="<?= htmlspecialchars($user['location'] ?? '') ?>">
                    <input type="hidden" name="bio" value="<?= htmlspecialchars($user['bio'] ?? '') ?>">
                    <input type="hidden" name="skills" value="<?= htmlspecialchars($user['skills'] ?? '') ?>">
                    <input type="file" name="avatar_file" id="avatar_input" accept="image/*" style="display:none;">
                    <label for="avatar_input" style="cursor:pointer; display:block;">
                        <div class="w-28 h-28 rounded-full overflow-hidden border-2 border-[var(--clr-primary-container)] ring-4 ring-[rgba(79,70,229,0.1)] transition-transform duration-500 group-hover:scale-105">
                            <img src="<?= get_avatar_url($user['avatar'] ?? '', $baseUrl) ?: 'https://i.pravatar.cc/300?u=' . ($user['id'] ?? '') ?>" alt="<?= htmlspecialchars($user['name'] ?? '') ?>" class="w-full h-full object-cover">
                        </div>
                    </label>
                </form>
                <?php if (!empty($user['is_verified'])): ?>
                    <div class="absolute bottom-1 right-1 bg-[var(--clr-primary-container)] text-white rounded-full p-1 border-2 border-[var(--clr-bg)] glow-sm">
                        <span class="material-symbols-outlined text-[16px] msf">verified</span>
                    </div>
                <?php endif; ?>
                <script>
                document.getElementById('avatar_input').addEventListener('change', function() {
                    document.getElementById('avatarForm').submit();
                });
                </script>
            <?php else: ?>
                <div class="w-28 h-28 rounded-full overflow-hidden border-2 border-[var(--clr-primary-container)] ring-4 ring-[rgba(79,70,229,0.1)] transition-transform duration-500">
                    <img src="<?= get_avatar_url($user['avatar'] ?? '', $baseUrl) ?: 'https://i.pravatar.cc/300?u=' . ($user['id'] ?? '') ?>" alt="<?= htmlspecialchars($user['name'] ?? '') ?>" class="w-full h-full object-cover">
                </div>
                <?php if (!empty($user['is_verified'])): ?>
                    <div class="absolute bottom-1 right-1 bg-[var(--clr-primary-container)] text-white rounded-full p-1 border-2 border-[var(--clr-bg)] glow-sm">
                        <span class="material-symbols-outlined text-[16px] msf">verified</span>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <div class="space-y-1">
            <h1 class="text-2xl font-bold tracking-tight text-on-surface"><?= htmlspecialchars($user['name'] ?? '') ?></h1>
            <div class="flex items-center justify-center gap-2">
                <span class="tag tag-role"><?= htmlspecialchars($user['role'] ?? '') ?></span>
                <span class="flex items-center text-[var(--clr-on-surface-variant)] text-sm">
                    <span class="material-symbols-outlined text-sm mr-1">location_on</span> <?= htmlspecialchars($user['location'] ?? '') ?: 'Not set' ?>
                </span>
            </div>
            <?php if ($isOwnProfile): ?>
            <div class="pt-2">
                <a href="edit-profile.php" class="text-[var(--clr-primary)] text-xs font-bold border border-[rgba(79,70,229,0.2)] px-3 py-1.5 rounded-full hover:bg-[rgba(79,70,229,0.1)] transition-all">Edit Profile</a>
            </div>
            <?php endif; ?>
        </div>
        <?php if (!$isOwnProfile): ?>
        <a href="messages.php?chat_with=<?= $userId ?>" class="btn btn-primary btn-full shadow-lg glow mt-2 inline-flex justify-center items-center">
            Connect
        </a>
        <?php endif; ?>
    </section>

    <section class="glass p-5 rounded-xl space-y-3 mt-8 reveal">
        <div class="flex justify-between items-center">
            <h2 class="section-label">Availability</h2>
            <div class="flex items-center gap-2 bg-[rgba(53,52,62,0.3)] px-2 py-1 rounded-full border border-[rgba(70,69,85,0.2)]">
                <span class="w-2 h-2 rounded-full bg-[var(--clr-tertiary)] shadow-[0_0_8px_rgba(255,182,149,0.5)]"></span>
                <span class="text-[10px] font-bold text-[var(--clr-tertiary)] uppercase">Open to work</span>
                <div class="w-8 h-4 bg-[var(--clr-primary-container)] rounded-full relative flex items-center px-0.5 cursor-pointer">
                    <div class="w-3 h-3 bg-white rounded-full ml-auto shadow-sm"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-8 reveal">
        <h2 class="section-label ml-1 mb-3">Bio</h2>
        <div class="glass p-5">
            <p class="text-[var(--clr-on-surface-variant)] text-sm leading-relaxed">
                <?= htmlspecialchars($user['bio'] ?? '') ?>
            </p>
        </div>
    </section>

    <section class="mt-8 reveal">
        <h2 class="section-label ml-1 mb-3">Skills</h2>
        <div class="flex flex-wrap gap-2">
            <?php foreach ($skills as $skill): ?>
            <span class="tag tag-role px-4 py-2 text-sm border border-[rgba(70,69,85,0.1)]"><?= htmlspecialchars($skill) ?></span>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="mt-8 reveal">
        <div class="flex justify-between items-center ml-1 mb-4">
            <h2 class="section-label">Projects Joined</h2>
        </div>
        <div class="grid grid-cols-1 gap-3">
            <?php if (!empty($joinedProjects)): ?>
                <?php foreach ($joinedProjects as $project): ?>
                <a href="startup-details.php?id=<?= $project['id'] ?>" class="glass p-4 flex items-center gap-4 lift cursor-pointer card-3d" data-tilt data-tilt-max="5">
                    <div class="w-12 h-12 rounded-lg bg-[var(--clr-primary-container)] flex items-center justify-center text-white">
                        <span class="material-symbols-outlined">terminal</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm font-bold"><?= htmlspecialchars($project['name']) ?></h3>
                        <p class="text-xs text-[var(--clr-on-surface-variant)]"><?= htmlspecialchars($project['tagline']) ?></p>
                    </div>
                    <span class="material-symbols-outlined text-outline text-sm">chevron_right</span>
                </a>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="glass p-6 text-center opacity-40 italic text-sm">No joined projects yet.</div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>

<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$pageTitle = "Collaborator - Edit Profile";
$activePage = "profile";
include '../includes/header.php';
include '../includes/navbar.php';
require_once '../includes/functions.php';

$user = get_user_by_id($conn, $_SESSION['user_id']);
?>

<main class="page page-overlay">
    <section class="mb-8 anim-fade-up">
        <h2 class="text-2xl font-bold tracking-tight">Edit Profile</h2>
        <p class="text-[var(--clr-on-surface-variant)] text-sm">Update your public identity and skills.</p>
    </section>

    <form class="space-y-6 reveal" action="../api/update_profile.php" method="POST" enctype="multipart/form-data">
        <div class="glass p-6 space-y-4">
            <div class="space-y-2">
                <label class="section-label">Full Name</label>
                <input class="input-field !pl-4" name="name" value="<?= htmlspecialchars($user['name']) ?>" type="text" required/>
            </div>
            <div class="space-y-2">
                <label class="section-label">Location</label>
                <input class="input-field !pl-4" name="location" value="<?= htmlspecialchars($user['location']) ?>" type="text" placeholder="San Francisco, CA"/>
            </div>
            <div class="space-y-2">
                <label class="section-label">Bio</label>
                <textarea class="input-field !pl-4 h-24 py-3" name="bio"><?= htmlspecialchars($user['bio']) ?></textarea>
            </div>
            <div class="space-y-2">
                <label class="section-label">Skills (Comma separated)</label>
                <input class="input-field !pl-4" name="skills" value="<?= htmlspecialchars($user['skills']) ?>" type="text" placeholder="React, Node, Python"/>
            </div>
            <div class="space-y-2">
                <label class="section-label">Profile Picture (Upload Image)</label>
                <input class="input-field !pl-4 !py-2 text-xs" name="avatar_file" type="file" accept="image/*"/>
                <input type="hidden" name="avatar" value="<?= htmlspecialchars($user['avatar'] ?? '') ?>"/>
                <?php if (!empty($user['avatar'])): ?>
                    <p class="text-xs text-[var(--clr-on-surface-variant)] mt-1">Current picture: <a href="<?= htmlspecialchars(get_avatar_url($user['avatar'] ?? '', $baseUrl)) ?>" target="_blank" class="text-primary underline">View</a></p>
                <?php endif; ?>
            </div>
        </div>

        <button class="btn btn-primary btn-full btn-lg glow" type="submit">
            Save Changes
        </button>
    </form>
</main>

<?php include '../includes/footer.php'; ?>

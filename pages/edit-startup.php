<?php
session_start();
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$startupId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$startup = null;

if ($startupId > 0) {
    $stmt = $conn->prepare("SELECT * FROM startups WHERE id = ?");
    $stmt->bind_param("i", $startupId);
    $stmt->execute();
    $startup = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

if (!$startup) {
    header("Location: dashboard.php");
    exit();
}

// Ensure the logged-in user is the founder
if (intval($_SESSION['user_id']) !== intval($startup['founder_id'])) {
    header("Location: dashboard.php");
    exit();
}

$pageTitle = "Edit Startup - " . htmlspecialchars($startup['name']);
$activePage = "dashboard";

include '../includes/header.php';
include '../includes/navbar.php';

$roles = get_startup_roles($conn, $startupId);
?>

<main class="page page-overlay pt-24 pb-32 max-w-2xl mx-auto space-y-8">
    <div class="flex items-center justify-between anim-fade-up">
        <div class="flex items-center gap-4">
            <a href="dashboard.php" class="icon-btn">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>
            <h2 class="text-2xl font-bold tracking-tight">Edit Startup</h2>
        </div>
        <button onclick="deleteStartup(<?= $startupId ?>)" class="btn btn-secondary !border-red-500/30 hover:!bg-red-500/10 !text-red-400 btn-sm gap-2">
            <span class="material-symbols-outlined text-sm">delete</span>
            Delete Startup
        </button>
    </div>

    <form class="space-y-6 reveal" action="../api/update_startup.php" method="POST">
        <input type="hidden" name="startup_id" value="<?= $startupId ?>"/>
        <input type="hidden" name="deleted_role_ids" id="deleted_role_ids" value=""/>

        <!-- Startup Profile Card -->
        <div class="glass p-6 space-y-4">
            <h3 class="section-label mb-2">Startup Details</h3>
            
            <div class="space-y-2">
                <label class="section-label" for="name">Startup Name</label>
                <input class="input-field !pl-4" id="name" name="name" type="text" value="<?= htmlspecialchars($startup['name']) ?>" required/>
            </div>
            
            <div class="space-y-2">
                <label class="section-label" for="tagline">Tagline</label>
                <input class="input-field !pl-4" id="tagline" name="tagline" type="text" value="<?= htmlspecialchars($startup['tagline']) ?>" required/>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="section-label" for="stage">Stage</label>
                    <select class="input-field !pl-4" id="stage" name="stage">
                        <option value="Pre-Seed" <?= $startup['stage'] === 'Pre-Seed' ? 'selected' : '' ?>>Pre-Seed</option>
                        <option value="Seed" <?= $startup['stage'] === 'Seed' ? 'selected' : '' ?>>Seed</option>
                        <option value="Series A" <?= $startup['stage'] === 'Series A' ? 'selected' : '' ?>>Series A</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="section-label" for="type">Type</label>
                    <select class="input-field !pl-4" id="type" name="type">
                        <option value="AI" <?= $startup['type'] === 'AI' ? 'selected' : '' ?>>AI</option>
                        <option value="Web3" <?= $startup['type'] === 'Web3' ? 'selected' : '' ?>>Web3</option>
                        <option value="Fintech" <?= $startup['type'] === 'Fintech' ? 'selected' : '' ?>>Fintech</option>
                        <option value="Infrastructure" <?= $startup['type'] === 'Infrastructure' ? 'selected' : '' ?>>Infrastructure</option>
                    </select>
                </div>
            </div>

            <div class="space-y-2">
                <label class="section-label" for="location">Location</label>
                <input class="input-field !pl-4" id="location" name="location" type="text" value="<?= htmlspecialchars($startup['location'] ?? 'Remote') ?>" required/>
            </div>

            <div class="space-y-2">
                <label class="section-label" for="description">Full Description</label>
                <textarea class="input-field !pl-4 h-32 py-3" id="description" name="description" required><?= htmlspecialchars($startup['description']) ?></textarea>
            </div>
        </div>

        <!-- Hiring Roles Section -->
        <div class="space-y-4 reveal">
            <div class="flex justify-between items-center">
                <h3 class="section-label">Hiring Roles</h3>
                <button type="button" onclick="addRoleRow()" class="text-primary text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">add</span> Add Role
                </button>
            </div>
            
            <div id="roles-container" class="space-y-3">
                <?php foreach ($roles as $role): ?>
                <div class="glass p-4 grid grid-cols-1 md:grid-cols-2 gap-3 relative role-row">
                    <input type="hidden" name="role_ids[]" value="<?= $role['id'] ?>"/>
                    
                    <div class="space-y-1">
                        <label class="text-[10px] text-outline uppercase tracking-wider font-bold">Role Name</label>
                        <input class="input-field !pl-4 !py-2 text-xs" name="roles[]" placeholder="Role (e.g. Lead Designer)" type="text" value="<?= htmlspecialchars($role['role_name']) ?>" required/>
                    </div>
                    
                    <div class="space-y-1 pr-10">
                        <label class="text-[10px] text-outline uppercase tracking-wider font-bold">Salary Range</label>
                        <input class="input-field !pl-4 !py-2 text-xs" name="salaries[]" placeholder="Salary (e.g. $120k)" type="text" value="<?= htmlspecialchars($role['salary_range']) ?>" required/>
                    </div>

                    <button type="button" onclick="deleteExistingRole(<?= $role['id'] ?>, this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-red-400 hover:text-red-300 w-8 h-8 rounded-lg flex items-center justify-center hover:bg-red-500/10 transition-colors" title="Remove Role">
                        <span class="material-symbols-outlined text-lg">delete</span>
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <button class="btn btn-primary btn-full btn-lg glow mt-8" type="submit">
            Save Changes
        </button>
    </form>
</main>

<script>
const deletedRoles = [];

function deleteExistingRole(roleId, buttonElement) {
    deletedRoles.push(roleId);
    document.getElementById('deleted_role_ids').value = deletedRoles.join(',');
    buttonElement.closest('.role-row').remove();
}

function addRoleRow() {
    const container = document.getElementById('roles-container');
    const div = document.createElement('div');
    div.className = 'glass p-4 grid grid-cols-1 md:grid-cols-2 gap-3 relative role-row animate-in fade-in slide-in-from-top-2 duration-300';
    div.innerHTML = `
        <input type="hidden" name="role_ids[]" value="new"/>
        <div class="space-y-1">
            <label class="text-[10px] text-outline uppercase tracking-wider font-bold">Role Name</label>
            <input class="input-field !pl-4 !py-2 text-xs" name="roles[]" placeholder="Role name" type="text" required/>
        </div>
        <div class="space-y-1 pr-10">
            <label class="text-[10px] text-outline uppercase tracking-wider font-bold">Salary Range</label>
            <input class="input-field !pl-4 !py-2 text-xs" name="salaries[]" placeholder="Salary" type="text" required/>
        </div>
        <button type="button" onclick="this.closest('.role-row').remove()" class="absolute right-3 top-1/2 -translate-y-1/2 text-outline hover:text-white w-8 h-8 rounded-lg flex items-center justify-center hover:bg-white/10 transition-colors" title="Remove Role">
            <span class="material-symbols-outlined text-lg">close</span>
        </button>
    `;
    container.appendChild(div);
}

async function deleteStartup(startupId) {
    if (!confirm("Are you sure you want to permanently delete this startup? All associated applications and roles will be deleted. This action cannot be undone.")) {
        return;
    }
    
    const formData = new FormData();
    formData.append('startup_id', startupId);
    
    try {
        const response = await fetch('../api/delete_startup.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        if (result.success) {
            showToast('Startup deleted successfully!', 'success');
            setTimeout(() => {
                window.location.href = 'dashboard.php';
            }, 1500);
        } else {
            showToast(result.message, 'error');
        }
    } catch (err) {
        console.error('Delete error:', err);
        showToast('An unexpected error occurred.', 'error');
    }
}
</script>

<?php include '../includes/footer.php'; ?>

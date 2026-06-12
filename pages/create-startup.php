<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$pageTitle = "Collaborator - Launch Startup";
$activePage = "dashboard";
include '../includes/header.php';
include '../includes/navbar.php';
?>

<main class="page page-overlay">
    <section class="mb-8 anim-fade-up">
        <h2 class="text-2xl font-bold tracking-tight">Launch new startup</h2>
        <p class="text-[var(--clr-on-surface-variant)] text-sm">Define your vision and start hiring.</p>
    </section>

    <form class="space-y-6 reveal" action="../api/create_startup.php" method="POST">
        <div class="glass p-6 space-y-4">
            <div class="space-y-2">
                <label class="section-label">Startup Name</label>
                <input class="input-field !pl-4" name="name" placeholder="e.g. Nexus AI" type="text" required/>
            </div>
            <div class="space-y-2">
                <label class="section-label">Tagline</label>
                <input class="input-field !pl-4" name="tagline" placeholder="Short description..." type="text" required/>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="section-label">Stage</label>
                    <select class="input-field !pl-4" name="stage">
                        <option value="Pre-Seed">Pre-Seed</option>
                        <option value="Seed">Seed</option>
                        <option value="Series A">Series A</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="section-label">Type</label>
                    <select class="input-field !pl-4" name="type">
                        <option value="AI">AI</option>
                        <option value="Web3">Web3</option>
                        <option value="Fintech">Fintech</option>
                        <option value="Infrastructure">Infrastructure</option>
                    </select>
                </div>
            </div>
            <div class="space-y-2">
                <label class="section-label">Full Description</label>
                <textarea class="input-field !pl-4 h-32 py-3" name="description" placeholder="What are you building?"></textarea>
            </div>
        </div>

        <div class="space-y-4 reveal">
            <div class="flex justify-between items-center">
                <h3 class="section-label">Hiring Roles</h3>
                <button type="button" onclick="addRoleRow()" class="text-primary text-xs font-bold">+ Add Role</button>
            </div>
            <div id="roles-container" class="space-y-3">
                <div class="glass p-4 grid grid-cols-2 gap-3 relative">
                    <input class="input-field !pl-4 !py-2 text-xs" name="roles[]" placeholder="Role (e.g. Lead Designer)" type="text" required/>
                    <input class="input-field !pl-4 !py-2 text-xs" name="salaries[]" placeholder="Salary (e.g. $120k)" type="text" required/>
                </div>
            </div>
        </div>

        <button class="btn btn-primary btn-full btn-lg glow mt-6" type="submit">
            Launch Startup
        </button>
    </form>
</main>

<script>
function addRoleRow() {
    const container = document.getElementById('roles-container');
    const div = document.createElement('div');
    div.className = 'glass p-4 grid grid-cols-2 gap-3 animate-in fade-in slide-in-from-top-2 duration-300';
    div.innerHTML = `
        <input class="input-field !pl-4 !py-2 text-xs" name="roles[]" placeholder="Role name" type="text" required/>
        <input class="input-field !pl-4 !py-2 text-xs" name="salaries[]" placeholder="Salary" type="text" required/>
    `;
    container.appendChild(div);
}
</script>

<?php include '../includes/footer.php'; ?>

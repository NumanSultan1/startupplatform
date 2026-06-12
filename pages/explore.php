<?php
$pageTitle = "Collaborator | Startup Ecosystem";
$activePage = "explore";
include '../includes/header.php';
include '../includes/navbar.php';
require_once '../includes/functions.php';

$search = isset($_GET['q']) ? $_GET['q'] : '';
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';

$query = "SELECT s.*, u.name as founder_name FROM startups s JOIN users u ON s.founder_id = u.id WHERE 1=1";
$params = [];
$types = "";

if ($search) {
    $query .= " AND (s.name LIKE ? OR s.tagline LIKE ? OR s.description LIKE ?)";
    $searchParam = "%$search%";
    $params = array_merge($params, [$searchParam, $searchParam, $searchParam]);
    $types .= "sss";
}

if ($filter && $filter !== 'All') {
    $query .= " AND s.type = ?";
    $params[] = $filter;
    $types .= "s";
}

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$startups = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<main class="page page-overlay">
    <!-- Search and Filters -->
    <section class="mb-8 anim-fade-up">
        <form action="explore.php" method="GET" class="input-wrap mb-6">
            <span class="material-symbols-outlined input-icon">search</span>
            <input class="input-field !pl-[52px]" name="q" placeholder="Search startups, tech, or roles..." type="text" value="<?= htmlspecialchars($search) ?>"/>
        </form>
        
        <div class="flex gap-2 overflow-x-auto no-scrollbar -mx-4 px-4 pb-2">
            <?php foreach(['All', 'AI', 'Web3', 'SaaS', 'Fintech', 'Infrastructure'] as $f): ?>
                <a href="explore.php?filter=<?= $f ?>&q=<?= urlencode($search) ?>" 
                   class="tag <?= ($filter == $f || (!$filter && $f == 'All')) ? 'tag-primary' : 'tag-tech' ?> py-2 px-4 whitespace-nowrap !rounded-full">
                    <?= $f ?>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Startup Listing -->
    <section class="space-y-4 reveal">
        <?php foreach ($startups as $startup): ?>
        <div class="glass p-5 lift group card-3d" data-tilt data-tilt-max="5">
            <div class="flex justify-between items-start mb-4">
                <div class="flex gap-4">
                    <div class="w-12 h-12 rounded-lg bg-[var(--clr-surface-container-highest)] flex items-center justify-center border border-[rgba(70,69,85,0.2)] overflow-hidden">
                        <?php if (!empty($startup['logo'])): ?>
                            <img src="<?= htmlspecialchars($startup['logo']) ?>" alt="<?= htmlspecialchars($startup['name'] ?? '') ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <span class="material-symbols-outlined text-[var(--clr-primary)] text-3xl msf">rocket_launch</span>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h3 class="text-on-surface font-bold text-lg leading-tight"><?= htmlspecialchars($startup['name'] ?? '') ?></h3>
                        <p class="text-[var(--clr-on-surface-variant)] text-sm mt-0.5"><?= htmlspecialchars($startup['tagline'] ?? '') ?></p>
                    </div>
                </div>
                <span class="tag tag-seed"><?= htmlspecialchars($startup['stage'] ?? '') ?></span>
            </div>
            <div class="space-y-3">
                <div class="flex flex-wrap gap-2">
                    <span class="tag tag-tech"><?= htmlspecialchars($startup['type'] ?? '') ?></span>
                    <span class="tag tag-tech"><?= htmlspecialchars($startup['location'] ?? '') ?: 'Remote' ?></span>
                </div>
            </div>
            <a href="startup-details.php?id=<?= $startup['id'] ?>" class="btn btn-secondary btn-full mt-5">
                View Details
            </a>
        </div>
        <?php endforeach; ?>
    </section>

    <!-- Bottom Promo -->
    <section class="grid grid-cols-2 gap-4 py-8 reveal">
        <div class="bg-[var(--clr-primary-container)] p-6 rounded-2xl flex flex-col justify-end min-h-[140px] relative overflow-hidden group shadow-lg">
            <span class="material-symbols-outlined text-[rgba(255,255,255,0.1)] absolute -top-2 -right-2 text-8xl">auto_awesome</span>
            <span class="text-4xl font-extrabold text-[var(--clr-on-primary-container)]"><?= count($startups) ?></span>
            <span class="text-[10px] font-bold uppercase tracking-widest text-[rgba(218,215,255,0.8)]">Startups Found</span>
        </div>
        <div class="space-y-4">
            <div class="glass p-4 rounded-2xl flex flex-col items-center justify-center text-center lift cursor-pointer"
                 onclick="alert('Quick Match activated! We will notify you as soon as a startup team role matches your profile skills.')">
                <span class="material-symbols-outlined text-[var(--clr-tertiary)] mb-1 animate-pulse">bolt</span>
                <span class="text-xs font-bold uppercase tracking-wider">Quick Apply</span>
            </div>
            <div class="glass p-4 rounded-2xl flex flex-col items-center justify-center text-center lift border-[rgba(79,70,229,0.2)] cursor-pointer"
                 onclick="alert('No startups bookmarked yet. Click the bookmark icon on any startup details page to add it to your favorites!')">
                <span class="material-symbols-outlined text-[var(--clr-primary)] mb-1 msf">star</span>
                <span class="text-xs font-bold uppercase tracking-wider">Favorites</span>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', getenv('APP_DEBUG') ? '1' : '0');

$pageTitle = "Collaborator | The Startup Collaboration Hub";
$activePage = "landing";
require_once 'includes/header.php';
include 'includes/navbar.php';
require_once 'includes/functions.php';

$foundersCount = get_founders_count($conn);
$startupsCount = get_startups_count($conn);
?>

<main class="page-overlay">
    <!-- Hero Section -->
    <section class="hero-grad px-6 pt-20 pb-16 flex flex-col items-center text-center anim-fade-up">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[rgba(65,63,130,0.3)] border border-[var(--clr-secondary-container)] text-[10px] font-bold uppercase tracking-widest text-[var(--clr-primary)] mb-6">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[var(--clr-primary)] opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-[var(--clr-primary)]"></span>
            </span>
            Now Live: StartupSync v2.0
        </div>
        <h1 class="mb-4 leading-tight">
            Build startups with the <span class="text-[var(--clr-primary)] text-glow">right people</span>
        </h1>
        <p class="text-[var(--clr-on-surface-variant)] text-lg mb-8 max-w-xs mx-auto">
            Find co-founders, developers, and designers in one place. Your next unicorn starts here.
        </p>
        <div class="flex flex-col w-full gap-4 max-w-xs">
            <a href="auth/login.php" class="btn btn-primary btn-lg glow">
                Get Started
            </a>
            <a href="pages/explore.php" class="btn btn-secondary btn-lg">
                Explore Startups
            </a>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-12 border-y border-[var(--clr-outline-variant)] opacity-20 overflow-hidden reveal">
        <div class="px-6 mb-8">
            <div class="grid grid-cols-2 gap-4">
                <div class="glass p-4 text-center card-3d" data-tilt>
                    <div class="text-2xl font-bold text-[var(--clr-primary)]"><?= number_format($foundersCount) ?>+</div>
                    <div class="section-label">Founders</div>
                </div>
                <div class="glass p-4 text-center card-3d" data-tilt>
                    <div class="text-2xl font-bold text-[var(--clr-primary)]"><?= number_format($startupsCount) ?>+</div>
                    <div class="section-label">Startups</div>
                </div>
            </div>
        </div>
        <div class="anim-scroll px-6 gap-8 opacity-40">
            <div class="flex items-center gap-2 grayscale hover:grayscale-0 transition-all">
                <span class="material-symbols-outlined text-4xl">bolt</span>
                <span class="font-bold text-xl tracking-tighter">FLARE</span>
            </div>
            <div class="flex items-center gap-2 grayscale hover:grayscale-0 transition-all">
                <span class="material-symbols-outlined text-4xl">deployed_code</span>
                <span class="font-bold text-xl tracking-tighter">NEXUS</span>
            </div>
            <div class="flex items-center gap-2 grayscale hover:grayscale-0 transition-all">
                <span class="material-symbols-outlined text-4xl">layers</span>
                <span class="font-bold text-xl tracking-tighter">STACK</span>
            </div>
            <div class="flex items-center gap-2 grayscale hover:grayscale-0 transition-all">
                <span class="material-symbols-outlined text-4xl">hub</span>
                <span class="font-bold text-xl tracking-tighter">ORBIT</span>
            </div>
            <!-- Duplicate for scroll -->
            <div class="flex items-center gap-2 grayscale hover:grayscale-0 transition-all">
                <span class="material-symbols-outlined text-4xl">bolt</span>
                <span class="font-bold text-xl tracking-tighter">FLARE</span>
            </div>
            <div class="flex items-center gap-2 grayscale hover:grayscale-0 transition-all">
                <span class="material-symbols-outlined text-4xl">deployed_code</span>
                <span class="font-bold text-xl tracking-tighter">NEXUS</span>
            </div>
        </div>
    </section>

    <!-- How it Works -->
    <section class="px-6 py-20 reveal">
        <h2 class="mb-12">How it Works</h2>
        <div class="space-y-12 relative">
            <div class="absolute left-6 top-8 bottom-8 w-[1px] bg-[var(--clr-outline-variant)] opacity-20"></div>
            
            <div class="flex gap-6 relative">
                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-[var(--clr-primary-container)] flex items-center justify-center z-10 border-4 border-[var(--clr-bg)] glow-sm">
                    <span class="text-[var(--clr-on-primary-container)] font-bold">1</span>
                </div>
                <div>
                    <h3 class="mb-2">Post idea</h3>
                    <p class="text-[var(--clr-on-surface-variant)]">Share your vision, stack, and what roles you are looking to fill.</p>
                </div>
            </div>

            <div class="flex gap-6 relative">
                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-[var(--clr-surface-container)] flex items-center justify-center z-10 border-4 border-[var(--clr-bg)] text-[var(--clr-primary)] border-[rgba(195,192,255,0.3)]">
                    <span class="font-bold">2</span>
                </div>
                <div>
                    <h3 class="mb-2">Find collaborators</h3>
                    <p class="text-[var(--clr-on-surface-variant)]">Our smart matching algorithm connects you with high-signal partners.</p>
                </div>
            </div>

            <div class="flex gap-6 relative">
                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-[var(--clr-surface-container)] flex items-center justify-center z-10 border-4 border-[var(--clr-bg)] text-[var(--clr-primary)] border-[rgba(195,192,255,0.3)]">
                    <span class="font-bold">3</span>
                </div>
                <div>
                    <h3 class="mb-2">Build together</h3>
                    <p class="text-[var(--clr-on-surface-variant)]">Secure your IP and start developing your MVP with a dedicated team.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Bento -->
    <section class="px-6 py-20 bg-[rgba(14,13,22,0.5)] reveal">
        <div class="text-center mb-12">
            <span class="section-label text-[var(--clr-primary)] block mb-2">The Platform</span>
            <h2>Everything you need</h2>
        </div>
        <div class="grid grid-cols-1 gap-4">
            <div class="glass p-6 card-3d" data-tilt>
                <div class="w-10 h-10 rounded-lg bg-[rgba(195,192,255,0.1)] border border-[rgba(195,192,255,0.2)] flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-[var(--clr-primary)]">auto_awesome</span>
                </div>
                <h3 class="text-lg mb-2">Smart matching</h3>
                <p class="text-sm text-[var(--clr-on-surface-variant)] mb-4">We analyze 50+ data points to match you with compatible partners.</p>
                <div class="w-full h-32 rounded-lg bg-[var(--clr-surface-container-high)] overflow-hidden relative border border-[rgba(70,69,85,0.1)]">
                    <div class="absolute inset-0 flex items-center justify-center opacity-30">
                        <span class="material-symbols-outlined text-4xl scale-[3] text-[var(--clr-primary)]">insights</span>
                    </div>
                </div>
            </div>

            <div class="glass p-6 card-3d" data-tilt>
                <div class="w-10 h-10 rounded-lg bg-[rgba(255,182,149,0.1)] border border-[rgba(255,182,149,0.2)] flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-[var(--clr-tertiary)]">dashboard_customize</span>
                </div>
                <h3 class="text-lg mb-2">Startup profiles</h3>
                <p class="text-sm text-[var(--clr-on-surface-variant)] mb-4">High-fidelity showcase for your vision and technical requirements.</p>
                <div class="w-full h-32 bg-[var(--clr-surface-container-high)] rounded-lg border border-[rgba(70,69,85,0.1)] overflow-hidden">
                    <img class="w-full h-full object-cover opacity-50" src="https://images.unsplash.com/photo-1551288049-bbbda5366392?auto=format&fit=crop&q=80&w=500" alt="Dashboard">
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="px-6 py-20 reveal">
        <h2 class="mb-12 text-center">Built on Sync</h2>
        <div class="flex flex-col gap-6">
            <div class="glass p-6 relative card-3d" data-tilt>
                <span class="material-symbols-outlined text-[rgba(195,192,255,0.2)] text-6xl absolute top-4 right-4">format_quote</span>
                <p class="italic text-[var(--clr-on-surface-variant)] mb-6 relative z-10">"Found my co-founder here in just 3 days. The quality of talent on this platform is surgical."</p>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full border-2 border-[rgba(195,192,255,0.2)] bg-[var(--clr-surface-container)]"></div>
                    <div>
                        <div class="font-bold text-sm">Marcus Chen</div>
                        <div class="text-[10px] section-label">CTO @ FlowState</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="px-6 py-12 reveal">
        <div class="bg-[var(--clr-primary-container)] p-8 rounded-3xl text-center glow">
            <h2 class="text-[var(--clr-on-primary-container)] mb-4">Ready to sync?</h2>
            <p class="text-[rgba(218,215,255,0.8)] mb-8">Join the fastest growing network of high-caliber founders.</p>
            <a href="auth/login.php" class="btn btn-primary btn-full btn-lg bg-[var(--clr-on-primary-container)] text-[var(--clr-primary-container)]">
                Launch Your Startup
            </a>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
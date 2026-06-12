<?php
$pageTitle = "Collaborator - Join the Ecosystem";
$activePage = "signup";
include '../includes/header.php';
?>

<body class="bg-background text-on-surface selection:bg-primary-container selection:text-on-primary-container">
<canvas id="three-canvas"></canvas>

<main class="min-h-screen flex flex-col justify-center items-center px-4 py-12 z1 relative">
    <!-- Signup Card -->
    <div class="w-full max-w-[440px] glass p-8 shadow-2xl anim-fade-up card-3d" data-tilt data-tilt-max="5">
        <div class="flex flex-col items-center mb-8">
            <div class="w-12 h-12 bg-primary-container flex items-center justify-center rounded-lg mb-4 glow">
                <span class="material-symbols-outlined text-on-primary-container text-3xl msf">person_add</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-on-surface">Join Collaborator</h1>
            <p class="text-on-surface-variant text-sm mt-1">Start building or collaborating today.</p>
        </div>

        <form class="space-y-5" action="signup_process.php" method="POST">
            <?php if (isset($_SESSION['error'])): ?>
                <div class="p-3 bg-[rgba(255,180,171,0.1)] border border-[var(--clr-error)] text-[var(--clr-error)] text-xs font-bold rounded-lg mb-4">
                    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="section-label" for="name">Full Name</label>
                    <div class="input-wrap">
                        <span class="material-symbols-outlined input-icon">badge</span>
                        <input class="input-field !pl-[52px]" id="name" name="name" placeholder="Name" type="text" required/>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="section-label" for="role">Role</label>
                    <select class="input-field !pl-4" id="role" name="role" required>
                        <option value="Developer">Developer</option>
                        <option value="Designer">Designer</option>
                        <option value="Founder">Founder</option>
                        <option value="Product Manager">Product Manager</option>
                    </select>
                </div>
            </div>

            <div class="space-y-2">
                <label class="section-label" for="email">Email Address</label>
                <div class="input-wrap">
                    <span class="material-symbols-outlined input-icon">mail</span>
                    <input class="input-field !pl-[52px]" id="email" name="email" placeholder="Email" type="email" required/>
                </div>
            </div>

            <div class="space-y-2">
                <label class="section-label" for="password">Password</label>
                <div class="input-wrap">
                    <span class="material-symbols-outlined input-icon">lock</span>
                    <input class="input-field !pl-[52px]" id="password" name="password" placeholder="Password" type="password" required/>
                </div>
            </div>

            <button class="btn btn-primary btn-full shadow-lg mt-4" type="submit">
                Create Account
            </button>
        </form>

        <p class="text-center text-sm text-on-surface-variant mt-8">
            Already have an account? 
            <a class="text-primary font-bold hover:underline ml-1" href="login.php">Login</a>
        </p>
    </div>
</main>

<script src="../assets/js/tilt3d.js"></script>
<script src="../assets/js/three-bg.js"></script>
</body>
</html>

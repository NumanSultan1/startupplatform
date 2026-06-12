<?php
$pageTitle = "Collaborator - Login";
$activePage = "login";
include '../includes/header.php';
?>

<body class="bg-background text-on-surface selection:bg-primary-container selection:text-on-primary-container">
<canvas id="three-canvas"></canvas>

<main class="min-h-screen flex flex-col justify-center items-center px-4 z1 relative">
    <!-- Login Card -->
    <div class="w-full max-w-[400px] glass p-8 shadow-2xl anim-fade-up card-3d" data-tilt data-tilt-max="10">
        <!-- Brand Header -->
        <div class="flex flex-col items-center mb-8">
            <div class="w-12 h-12 bg-primary-container flex items-center justify-center rounded-lg mb-4 glow">
                <span class="material-symbols-outlined text-on-primary-container text-3xl msf">terminal</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tighter text-on-surface">Collaborator</h1>
            <p class="text-on-surface-variant text-sm mt-1">Sign in to your dashboard</p>
        </div>

        <!-- DB STATUS -->
        <?php
            require_once '../config/db.php';
            $check = ($conn) ? true : false;
        ?>
        <div class="mb-6 flex flex-col items-center">
            <span class="text-[10px] font-bold uppercase tracking-widest <?= $check ? 'text-green-500' : 'text-red-500' ?>">
                ● DB System: <?= $check ? 'Online' : 'Offline' ?>
            </span>
        </div>

        <form class="space-y-5" action="login_process.php" method="POST">
            <?php if (isset($_SESSION['error'])): ?>
                <div class="p-3 bg-[rgba(255,180,171,0.1)] border border-[var(--clr-error)] text-[var(--clr-error)] text-xs font-bold rounded-lg mb-4">
                    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
            <!-- Email Input -->
            <div class="space-y-2">
                <label class="section-label" for="email">Email Address</label>
                <div class="input-wrap">
                    <span class="material-symbols-outlined input-icon">mail</span>
                    <input class="input-field !pl-[52px]" id="email" name="email" placeholder="Email" type="email" required/>
                </div>
            </div>

            <!-- Password Input -->
            <div class="space-y-2">
                <div class="flex justify-between items-center">
                    <label class="section-label" for="password">Password</label>
                    <a class="text-[11px] font-semibold text-primary hover:underline" href="#">Forgot password?</a>
                </div>
                <div class="input-wrap">
                    <span class="material-symbols-outlined input-icon">lock</span>
                    <input class="input-field !pl-[52px]" id="password" name="password" placeholder="Password" type="password" required/>
                </div>
            </div>

            <!-- Login Button -->
            <button class="btn btn-primary btn-full shadow-lg mt-2" type="submit">
                Login
            </button>
        </form>

        <!-- Divider -->
        <div class="relative my-8">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-[rgba(70,69,85,0.2)]"></div>
            </div>
            <div class="relative flex justify-center text-xs uppercase tracking-widest">
                <span class="bg-[rgba(31,31,40,1)] px-4 text-outline font-bold">OR</span>
            </div>
        </div>

        <!-- Google Login -->
        <button class="btn btn-secondary btn-full gap-3 border-[rgba(79,70,229,0.3)]" type="button">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"></path>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"></path>
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"></path>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.66l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"></path>
            </svg>
            Login with Google
        </button>

        <!-- Signup Footer -->
        <p class="text-center text-sm text-on-surface-variant mt-8">
            Don't have an account? 
            <a class="text-primary font-bold hover:underline ml-1" href="signup.php">Create one</a>
        </p>
    </div>
</main>

<script src="../assets/js/tilt3d.js"></script>
<script src="../assets/js/three-bg.js"></script>
</body>
</html>

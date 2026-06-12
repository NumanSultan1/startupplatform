<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
/**
 * includes/header.php
 * Shared HTML <head> — include at top of every page
 * Usage: include 'includes/header.php';
 * Set $pageTitle and $activePage before including
 */
$pageTitle  = $pageTitle  ?? 'Collaborator — Build Startups Together';
$activePage = $activePage ?? '';

// Determine dynamic relative base URL depending on current folder
$currentDir = basename(dirname($_SERVER['PHP_SELF']));
if (in_array($currentDir, ['pages', 'auth', 'api'])) {
    $baseUrl = '..';
} else {
    $baseUrl = '.';
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="description" content="Collaborator — Find co-founders, developers, and designers. Build your next unicorn startup here."/>
<title><?= htmlspecialchars($pageTitle) ?></title>

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

<!-- Tailwind CDN with custom config -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
tailwind.config = {
  darkMode:'class',
  theme:{extend:{
    colors:{
      'primary':'#c3c0ff','primary-container':'#4f46e5',
      'on-primary':'#1d00a5','on-primary-container':'#dad7ff',
      'secondary':'#c3c0ff','secondary-container':'#413f82',
      'on-secondary':'#2a276a','on-secondary-container':'#b0aef9',
      'tertiary':'#ffb695','tertiary-container':'#a44100',
      'on-tertiary':'#571f00','on-tertiary-container':'#ffd2be',
      'background':'#13121b','surface':'#13121b',
      'surface-dim':'#13121b','surface-bright':'#393842',
      'surface-container-lowest':'#0e0d16','surface-container-low':'#1b1b24',
      'surface-container':'#1f1f28','surface-container-high':'#2a2933',
      'surface-container-highest':'#35343e','surface-variant':'#35343e',
      'on-surface':'#e4e1ee','on-surface-variant':'#c7c4d8',
      'outline':'#918fa1','outline-variant':'#464555',
      'error':'#ffb4ab','error-container':'#93000a',
      'on-error':'#690005','on-error-container':'#ffdad6',
      'primary-fixed':'#e2dfff','primary-fixed-dim':'#c3c0ff',
      'inverse-primary':'#4d44e3','inverse-surface':'#e4e1ee',
      'inverse-on-surface':'#302f39','surface-tint':'#c3c0ff',
    },
    fontFamily:{headline:['Inter'],display:['Inter'],body:['Inter'],label:['Inter']},
    borderRadius:{DEFAULT:'0.25rem',lg:'0.5rem',xl:'0.75rem',full:'9999px'},
  }}
};
</script>

<!-- Design System -->
<link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/design-system.css"/>

<!-- Three.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<!-- Global Toast Script -->
<script src="<?= $baseUrl ?>/assets/js/toast.js"></script>
</head>

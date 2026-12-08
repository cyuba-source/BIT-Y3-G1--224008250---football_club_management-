<?php
$pageTitle = $pageTitle ?? 'Football Club Management';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Football Club</title>
    <link rel="stylesheet" href="assets/css/style.css?v=10">
    <script src="assets/js/app.js" defer></script>
</head>
<body class="<?= in_array($pageTitle, ['Login', 'Register'], true) ? 'auth-page' : 'app-page' ?>">
<header class="topbar">
    <a class="brand" href="<?= !empty($_SESSION['user_id']) ? 'dashboard.php' : 'login.php' ?>">
        <span class="brand-mark" aria-hidden="true">⚽</span>
        <span>Football <strong>Club</strong></span>
    </a>
    <?php if (!empty($_SESSION['user_id'])): ?>
    <?php
    $seasonStartYear = (int) date('Y') - ((int) date('n') < 7 ? 1 : 0);
    $seasonLabel = $seasonStartYear . '/' . substr((string) ($seasonStartYear + 1), -2);
    ?>
    <div class="season-pill" aria-label="Current season <?= e($seasonLabel) ?>">
        <span class="season-ball" aria-hidden="true">⚽</span>
        <span class="season-copy"><small>CLUB SEASON</small><strong><?= e($seasonLabel) ?></strong></span>
    </div>
    <div class="account-pill">
        <span class="account-avatar" aria-hidden="true">FC</span>
        <span><?= e($_SESSION['username'] ?? 'Club staff') ?></span>
    </div>
    <?php endif; ?>
</header>
<?php if (!empty($_SESSION['user_id'])): ?>
<aside class="sidebar">
    <p class="sidebar-label">CLUB MENU</p>
    <nav class="sidebar-nav" aria-label="Main navigation">
        <a class="<?= $pageTitle === 'Dashboard' ? 'active' : '' ?>" <?= $pageTitle === 'Dashboard' ? 'aria-current="page"' : '' ?> href="dashboard.php"><span class="sidebar-icon" aria-hidden="true">▦</span>Dashboard</a>
        <a class="<?= $pageTitle === 'Players' ? 'active' : '' ?>" <?= $pageTitle === 'Players' ? 'aria-current="page"' : '' ?> href="players.php"><span class="sidebar-icon" aria-hidden="true">♟</span>Players</a>
        <a class="<?= $pageTitle === 'Matches' ? 'active' : '' ?>" <?= $pageTitle === 'Matches' ? 'aria-current="page"' : '' ?> href="matches.php"><span class="sidebar-icon" aria-hidden="true">⚽</span>Matches</a>
        <a class="<?= $pageTitle === 'Trainings' ? 'active' : '' ?>" <?= $pageTitle === 'Trainings' ? 'aria-current="page"' : '' ?> href="trainings.php"><span class="sidebar-icon" aria-hidden="true">◷</span>Trainings</a>
    </nav>
    <a class="sidebar-logout" href="logout.php"><span class="sidebar-icon" aria-hidden="true">↪</span>Log out</a>
</aside>
<?php endif; ?>
<main class="container">
<?php show_flash(); ?>

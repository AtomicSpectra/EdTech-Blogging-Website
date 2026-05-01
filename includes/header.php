<?php
$db = getDB();
$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' — ' : '' ?><?= SITE_NAME ?></title>
    <meta name="description" content="<?= isset($pageDesc) ? sanitize($pageDesc) : SITE_TAGLINE ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Source+Serif+4:ital,opsz,wght@0,8..60,300;0,8..60,400;1,8..60,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="header-top">
        <div class="container">
            <div class="header-meta">
                <span class="header-date"><?= date('l, F j, Y') ?></span>
                <div class="header-actions">
                    <?php if (isLoggedIn()): ?>
                        <?php if (isAdmin()): ?>
                            <a href="<?= SITE_URL ?>/admin/" class="btn-link">Dashboard</a>
                        <?php endif; ?>
                        <a href="<?= SITE_URL ?>/logout.php" class="btn-link">Sign Out</a>
                    <?php else: ?>
                        <a href="<?= SITE_URL ?>/login.php" class="btn-link">Sign In</a>
                        <a href="<?= SITE_URL ?>/register.php" class="btn-primary-sm">Join</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="header-brand">
        <div class="container">
            <div class="brand-center">
                <a href="<?= SITE_URL ?>/index.php" class="site-logo">
                    <span class="logo-ink">✒</span>
                    <?= SITE_NAME ?>
                </a>
            </div>
        </div>
    </div>

    <nav class="main-nav">
        <div class="container">
            <ul class="nav-list">
                <li><a href="<?= SITE_URL ?>/index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Home</a></li>
                <?php foreach ($categories as $cat): ?>
                <li><a href="<?= SITE_URL ?>/category.php?slug=<?= $cat['slug'] ?>"><?= sanitize($cat['name']) ?></a></li>
                <?php endforeach; ?>
                <li><a href="<?= SITE_URL ?>/about.php" class="<?= $currentPage === 'about.php' ? 'active' : '' ?>">About</a></li>
            </ul>
        </div>
    </nav>
</header>

<main class="site-main">

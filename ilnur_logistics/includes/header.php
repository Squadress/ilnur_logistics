<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="<?= e(current_lang()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? SITE_NAME) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="bg-glow bg-glow-1"></div>
<div class="bg-glow bg-glow-2"></div>
<header class="site-header">
    <div class="container nav-wrap">
        <a href="<?= BASE_URL ?>/index.php" class="logo">
            <span class="logo-badge">IL</span>
            <div>
                <strong>ILNUR Logistics</strong>
                <small><?= t('smart_cargo_tracking') ?></small>
            </div>
        </a>
        <nav class="main-nav">
            <a href="<?= BASE_URL ?>/index.php"><?= t('home') ?></a>
            <a href="<?= BASE_URL ?>/tracking.php"><?= t('tracking') ?></a>
            <a href="<?= BASE_URL ?>/about.php"><?= t('about') ?></a>
            <a href="<?= BASE_URL ?>/contacts.php"><?= t('contacts') ?></a>
            <a href="<?= BASE_URL ?>/admin/login.php" class="nav-admin"><?= t('admin_panel') ?></a>
        </nav>
        <div class="lang-switcher">
            <a href="<?= lang_url('ru') ?>" class="<?= current_lang() === 'ru' ? 'active' : '' ?>">RU</a>
            <a href="<?= lang_url('kk') ?>" class="<?= current_lang() === 'kk' ? 'active' : '' ?>">KZ</a>
            <a href="<?= lang_url('en') ?>" class="<?= current_lang() === 'en' ? 'active' : '' ?>">EN</a>
        </div>
    </div>
</header>
<main>

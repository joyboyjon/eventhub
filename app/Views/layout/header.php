<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'EventHub') ?> | EventHub</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="<?= e(url('home')) ?>" class="logo">Event<span>Hub</span></a>

        <button type="button" class="menu-toggle" data-menu-toggle aria-label="Meniu" aria-expanded="false">&#9776;</button>

        <nav class="main-nav" data-menu>
            <a href="<?= e(url('home')) ?>">Acasă</a>
            <a href="<?= e(url('events')) ?>">Evenimente</a>

            <?php if ($currentUser !== null && $currentUser['role'] === 'participant'): ?>
                <a href="<?= e(url('tickets', 'mine')) ?>">Biletele mele</a>
            <?php endif; ?>

            <?php if ($currentUser !== null && $currentUser['role'] === 'organizer'): ?>
                <a href="<?= e(url('events', 'mine')) ?>">Evenimentele mele</a>
            <?php endif; ?>

            <?php if ($currentUser !== null && $currentUser['role'] === 'admin'): ?>
                <a href="<?= e(url('admin', 'pending')) ?>">Aprobări</a>
            <?php endif; ?>

            <?php if ($currentUser === null): ?>
                <a href="<?= e(url('auth', 'login')) ?>">Autentificare</a>
                <a href="<?= e(url('auth', 'register')) ?>" class="btn btn-small">Creează cont</a>
            <?php else: ?>
                <span class="nav-user">
                    <?= e($currentUser['name']) ?>
                    <span class="badge"><?= e(role_label($currentUser['role'])) ?></span>
                </span>
                <form action="<?= e(url('auth', 'logout')) ?>" method="post" class="inline-form">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn-link">Ieșire</button>
                </form>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container page">
    <?php if ($flash !== null): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>
<section class="auth-card">
    <h1>Autentificare</h1>

    <?php if (isset($errors['general'])): ?>
        <div class="alert alert-error"><?= e($errors['general']) ?></div>
    <?php endif; ?>

    <form action="<?= e(url('auth', 'login')) ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Parolă</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="btn btn-full">Intră în cont</button>
    </form>

    <p class="auth-switch">
        Nu ai cont? <a href="<?= e(url('auth', 'register')) ?>">Creează unul</a>
    </p>
</section>
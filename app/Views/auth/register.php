<section class="auth-card">
    <h1>Creează cont</h1>

    <form action="<?= e(url('auth', 'register')) ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="name">Nume complet</label>
            <input type="text" id="name" name="name" value="<?= e($old['name']) ?>" required>
            <?= field_error($errors, 'name') ?>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" required>
            <?= field_error($errors, 'email') ?>
        </div>

        <div class="form-group">
            <label for="password">Parolă (minimum 8 caractere)</label>
            <input type="password" id="password" name="password" required>
            <?= field_error($errors, 'password') ?>
        </div>

        <div class="form-group">
            <label for="password_confirm">Confirmă parola</label>
            <input type="password" id="password_confirm" name="password_confirm" required>
            <?= field_error($errors, 'password_confirm') ?>
        </div>

        <div class="form-group">
            <label>Tip de cont</label>
            <label class="radio-option">
                <input type="radio" name="role" value="participant" <?= $old['role'] === 'participant' ? 'checked' : '' ?>>
                Participant
            </label>
            <label class="radio-option">
                <input type="radio" name="role" value="organizer" <?= $old['role'] === 'organizer' ? 'checked' : '' ?>>
                Organizator
            </label>
            <?= field_error($errors, 'role') ?>
        </div>

        <button type="submit" class="btn btn-full">Creează contul</button>
    </form>

    <p class="auth-switch">
        Ai deja cont? <a href="<?= e(url('auth', 'login')) ?>">Autentifică-te</a>
    </p>
</section>
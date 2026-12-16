<section class="hero">
    <h1>Descoperă evenimentele din orașul tău</h1>
    <p>Concerte, workshop-uri, conferințe și multe altele. Rezervă-ți biletul în câteva secunde.</p>

    <?php if ($currentUser !== null): ?>
        <p class="hero-note">
            Ești autentificat ca <strong><?= e($currentUser['name']) ?></strong>
            (<?= e(role_label($currentUser['role'])) ?>).
        </p>
    <?php endif; ?>
</section>
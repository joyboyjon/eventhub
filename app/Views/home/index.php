<section class="hero">
    <h1>Descoperă evenimentele din orașul tău</h1>
    <p>Concerte, workshop-uri, conferințe și multe altele. Rezervă-ți biletul în câteva secunde.</p>
</section>

<section>
    <div class="section-header">
        <h2>Evenimente în curând</h2>
        <a href="<?= e(url('events')) ?>">Vezi toate evenimentele &rarr;</a>
    </div>

    <?php if ($events === []): ?>
        <p class="empty-state">Momentan nu există evenimente programate.</p>
    <?php else: ?>
        <div class="event-grid">
            <?php foreach ($events as $event): ?>
                <?php require __DIR__ . '/../events/_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
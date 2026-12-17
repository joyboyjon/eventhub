<?php if ($featured === []): ?>
    <section class="hero">
        <h1>Descoperă evenimentele din orașul tău</h1>
        <p>Concerte, workshop-uri, conferințe și multe altele. Rezervă-ți biletul în câteva secunde.</p>
    </section>
<?php else: ?>
    <section class="carousel" data-carousel aria-label="Evenimente recomandate">
        <?php foreach ($featured as $index => $event): ?>
            <article class="carousel-slide<?= $index === 0 ? ' is-active' : '' ?>">
                <img src="<?= e($event['image']) ?>" alt="">
                <div class="carousel-caption">
                    <span class="category-badge" style="background-color: <?= e($event['category_color']) ?>">
                        <?= e($event['category_name']) ?>
                    </span>
                    <h2><?= e($event['title']) ?></h2>
                    <p><?= e(format_date($event['event_date'])) ?> &middot; <?= e($event['location']) ?>, <?= e($event['city']) ?></p>
                    <a href="<?= e(url('events', 'show', ['id' => $event['id']])) ?>" class="btn">Vezi detalii</a>
                </div>
            </article>
        <?php endforeach; ?>

        <?php if (count($featured) > 1): ?>
            <button type="button" class="carousel-arrow carousel-prev" data-carousel-prev aria-label="Evenimentul anterior">&#8249;</button>
            <button type="button" class="carousel-arrow carousel-next" data-carousel-next aria-label="Evenimentul următor">&#8250;</button>

            <div class="carousel-dots">
                <?php foreach ($featured as $index => $event): ?>
                    <button type="button" class="carousel-dot<?= $index === 0 ? ' is-active' : '' ?>"
                            data-carousel-dot aria-label="Evenimentul <?= e($index + 1) ?>"></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>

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
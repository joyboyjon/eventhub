<?php /* Cardul unui eveniment, folosit pe prima pagina si in lista de evenimente. */ ?>
<article class="event-card">
    <a href="<?= e(url('events', 'show', ['id' => $event['id']])) ?>" class="event-card-image">
        <img src="<?= e($event['image']) ?>" alt="<?= e($event['title']) ?>">
        <span class="category-badge" style="background-color: <?= e($event['category_color']) ?>">
            <?= e($event['category_name']) ?>
        </span>
    </a>

    <div class="event-card-body">
        <p class="event-card-date"><?= e(format_date($event['event_date'])) ?> &middot; <?= e($event['city']) ?></p>
        <h3>
            <a href="<?= e(url('events', 'show', ['id' => $event['id']])) ?>"><?= e($event['title']) ?></a>
        </h3>

        <div class="event-card-footer">
            <span class="event-card-price">de la <?= e(format_price($event['base_price'])) ?></span>
            <?php if (seats_left($event) === 0): ?>
                <span class="seats seats-none">Sold out</span>
            <?php elseif (seats_left($event) <= 5): ?>
                <span class="seats seats-few">Ultimele <?= e(seats_left($event)) ?> locuri</span>
            <?php else: ?>
                <span class="seats"><?= e(seats_left($event)) ?> locuri</span>
            <?php endif; ?>
        </div>
    </div>
</article>
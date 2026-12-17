<?php
$seatsLeft = seats_left($event);
$occupancy = (int) round((int) $event['tickets_sold'] / (int) $event['capacity'] * 100);
?>

<?php if ($event['status'] === 'pending'): ?>
    <div class="alert alert-info">Acest eveniment așteaptă aprobarea unui administrator și nu este încă public.</div>
<?php elseif ($event['status'] === 'rejected'): ?>
    <div class="alert alert-error">
        Evenimentul a fost respins. Motiv: <?= e($event['rejection_reason']) ?>
    </div>
<?php endif; ?>

<article class="event-detail">
    <div class="event-detail-main">
        <img src="<?= e($event['image']) ?>" alt="<?= e($event['title']) ?>" class="event-detail-image">

        <span class="category-badge" style="background-color: <?= e($event['category_color']) ?>">
            <?= e($event['category_name']) ?>
        </span>
        <h1><?= e($event['title']) ?></h1>
        <p class="event-organizer">Organizat de <?= e($event['organizer_name']) ?></p>

        <div class="event-description">
            <?= nl2br(e($event['description'])) ?>
        </div>
    </div>

    <aside class="event-detail-info">
        <dl>
            <dt>Data</dt>
            <dd><?= e(format_date($event['event_date'])) ?></dd>

            <dt>Locație</dt>
            <dd><?= e($event['location']) ?>, <?= e($event['city']) ?></dd>

            <dt>Preț bilet standard</dt>
            <dd><?= e(format_price($event['base_price'])) ?></dd>

            <dt>Locuri</dt>
            <dd>
                <?= e($seatsLeft) ?> libere din <?= e($event['capacity']) ?>
                <div class="progress" title="<?= e($occupancy) ?>% ocupat">
                    <div class="progress-bar" style="width: <?= e($occupancy) ?>%"></div>
                </div>
            </dd>
        </dl>

        <?php if ($isPast): ?>
            <p class="ticket-note">Acest eveniment s-a încheiat.</p>
        <?php elseif ($seatsLeft === 0): ?>
            <p class="ticket-note ticket-note-full">Sold out: nu mai sunt locuri disponibile.</p>
        <?php elseif ($event['status'] !== 'approved'): ?>
            <p class="ticket-note">Biletele se pun în vânzare după aprobarea evenimentului.</p>
        <?php elseif ($currentUser === null): ?>
            <p class="ticket-note">
                <a href="<?= e(url('auth', 'login')) ?>">Autentifică-te</a> ca participant pentru a cumpăra bilete.
            </p>
        <?php elseif ($currentUser['role'] !== 'participant'): ?>
            <p class="ticket-note">Doar conturile de participant pot cumpăra bilete.</p>
        <?php else: ?>
            <form action="<?= e(url('tickets', 'buy', ['event_id' => $event['id']])) ?>" method="post" class="buy-form">
                <?= csrf_field() ?>
                <p class="buy-form-title">Alege tipul de bilet</p>

                <?php foreach ($ticketOptions as $index => $option): ?>
                    <label class="ticket-option">
                        <input type="radio" name="type" value="<?= e($option->getType()) ?>" <?= $index === 0 ? 'checked' : '' ?>>
                        <span class="ticket-option-body">
                            <span class="ticket-option-head">
                                <strong><?= e($option->getLabel()) ?></strong>
                                <span><?= e(format_price($option->getPrice())) ?></span>
                            </span>
                            <span class="ticket-option-desc"><?= e($option->getDescription()) ?></span>
                        </span>
                    </label>
                <?php endforeach; ?>

                <button type="submit" class="btn btn-full">Cumpără biletul</button>
            </form>
        <?php endif; ?>
    </aside>
</article>

<p><a href="<?= e(url('events')) ?>">&larr; Înapoi la evenimente</a></p>
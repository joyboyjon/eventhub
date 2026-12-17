<?php $state = ticket_state($ticket); ?>

<div class="ticket-page">
    <article class="ticket ticket-<?= e($state) ?>" style="--ticket-color: <?= e($ticket['category_color']) ?>">
        <div class="ticket-main">
            <p class="ticket-brand">Event<span>Hub</span> &middot; bilet <?= e($ticketType->getLabel()) ?></p>
            <h1><?= e($ticket['event_title']) ?></h1>

            <dl class="ticket-details">
                <div>
                    <dt>Data</dt>
                    <dd><?= e(format_date($ticket['event_date'])) ?></dd>
                </div>
                <div>
                    <dt>Locație</dt>
                    <dd><?= e($ticket['location']) ?>, <?= e($ticket['city']) ?></dd>
                </div>
                <div>
                    <dt>Titular</dt>
                    <dd><?= e($ticket['holder_name']) ?></dd>
                </div>
                <div>
                    <dt>Preț plătit</dt>
                    <dd><?= e(format_price($ticket['price_paid'])) ?></dd>
                </div>
            </dl>

            <p class="ticket-benefits"><?= e($ticketType->getDescription()) ?></p>
        </div>

        <div class="ticket-stub">
            <p class="ticket-stub-label">Cod bilet</p>
            <p class="ticket-code"><?= e($ticket['code']) ?></p>
            <span class="status status-ticket-<?= e($state) ?>"><?= e(ticket_state_label($state)) ?></span>
        </div>
    </article>

    <div class="ticket-actions">
        <a href="<?= e(url('tickets', 'mine')) ?>" class="btn btn-secondary">&larr; Biletele mele</a>
        <?php if ($state === 'active'): ?>
            <button type="button" class="btn" onclick="window.print()">Printează biletul</button>
        <?php endif; ?>
    </div>
</div>
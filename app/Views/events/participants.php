<?php
$totalSold = array_sum(array_column($summary, 'sold'));
$totalRevenue = array_sum(array_column($summary, 'revenue'));
?>

<div class="page-header page-header-row">
    <div>
        <h1>Participanți</h1>
        <p>
            <a href="<?= e(url('events', 'show', ['id' => $event['id']])) ?>"><?= e($event['title']) ?></a>
            &middot; <?= e(format_date($event['event_date'])) ?>
        </p>
    </div>
    <a href="<?= e(url('events', 'mine')) ?>" class="btn btn-secondary">&larr; Evenimentele mele</a>
</div>

<div class="stats">
    <div class="stat">
        <p class="stat-label">Bilete vândute</p>
        <p class="stat-value"><?= e($totalSold) ?> / <?= e($event['capacity']) ?></p>
    </div>
    <div class="stat">
        <p class="stat-label">Încasări totale</p>
        <p class="stat-value"><?= e(format_price($totalRevenue)) ?></p>
    </div>
    <?php foreach ($ticketTypes as $type): ?>
        <div class="stat">
            <p class="stat-label">Bilete <?= e($type->getLabel()) ?></p>
            <p class="stat-value"><?= e($summary[$type->getType()]['sold'] ?? 0) ?></p>
        </div>
    <?php endforeach; ?>
</div>

<?php if ($participants === []): ?>
    <p class="empty-state">Nu s-a vândut încă niciun bilet la acest eveniment.</p>
<?php else: ?>
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nume</th>
                    <th>Email</th>
                    <th>Tip</th>
                    <th>Preț</th>
                    <th>Cod</th>
                    <th>Cumpărat la</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($participants as $index => $participant): ?>
                    <tr>
                        <td><?= e($index + 1) ?></td>
                        <td><?= e($participant['holder_name']) ?></td>
                        <td><?= e($participant['holder_email']) ?></td>
                        <td><?= e(strtoupper($participant['type'])) ?></td>
                        <td class="nowrap"><?= e(format_price($participant['price_paid'])) ?></td>
                        <td><code class="ticket-code-small"><?= e($participant['code']) ?></code></td>
                        <td><?= e(format_date($participant['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
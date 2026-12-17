<div class="page-header">
    <h1>Biletele mele</h1>
    <p>Biletele cumpărate de tine. Un bilet activ poate fi anulat până la începerea evenimentului.</p>
</div>

<?php if ($tickets === []): ?>
    <p class="empty-state">
        Nu ai cumpărat încă niciun bilet.
        <a href="<?= e(url('events')) ?>">Vezi evenimentele</a>
    </p>
<?php else: ?>
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Eveniment</th>
                    <th>Data</th>
                    <th>Tip</th>
                    <th>Preț</th>
                    <th>Cod</th>
                    <th>Status</th>
                    <th>Acțiuni</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tickets as $ticket): ?>
                    <?php $state = ticket_state($ticket); ?>
                    <tr>
                        <td>
                            <a href="<?= e(url('events', 'show', ['id' => $ticket['event_id']])) ?>"><?= e($ticket['event_title']) ?></a>
                            <p class="table-note"><?= e($ticket['city']) ?></p>
                        </td>
                        <td><?= e(format_date($ticket['event_date'])) ?></td>
                        <td><?= e(strtoupper($ticket['type'])) ?></td>
                        <td class="nowrap"><?= e(format_price($ticket['price_paid'])) ?></td>
                        <td><code class="ticket-code-small"><?= e($ticket['code']) ?></code></td>
                        <td><span class="status status-ticket-<?= e($state) ?>"><?= e(ticket_state_label($state)) ?></span></td>
                        <td class="table-actions">
                            <a href="<?= e(url('tickets', 'show', ['id' => $ticket['id']])) ?>" class="btn btn-small btn-secondary">Vezi biletul</a>
                            <?php if ($state === 'active'): ?>
                                <form action="<?= e(url('tickets', 'cancel', ['id' => $ticket['id']])) ?>" method="post" class="inline-form"
                                      onsubmit="return confirm('Sigur vrei să anulezi acest bilet?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-small btn-danger">Anulează</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
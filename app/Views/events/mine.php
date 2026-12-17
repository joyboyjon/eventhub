<div class="page-header page-header-row">
    <div>
        <h1>Evenimentele mele</h1>
        <p>Evenimentele create de tine și statusul lor.</p>
    </div>
    <a href="<?= e(url('events', 'create')) ?>" class="btn">+ Eveniment nou</a>
</div>

<?php if ($events === []): ?>
    <p class="empty-state">Nu ai creat încă niciun eveniment.</p>
<?php else: ?>
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Eveniment</th>
                    <th>Data</th>
                    <th>Status</th>
                    <th>Bilete vândute</th>
                    <th>Acțiuni</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $event): ?>
                    <tr>
                        <td>
                            <a href="<?= e(url('events', 'show', ['id' => $event['id']])) ?>"><?= e($event['title']) ?></a>
                            <?php if ($event['status'] === 'rejected'): ?>
                                <p class="table-note">Motiv: <?= e($event['rejection_reason']) ?></p>
                            <?php endif; ?>
                        </td>
                        <td><?= e(format_date($event['event_date'])) ?></td>
                        <td>
                            <span class="status status-<?= e($event['status']) ?>"><?= e(status_label($event['status'])) ?></span>
                        </td>
                        <td><?= e($event['tickets_sold']) ?> / <?= e($event['capacity']) ?></td>
                        <td class="table-actions">
                            <a href="<?= e(url('events', 'participants', ['id' => $event['id']])) ?>" class="btn btn-small btn-secondary">Participanți</a>
                            <a href="<?= e(url('events', 'edit', ['id' => $event['id']])) ?>" class="btn btn-small btn-secondary">Editează</a>
                            <form action="<?= e(url('events', 'delete', ['id' => $event['id']])) ?>" method="post" class="inline-form"
                                  onsubmit="return confirm('Sigur vrei să ștergi acest eveniment?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-small btn-danger">Șterge</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
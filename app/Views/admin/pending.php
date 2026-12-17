<div class="page-header">
    <h1>Evenimente de aprobat</h1>
    <p>Evenimentele noi sau modificate apar aici până când le aprobi sau le respingi.</p>
</div>

<?php if ($events === []): ?>
    <p class="empty-state">Nu există evenimente care așteaptă aprobare.</p>
<?php else: ?>
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Eveniment</th>
                    <th>Organizator</th>
                    <th>Data</th>
                    <th>Preț</th>
                    <th>Decizie</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $event): ?>
                    <tr>
                        <td>
                            <a href="<?= e(url('events', 'show', ['id' => $event['id']])) ?>"><?= e($event['title']) ?></a>
                            <p class="table-note"><?= e($event['category_name']) ?> &middot; <?= e($event['city']) ?></p>
                        </td>
                        <td><?= e($event['organizer_name']) ?></td>
                        <td><?= e(format_date($event['event_date'])) ?></td>
                        <td><?= e(format_price($event['base_price'])) ?></td>
                        <td class="table-actions">
                            <form action="<?= e(url('admin', 'approve', ['id' => $event['id']])) ?>" method="post" class="inline-form">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-small btn-success">Aprobă</button>
                            </form>
                            <form action="<?= e(url('admin', 'reject', ['id' => $event['id']])) ?>" method="post" class="reject-form">
                                <?= csrf_field() ?>
                                <input type="text" name="reason" placeholder="Motivul respingerii" maxlength="255" required>
                                <button type="submit" class="btn btn-small btn-danger">Respinge</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
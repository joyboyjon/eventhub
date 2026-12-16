<div class="page-header">
    <h1>Evenimente</h1>
    <p>Toate evenimentele care urmează, în ordinea datei.</p>
</div>

<?php if ($events === []): ?>
    <p class="empty-state">Momentan nu există evenimente programate.</p>
<?php else: ?>
    <div class="event-grid">
        <?php foreach ($events as $event): ?>
            <?php require __DIR__ . '/_card.php'; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
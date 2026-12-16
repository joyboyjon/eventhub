<?php
/* Acelasi formular pentru creare si editare. */
$action = $isEdit ? url('events', 'edit', ['id' => $eventId]) : url('events', 'create');
?>

<section class="form-card">
    <h1><?= $isEdit ? 'Editează evenimentul' : 'Eveniment nou' ?></h1>

    <?php if ($isEdit): ?>
        <p class="form-hint">După salvare, evenimentul va fi verificat din nou de un administrator.</p>
    <?php endif; ?>

    <form action="<?= e($action) ?>" method="post" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="title">Titlu</label>
            <input type="text" id="title" name="title" value="<?= e($old['title']) ?>" required>
            <?= field_error($errors, 'title') ?>
        </div>

        <div class="form-group">
            <label for="category_id">Categorie</label>
            <select id="category_id" name="category_id" required>
                <option value="">Alege categoria</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= e($category['id']) ?>" <?= (string) $category['id'] === $old['category_id'] ? 'selected' : '' ?>>
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= field_error($errors, 'category_id') ?>
        </div>

        <div class="form-group">
            <label for="description">Descriere</label>
            <textarea id="description" name="description" rows="6" required><?= e($old['description']) ?></textarea>
            <?= field_error($errors, 'description') ?>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="location">Locație</label>
                <input type="text" id="location" name="location" value="<?= e($old['location']) ?>" placeholder="ex: Sala Palatului" required>
                <?= field_error($errors, 'location') ?>
            </div>

            <div class="form-group">
                <label for="city">Oraș</label>
                <input type="text" id="city" name="city" value="<?= e($old['city']) ?>" required>
                <?= field_error($errors, 'city') ?>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="event_date">Data și ora</label>
                <input type="datetime-local" id="event_date" name="event_date" value="<?= e($old['event_date']) ?>" required>
                <?= field_error($errors, 'event_date') ?>
            </div>

            <div class="form-group">
                <label for="capacity">Număr de locuri</label>
                <input type="number" id="capacity" name="capacity" min="1" value="<?= e($old['capacity']) ?>" required>
                <?= field_error($errors, 'capacity') ?>
            </div>

            <div class="form-group">
                <label for="base_price">Preț bilet standard (lei)</label>
                <input type="number" id="base_price" name="base_price" min="0" step="0.01" value="<?= e($old['base_price']) ?>" required>
                <?= field_error($errors, 'base_price') ?>
            </div>
        </div>

        <div class="form-group">
            <label for="image">Imagine (JPG, PNG sau WEBP, maximum 2 MB)</label>
            <?php if ($isEdit): ?>
                <img src="<?= e($old['image']) ?>" alt="Imaginea actuală" class="form-image-preview">
                <p class="form-hint">Alege o imagine nouă doar dacă vrei s-o înlocuiești pe cea actuală.</p>
            <?php endif; ?>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
            <?= field_error($errors, 'image') ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn"><?= $isEdit ? 'Salvează modificările' : 'Trimite spre aprobare' ?></button>
            <a href="<?= e(url('events', 'mine')) ?>" class="btn btn-secondary">Renunță</a>
        </div>
    </form>
</section>


<?php if (isset($errors['general'])): ?>
    <div class="alert alert-error"><?= \App\View\View::e($errors['general']) ?></div>
<?php endif; ?>

<form method="POST" action="/reservations">
        <div class="form-group">
        <label for="salle_id">Salle</label>
        <select id="salle_id" name="salle_id">
            <?php foreach ($salles as $salle): ?>
                <?php if ($salle->active): ?>
                    <option value="<?= $salle->id ?>" <?= (string)($old['salle_id'] ?? '') === (string) $salle->id ? 'selected' : '' ?>>
                        <?= \App\View\View::e($salle->nom) ?> (<?= $salle->capacite ?> places)
                    </option>
                <?php endif; ?>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['salle_id'])): ?>
            <p class="field-error"><?= \App\View\View::e($errors['salle_id']) ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="responsable">Responsable</label>
        <input type="text" id="responsable" name="responsable" value="<?= \App\View\View::e($old['responsable'] ?? '') ?>">
        <?php if (isset($errors['responsable'])): ?>
            <p class="field-error"><?= \App\View\View::e($errors['responsable']) ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= \App\View\View::e($old['email'] ?? '') ?>">
        <?php if (isset($errors['email'])): ?>
            <p class="field-error"><?= \App\View\View::e($errors['email']) ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="motif">Motif</label>
        <textarea id="motif" name="motif" rows="3"><?= \App\View\View::e($old['motif'] ?? '') ?></textarea>
        <?php if (isset($errors['motif'])): ?>
            <p class="field-error"><?= \App\View\View::e($errors['motif']) ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="date_debut">Début</label>
        <input type="datetime-local" id="date_debut" name="date_debut" value="<?= \App\View\View::e($old['date_debut'] ?? '') ?>">
        <?php if (isset($errors['date_debut'])): ?>
            <p class="field-error"><?= \App\View\View::e($errors['date_debut']) ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="date_fin">Fin</label>
        <input type="datetime-local" id="date_fin" name="date_fin" value="<?= \App\View\View::e($old['date_fin'] ?? '') ?>">
        <?php if (isset($errors['date_fin'])): ?>
            <p class="field-error"><?= \App\View\View::e($errors['date_fin']) ?></p>
        <?php endif; ?>
    </div>

    <button type="submit" class="btn btn-primary">Réserver</button>
</form>
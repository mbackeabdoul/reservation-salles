<?php
$salle = $salle ?? null;
$valeur = static function (string $champ, $defaut = '') use ($old, $salle) {
    if (isset($old[$champ]) && $old[$champ] !== '') {
        return $old[$champ];
    }
    if (isset($salle)) {
        return $salle->{$champ};
    }
    return $defaut;
};
?>
<h1><?= isset($salle) ? 'Modifier la salle' : 'Ajouter une salle' ?></h1>
<form method="POST" action="<?= isset($salle) ? '/salles/' . $salle->id . '/edit' : '/salles' ?>">
        <div class="form-group">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="<?= \App\View\View::e((string) $valeur('nom')) ?>">
        <?php if (isset($errors['nom'])): ?>
            <p class="field-error"><?= \App\View\View::e($errors['nom']) ?></p>
        <?php endif; ?>
    </div>
    <div class="form-group">
        <label for="batiment">Bâtiment</label>
        <input type="text" id="batiment" name="batiment" value="<?= \App\View\View::e((string) $valeur('batiment')) ?>">
        <?php if (isset($errors['batiment'])): ?>
            <p class="field-error"><?= \App\View\View::e($errors['batiment']) ?></p>
        <?php endif; ?>
    </div>
    <div class="form-group">
        <label for="capacite">Capacité</label>
        <input type="number" id="capacite" name="capacite" value="<?= \App\View\View::e((string) $valeur('capacite')) ?>">
        <?php if (isset($errors['capacite'])): ?>
            <p class="field-error"><?= \App\View\View::e($errors['capacite']) ?></p>
        <?php endif; ?>
    </div>
    <div class="form-group">
        <label for="type">Type</label>
        <select id="type" name="type">
            <?php foreach (['cours', 'informatique', 'laboratoire', 'amphitheatre', 'reunion'] as $type): ?>
                <option value="<?= $type ?>" <?= $valeur('type') === $type ? 'selected' : '' ?>>
                    <?= ucfirst($type) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>
            <input type="checkbox" name="active" <?= $valeur('active', true) ? 'checked' : '' ?> style="width:auto; display:inline;">
            Salle active
        </label>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
</form>
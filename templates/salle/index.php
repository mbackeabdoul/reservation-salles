<h1>Salles</h1>
<a href="/salles/create" class="btn btn-primary">Ajouter une salle</a>

<?php if (empty($salles)): ?>
    <div class="empty-state">Aucune salle enregistrée pour le moment.</div>
<?php else: ?>
    <?php foreach ($salles as $salle): ?>
        <div class="card">
            <p class="card-title">
                <a href="/salles/<?= $salle->id ?>"><?= \App\View\View::e($salle->nom) ?></a>
                <span class="badge <?= $salle->active ? 'badge-active' : 'badge-inactive' ?>">
                    <?= $salle->active ? 'Active' : 'Inactive' ?>
                </span>
            </p>
            <p class="card-meta">
                <?= \App\View\View::e($salle->batiment) ?> · <?= $salle->capacite ?> places · <?= \App\View\View::e($salle->type) ?>
            </p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
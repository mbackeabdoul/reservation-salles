<h1><?= \App\View\View::e($salle->nom) ?></h1>

<div class="card">
    <p><strong>Bâtiment :</strong> <?= \App\View\View::e($salle->batiment) ?></p>
    <p><strong>Capacité :</strong> <?= $salle->capacite ?> places</p>
    <p><strong>Type :</strong> <?= \App\View\View::e($salle->type) ?></p>
    <p><strong>Statut :</strong>
        <span class="badge <?= $salle->active ? 'badge-active' : 'badge-inactive' ?>">
            <?= $salle->active ? 'Active' : 'Inactive' ?>
        </span>
    </p>
</div>

<a href="/salles/<?= $salle->id ?>/edit" class="btn btn-secondary">Modifier</a>
<a href="/salles" class="btn btn-secondary">Retour à la liste</a>
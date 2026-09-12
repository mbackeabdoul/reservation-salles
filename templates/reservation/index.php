<h1>Réservations</h1>
<a href="/reservations/create" class="btn btn-primary">Nouvelle réservation</a>

<?php if (empty($reservations)): ?>
    <div class="empty-state">Aucune réservation pour le moment.</div>
<?php else: ?>
    <?php foreach ($reservations as $reservation): ?>
        <div class="card">
            <p class="card-title">
                <a href="/reservations/<?= $reservation->id ?>"><?= \App\View\View::e($reservation->salle->nom) ?></a>
                <span class="badge <?= $reservation->statut === 'confirmée' ? 'badge-confirmee' : 'badge-annulee' ?>">
                    <?= ucfirst($reservation->statut) ?>
                </span>
            </p>
            <p class="card-meta">
                <?= \App\View\View::e($reservation->responsable) ?> ·
                <?= $reservation->date_debut->format('d/m/Y H:i') ?> → <?= $reservation->date_fin->format('H:i') ?>
            </p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
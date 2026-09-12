<h1>Réservation — <?= \App\View\View::e($reservation->salle->nom) ?></h1>

<div class="card">
    <p><strong>Responsable :</strong> <?= \App\View\View::e($reservation->responsable) ?></p>
    <p><strong>Email :</strong> <?= \App\View\View::e($reservation->email) ?></p>
    <p><strong>Motif :</strong> <?= \App\View\View::e($reservation->motif) ?></p>
    <p><strong>Créneau :</strong> <?= $reservation->date_debut->format('d/m/Y H:i') ?> → <?= $reservation->date_fin->format('H:i') ?></p>
    <p><strong>Statut :</strong>
        <span class="badge <?= $reservation->statut === 'confirmée' ? 'badge-confirmee' : 'badge-annulee' ?>">
            <?= ucfirst($reservation->statut) ?>
        </span>
    </p>
</div>

<?php if ($reservation->statut === 'confirmée'): ?>
    <form method="POST" action="/reservations/<?= $reservation->id ?>/cancel" style="display:inline;">
        <button type="submit" class="btn btn-secondary">Annuler la réservation</button>
    </form>
<?php endif; ?>
<a href="/reservations" class="btn btn-secondary">Retour à la liste</a>
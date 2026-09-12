
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= \App\View\View::e($titre ?? 'Réservation de salles') ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a href="/" class="logo">Réservation de salles</a>
            <nav>
                <a href="/salles">Salles</a>
                <a href="/reservations">Réservations</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <?= $contenu ?? '' ?>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>Université — Gestion des salles</p>
        </div>
    </footer>
</body>
</html>

<?php
$colis = isset($_GET['colis']) ? trim($_GET['colis']) : '';
$message = '';
if (isset($_GET['colis'])) {
    $message = $colis === ''
        ? 'Entrez votre numéro de colis.'
        : 'Suivi du colis ' . htmlspecialchars($colis, ENT_QUOTES, 'UTF-8') . ' bientôt disponible.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>NEXA</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wght@500;700;800&display=swap">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="poster">
    <h1 class="logo">NEXA</h1>

    <div class="bottom">
        <form class="track" method="get" action="index.php">
            <label for="colis">Où est mon colis ?</label>
            <input id="colis" name="colis" placeholder="Numéro de colis" autocomplete="off" value="<?= htmlspecialchars($colis, ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit">Suivre</button>
            <?php if ($message): ?>
                <p id="msg" role="status"><?= $message ?></p>
            <?php endif; ?>
        </form>

        <nav class="cards">
            <a href="devenir-client.php">Devenir client</a>
            <a href="espace-client.php">Espace client</a>
            <a href="espace-employeurs.php">Espace employeurs</a>
        </nav>
    </div>
</main>
</body>
</html> 
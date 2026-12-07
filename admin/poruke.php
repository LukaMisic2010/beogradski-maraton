<?php
require_once __DIR__ . "/../includes/admin.php";
$messages = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC, id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontakt poruke | Belgrade Marathon Hub</title>
    <script src="../js/theme.js"></script>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <a href="index.php" class="logo">BELGRADE<span>MARATHON</span></a>
        <button type="button" class="theme-toggle" data-theme-toggle aria-label="Uključi svetlu temu" aria-pressed="false">☀ Svetla tema</button>
        <p class="admin-sidebar-label">ADMINISTRACIJA</p>
        <nav class="admin-navigation">
            <a href="index.php">Kontrolna tabla</a>
            <a href="trke.php">Upravljanje trkama</a>
            <a href="prijave.php">Prijave učesnika</a>
            <a href="poruke.php" class="active">Kontakt poruke</a>
            <a href="../index.php">Pogledaj sajt</a>
            <form method="POST" action="logout.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <button type="submit" class="admin-logout">Odjava</button>
            </form>
        </nav>
    </aside>
    <main class="admin-main">
        <div class="admin-topbar">
            <div><span class="section-label">PORUKE ORGANIZATORU</span><h1>Kontakt poruke</h1></div>
            <p>Ukupno poruka: <strong><?= count($messages) ?></strong></p>
        </div>
        <?php if (!$messages): ?>
            <section class="admin-content-section"><p>Još uvek nema poruka.</p></section>
        <?php endif; ?>
        <?php foreach ($messages as $message): ?>
            <article class="admin-content-section contact-message">
                <h2><?= e($message["subject"]) ?></h2>
                <p><strong><?= e($message["contact_name"]) ?></strong> — <?= e($message["email"]) ?></p>
                <p><?= e(date("d.m.Y. H:i", strtotime($message["created_at"]))) ?></p>
                <p class="contact-message-body"><?= e($message["message"]) ?></p>
            </article>
        <?php endforeach; ?>
    </main>
</div>
</body>
</html>

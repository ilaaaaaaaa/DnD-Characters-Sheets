<?php
require 'db.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM personaggi WHERE id = :id");
$stmt->execute([':id' => $id]);
$p = $stmt->fetch();

if (!$p) {
    header('Location: index.php');
    exit;
}

$stats = [
    'forza'        => ['💪', 'Forza'],
    'destrezza'    => ['🏃', 'Destrezza'],
    'costituzione' => ['❤️', 'Costituzione'],
    'intelligenza' => ['🧠', 'Intelligenza'],
    'saggezza'     => ['👁️', 'Saggezza'],
    'carisma'      => ['✨', 'Carisma'],
];

function modificatore(int $stat): string {
    $mod = (int) floor(($stat - 10) / 2);
    return $mod >= 0 ? "+$mod" : "$mod";
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($p['nome']) ?> — Il Grimorio</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require 'navbar.php'; ?>

    <!-- BANNER -->
    <div class="banner"
        <?php if ($p['banner'] && file_exists($p['banner'])): ?>
            style="background-image: url('<?= htmlspecialchars($p['banner']) ?>')"
        <?php endif; ?>>
        <div class="banner-overlay">
            <div class="banner-content">
                <h2 class="dettaglio-nome"><?= htmlspecialchars($p['nome']) ?></h2>
                <p class="dettaglio-sub">
                    <?= htmlspecialchars($p['razza']) ?> &middot;
                    <?= htmlspecialchars($p['classe']) ?> &middot;
                    <span class="livello-badge">Livello <?= $p['livello'] ?></span>
                </p>
                <div class="dettaglio-actions">
                    <a href="modifica.php?id=<?= $p['id'] ?>" class="btn-primary">✏️ Modifica</a>
                    <a href="elimina.php?id=<?= $p['id'] ?>" class="btn-danger"
                    onclick="return confirm('Sei sicura di voler eliminare <?= htmlspecialchars($p['nome']) ?>?')">
                        🗑️ Elimina
                    </a>
                </div>
            </div>
        </div>
    </div>

    <main class="container">
        <div class="dettaglio-body">

            <!-- Colonna principale -->
            <div class="dettaglio-main">
                <?php if ($p['background']): ?>
                <section class="sezione">
                    <h3 class="sezione-titolo">📜 Background</h3>
                    <div class="sezione-testo"><?= nl2br(htmlspecialchars($p['background'])) ?></div>
                </section>
                <?php endif; ?>

                <?php if ($p['inventario']): ?>
                <section class="sezione">
                    <h3 class="sezione-titolo">🎒 Inventario</h3>
                    <div class="sezione-testo"><?= nl2br(htmlspecialchars($p['inventario'])) ?></div>
                </section>
                <?php endif; ?>
            </div>

            <!-- Sidebar con immagine personaggio + stats -->
            <aside class="dettaglio-sidebar">
                <?php if ($p['immagine'] && file_exists($p['immagine'])): ?>
                <div class="sidebar-img">
                    <img src="<?= htmlspecialchars($p['immagine']) ?>" alt="<?= htmlspecialchars($p['nome']) ?>">
                </div>
                <?php endif; ?>

                <h3 class="sezione-titolo" style="margin-top: <?= ($p['immagine'] && file_exists($p['immagine'])) ? '1rem' : '0' ?>">⚔️ Statistiche</h3>
                <div class="stats-dettaglio">
                    <?php foreach ($stats as $chiave => [$emoji, $nome]): ?>
                    <div class="stat-card">
                        <span class="stat-emoji"><?= $emoji ?></span>
                        <span class="stat-nome"><?= $nome ?></span>
                        <span class="stat-valore"><?= $p[$chiave] ?></span>
                        <span class="stat-mod"><?= modificatore((int)$p[$chiave]) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </aside>

        </div>
    </main>
</body>
</html>
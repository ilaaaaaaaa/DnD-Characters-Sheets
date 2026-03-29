<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM personaggi ORDER BY livello DESC");
$personaggi = $stmt->fetchAll();

/*
 * Banner della home: metti un'immagine a tua scelta nella cartella uploads/
 * e rinominala "hero.jpg" (o .png, .webp). Se non esiste, il banner
 * mostrerà solo il gradiente scuro di sfondo.
 */
$heroBanner = null;
$estensioni = ['jpg', 'jpeg', 'png', 'webp'];
foreach ($estensioni as $ext) {
    if (file_exists("uploads/hero.$ext")) {
        $heroBanner = "uploads/hero.$ext";
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Il Grimorio dei Personaggi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require 'navbar.php'; ?>

    <!-- HERO SECTION -->
    <div class="hero"
         <?php if ($heroBanner): ?>
             style="background-image: url('<?= $heroBanner ?>')"
         <?php endif; ?>>
        <div class="hero-overlay">
            <div class="hero-content">
                <p class="hero-pre">✦ Benvenuta nel ✦</p>
                <h2 class="hero-titolo">Il Grimorio dei Personaggi</h2>
                <p class="hero-citazione">
                    "Non tutti coloro che vagano sono perduti."
                </p>
                <a href="aggiungi.php" class="btn-primary">⚔️ Aggiungi un Personaggio</a>
            </div>
        </div>
    </div>

    <main class="container">

        <!-- Statistiche rapide -->
        <?php if (!empty($personaggi)):
            $totale = count($personaggi);
            $livelloMedio = round(array_sum(array_column($personaggi, 'livello')) / $totale);
            $livelloMax = max(array_column($personaggi, 'livello'));
        ?>
        <div class="home-stats">
            <div class="home-stat">
                <span class="home-stat-numero"><?= $totale ?></span>
                <span class="home-stat-label">Personaggi</span>
            </div>
            <div class="home-stat">
                <span class="home-stat-numero"><?= $livelloMedio ?></span>
                <span class="home-stat-label">Livello Medio</span>
            </div>
            <div class="home-stat">
                <span class="home-stat-numero"><?= $livelloMax ?></span>
                <span class="home-stat-label">Livello Massimo</span>
            </div>
        </div>
        <?php endif; ?>

        <!-- Griglia personaggi -->
        <?php if (empty($personaggi)): ?>
            <div class="vuoto">
                <p>Nessun personaggio ancora. <a href="aggiungi.php">Aggiungine uno!</a></p>
            </div>
        <?php else: ?>
            <h3 class="sezione-titolo" style="margin-bottom: 1.5rem;">📜 I tuoi Personaggi</h3>
            <div class="card-grid">
                <?php foreach ($personaggi as $p): ?>
                <article class="card-personaggio">
                    <?php if ($p['immagine'] && file_exists($p['immagine'])): ?>
                        <div class="card-img">
                            <img src="<?= htmlspecialchars($p['immagine']) ?>" alt="<?= htmlspecialchars($p['nome']) ?>">
                        </div>
                    <?php else: ?>
                        <div class="card-img card-img-placeholder">
                            <span>⚔️</span>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h2><?= htmlspecialchars($p['nome']) ?></h2>
                        <p class="card-sub"><?= htmlspecialchars($p['razza']) ?> · <?= htmlspecialchars($p['classe']) ?> · Lv. <?= $p['livello'] ?></p>

                        <div class="stats-mini">
                            <?php
                            $stats = ['forza'=>'💪','destrezza'=>'🏃','costituzione'=>'❤️',
                                      'intelligenza'=>'🧠','saggezza'=>'👁️','carisma'=>'✨'];
                            foreach ($stats as $stat => $emoji):
                            ?>
                            <span class="stat-chip"><?= $emoji ?> <?= $p[$stat] ?></span>
                            <?php endforeach; ?>
                        </div>

                        <?php if ($p['background']): ?>
                            <p class="card-bg"><?= htmlspecialchars(substr($p['background'], 0, 120)) ?>...</p>
                        <?php endif; ?>

                        <div class="card-actions">
                            <a href="personaggio.php?id=<?= $p['id'] ?>" class="btn-secondary">Dettagli</a>
                            <a href="modifica.php?id=<?= $p['id'] ?>" class="btn-secondary">Modifica</a>
                            <a href="elimina.php?id=<?= $p['id'] ?>" class="btn-danger"
                               onclick="return confirm('Eliminare <?= htmlspecialchars($p['nome']) ?>?')">Elimina</a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
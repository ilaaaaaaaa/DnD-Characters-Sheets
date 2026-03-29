<?php
require 'db.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Recupero i dati attuali del personaggio per precompilare il form
$stmt = $pdo->prepare("SELECT * FROM personaggi WHERE id = :id");
$stmt->execute([':id' => $id]);
$p = $stmt->fetch();

if (!$p) {
    header('Location: index.php');
    exit;
}

$successo = false;
$errore   = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome         = trim($_POST['nome'] ?? '');
    $razza        = trim($_POST['razza'] ?? '');
    $classe       = trim($_POST['classe'] ?? '');
    $livello      = intval($_POST['livello'] ?? 1);
    $forza        = intval($_POST['forza'] ?? 10);
    $destrezza    = intval($_POST['destrezza'] ?? 10);
    $costituzione = intval($_POST['costituzione'] ?? 10);
    $intelligenza = intval($_POST['intelligenza'] ?? 10);
    $saggezza     = intval($_POST['saggezza'] ?? 10);
    $carisma      = intval($_POST['carisma'] ?? 10);
    $background   = trim($_POST['background'] ?? '');
    $inventario   = trim($_POST['inventario'] ?? '');

    // Mantengo immagine e banner esistenti di default
    $immagine = $p['immagine'];
    $banner   = $p['banner'];

    if (empty($nome) || empty($razza) || empty($classe)) {
        $errore = "Nome, razza e classe sono obbligatori.";
    } else {
        $tipiPermessi = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

        /*
         * Se l'utente carica una nuova immagine, elimino la vecchia
         * e salvo quella nuova. Altrimenti tengo quella esistente.
         */
        if (!empty($_FILES['immagine']['name'])) {
            $mimeType = mime_content_type($_FILES['immagine']['tmp_name']);

            if (!in_array($mimeType, $tipiPermessi)) {
                $errore = "Formato immagine non supportato.";
            } else {
                if ($p['immagine'] && file_exists($p['immagine'])) {
                    unlink($p['immagine']);
                }

                $estensione = pathinfo($_FILES['immagine']['name'], PATHINFO_EXTENSION);
                $nomeFile   = uniqid('personaggio_') . '.' . $estensione;
                $cartella   = 'uploads/' . $nomeFile;

                if (!is_dir('uploads')) mkdir('uploads', 0755, true);

                if (move_uploaded_file($_FILES['immagine']['tmp_name'], $cartella)) {
                    $immagine = $cartella;
                } else {
                    $errore = "Errore durante il caricamento dell'immagine.";
                }
            }
        }

        // Upload nuovo banner (sostituisce il vecchio se presente)
        if (!empty($_FILES['banner']['name'])) {
            $mimeType = mime_content_type($_FILES['banner']['tmp_name']);
            if (in_array($mimeType, $tipiPermessi)) {
                if ($p['banner'] && file_exists($p['banner'])) {
                    unlink($p['banner']);
                }
                $estensione = pathinfo($_FILES['banner']['name'], PATHINFO_EXTENSION);
                $nomeFile   = uniqid('banner_') . '.' . $estensione;
                $cartella   = 'uploads/' . $nomeFile;

                if (!is_dir('uploads')) mkdir('uploads', 0755, true);

                if (move_uploaded_file($_FILES['banner']['tmp_name'], $cartella)) {
                    $banner = $cartella;
                }
            }
        }

        if (empty($errore)) {
            $sql = "UPDATE personaggi SET
                        nome = :nome,
                        razza = :razza,
                        classe = :classe,
                        livello = :livello,
                        forza = :forza,
                        destrezza = :destrezza,
                        costituzione = :costituzione,
                        intelligenza = :intelligenza,
                        saggezza = :saggezza,
                        carisma = :carisma,
                        background = :background,
                        inventario = :inventario,
                        immagine = :immagine,
                        banner = :banner
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'nome'         => $nome,
                'razza'        => $razza,
                'classe'       => $classe,
                'livello'      => $livello,
                'forza'        => $forza,
                'destrezza'    => $destrezza,
                'costituzione' => $costituzione,
                'intelligenza' => $intelligenza,
                'saggezza'     => $saggezza,
                'carisma'      => $carisma,
                'background'   => $background,
                'inventario'   => $inventario,
                'immagine'     => $immagine,
                'banner'       => $banner,
                'id'           => $id,
            ]);

            // Aggiorno i dati locali per mostrare i valori aggiornati nel form
            $p = array_merge($p, [
                'nome'         => $nome,
                'razza'        => $razza,
                'classe'       => $classe,
                'livello'      => $livello,
                'forza'        => $forza,
                'destrezza'    => $destrezza,
                'costituzione' => $costituzione,
                'intelligenza' => $intelligenza,
                'saggezza'     => $saggezza,
                'carisma'      => $carisma,
                'background'   => $background,
                'inventario'   => $inventario,
                'immagine'     => $immagine,
                'banner'       => $banner,
            ]);

            $successo = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Modifica <?= htmlspecialchars($p['nome']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require 'navbar.php'; ?>

    <main class="container">
        <h2 class="page-title">Modifica — <?= htmlspecialchars($p['nome']) ?></h2>

        <?php if ($successo): ?>
            <div class="messaggio successo">Personaggio aggiornato! <a href="personaggio.php?id=<?= $p['id'] ?>">Vai alla scheda</a></div>
        <?php endif; ?>
        <?php if ($errore): ?>
            <div class="messaggio errore"><?= htmlspecialchars($errore) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="form-personaggio">

            <fieldset>
                <legend>Informazioni Base</legend>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nome">Nome *</label>
                        <input type="text" id="nome" name="nome" required value="<?= htmlspecialchars($p['nome']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="razza">Razza *</label>
                        <input type="text" id="razza" name="razza" required value="<?= htmlspecialchars($p['razza']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="classe">Classe *</label>
                        <input type="text" id="classe" name="classe" required value="<?= htmlspecialchars($p['classe']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="livello">Livello</label>
                        <input type="number" id="livello" name="livello" min="1" max="20" value="<?= $p['livello'] ?>">
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Statistiche</legend>
                <div class="stats-grid">
                    <?php
                    $stats = ['forza'=>'💪','destrezza'=>'🏃','costituzione'=>'❤️',
                              'intelligenza'=>'🧠','saggezza'=>'👁️','carisma'=>'✨'];
                    foreach ($stats as $stat => $emoji):
                    ?>
                    <div class="form-group stat-box">
                        <label for="<?= $stat ?>"><?= $emoji ?> <?= ucfirst($stat) ?></label>
                        <input type="number" id="<?= $stat ?>" name="<?= $stat ?>"
                               min="1" max="20" value="<?= $p[$stat] ?>">
                    </div>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <fieldset>
                <legend>Background & Inventario</legend>
                <div class="form-group">
                    <label for="background">Background / Storia</label>
                    <textarea id="background" name="background" rows="5"><?= htmlspecialchars($p['background']) ?></textarea>
                </div>
                <div class="form-group">
                    <label for="inventario">Inventario</label>
                    <textarea id="inventario" name="inventario" rows="4"><?= htmlspecialchars($p['inventario']) ?></textarea>
                </div>
            </fieldset>

            <fieldset>
                <legend>Immagine di Ispirazione</legend>
                <?php if ($p['immagine'] && file_exists($p['immagine'])): ?>
                <div class="anteprima-img">
                    <p style="color:var(--text-dim); font-size:0.85rem; margin-bottom:0.5rem;">Immagine attuale:</p>
                    <img src="<?= htmlspecialchars($p['immagine']) ?>" alt="Immagine attuale">
                </div>
                <?php endif; ?>
                <div class="form-group">
                    <label for="immagine">Carica una nuova immagine (lascia vuoto per mantenere quella attuale)</label>
                    <input type="file" id="immagine" name="immagine" accept="image/*">
                </div>
            </fieldset>

            <fieldset>
                <legend>Banner</legend>
                <?php if ($p['banner'] && file_exists($p['banner'])): ?>
                <div class="anteprima-img">
                    <p style="color:var(--text-dim); font-size:0.85rem; margin-bottom:0.5rem;">Banner attuale:</p>
                    <img src="<?= htmlspecialchars($p['banner']) ?>" alt="Banner attuale">
                </div>
                <?php endif; ?>
                <div class="form-group">
                    <label for="banner">Carica un nuovo banner (lascia vuoto per mantenere quello attuale)</label>
                    <input type="file" id="banner" name="banner" accept="image/*">
                </div>
            </fieldset>

            <button type="submit" class="btn-primary">💾 Salva Modifiche</button>
        </form>
    </main>
</body>
</html>
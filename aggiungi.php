<?php
require 'db.php';

$successo = false;
$errore = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    /*
     * Recupero i dati dal form con trim() per rimuovere spazi inutili.
     * Le statistiche le converto in int con intval().
     */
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
    $immagine     = null;
    $banner       = null;

    // Validazione minima
    if (empty($nome) || empty($razza) || empty($classe)) {
        $errore = "Nome, razza e classe sono obbligatori.";
    } else {
        $tipiPermessi = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

        /*
         * Gestione upload immagine personaggio.
         * Controllo che il file esista e non abbia avuto errori,
         * poi verifico che sia un'immagine valida controllando il MIME type.
         * Sposto il file nella cartella uploads/ con un nome univoco
         * generato con uniqid() per evitare sovrascritture.
         */
        if (!empty($_FILES['immagine']['name'])) {
            $mimeType = mime_content_type($_FILES['immagine']['tmp_name']);

            if (!in_array($mimeType, $tipiPermessi)) {
                $errore = "Formato immagine non supportato. Usa JPG, PNG, WEBP o GIF.";
            } else {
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

        // Upload banner
        if (!empty($_FILES['banner']['name'])) {
            $mimeType = mime_content_type($_FILES['banner']['tmp_name']);
            if (in_array($mimeType, $tipiPermessi)) {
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
            /*
             * Uso una prepared statement per inserire i dati.
             * I :placeholder vengono sostituiti in modo sicuro da PDO,
             * senza rischio di SQL injection anche se l'utente inserisce
             * caratteri speciali come apici o virgolette.
             */
            $sql = "INSERT INTO personaggi 
                    (nome, razza, classe, livello, forza, destrezza, costituzione,
                     intelligenza, saggezza, carisma, background, inventario, immagine, banner)
                    VALUES 
                    (:nome, :razza, :classe, :livello, :forza, :destrezza, :costituzione,
                     :intelligenza, :saggezza, :carisma, :background, :inventario, :immagine, :banner)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nome'         => $nome,
                ':razza'        => $razza,
                ':classe'       => $classe,
                ':livello'      => $livello,
                ':forza'        => $forza,
                ':destrezza'    => $destrezza,
                ':costituzione' => $costituzione,
                ':intelligenza' => $intelligenza,
                ':saggezza'     => $saggezza,
                ':carisma'      => $carisma,
                ':background'   => $background,
                ':inventario'   => $inventario,
                ':immagine'     => $immagine,
                ':banner'       => $banner,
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
    <title>Aggiungi Personaggio</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require 'navbar.php'; ?>

    <main class="container">
        <h2 class="page-title">Nuovo Personaggio</h2>

        <?php if ($successo): ?>
            <div class="messaggio successo">Personaggio aggiunto con successo! <a href="index.php">Vai alla lista</a></div>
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
                        <input type="text" id="nome" name="nome" required>
                    </div>
                    <div class="form-group">
                        <label for="razza">Razza *</label>
                        <input type="text" id="razza" name="razza" required placeholder="es. Elfo, Nano, Umano...">
                    </div>
                    <div class="form-group">
                        <label for="classe">Classe *</label>
                        <input type="text" id="classe" name="classe" required placeholder="es. Guerriero, Mago...">
                    </div>
                    <div class="form-group">
                        <label for="livello">Livello</label>
                        <input type="number" id="livello" name="livello" min="1" max="20" value="1">
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Statistiche</legend>
                <div class="stats-grid">
                    <?php
                    $stats = ['forza','destrezza','costituzione','intelligenza','saggezza','carisma'];
                    $emoji = ['💪','🏃','❤️','🧠','👁️','✨'];
                    foreach ($stats as $i => $stat):
                    ?>
                    <div class="form-group stat-box">
                        <label for="<?= $stat ?>"><?= $emoji[$i] ?> <?= ucfirst($stat) ?></label>
                        <input type="number" id="<?= $stat ?>" name="<?= $stat ?>" min="1" max="20" value="10">
                    </div>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <fieldset>
                <legend>Background & Inventario</legend>
                <div class="form-group">
                    <label for="background">Background / Storia</label>
                    <textarea id="background" name="background" rows="5" placeholder="Chi è questo personaggio? Da dove viene?"></textarea>
                </div>
                <div class="form-group">
                    <label for="inventario">Inventario</label>
                    <textarea id="inventario" name="inventario" rows="4" placeholder="Spada lunga, Pozione di cura x2..."></textarea>
                </div>
            </fieldset>

            <fieldset>
                <legend>Immagine di Ispirazione</legend>
                <div class="form-group">
                    <label for="immagine">Carica un'immagine (JPG, PNG, WEBP)</label>
                    <input type="file" id="immagine" name="immagine" accept="image/*">
                </div>
            </fieldset>

            <fieldset>
                <legend>Banner</legend>
                <div class="form-group">
                    <label for="banner">Immagine banner (sfondo della pagina, JPG, PNG, WEBP)</label>
                    <input type="file" id="banner" name="banner" accept="image/*">
                </div>
            </fieldset>

            <button type="submit" class="btn-primary">⚔️ Aggiungi al Grimorio</button>
        </form>
    </main>
</body>
</html>
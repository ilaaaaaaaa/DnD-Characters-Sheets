<?php
require 'db.php';

/*
 * Recupero l'id dall'URL (?id=3) e lo converto in intero.
 * Se non è un numero valido o non è presente, reindirizzo subito
 * alla home per evitare richieste malformate.
 */
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

/*
 * Prima di eliminare il record, recupero sia immagine che banner
 * così posso cancellare anche i file fisici dalla cartella uploads/.
 */
$stmt = $pdo->prepare("SELECT immagine, banner FROM personaggi WHERE id = :id");
$stmt->execute([':id' => $id]);
$personaggio = $stmt->fetch();

if (!$personaggio) {
    header('Location: index.php');
    exit;
}

// Elimino i file fisici se esistono
if ($personaggio['immagine'] && file_exists($personaggio['immagine'])) {
    unlink($personaggio['immagine']);
}
if ($personaggio['banner'] && file_exists($personaggio['banner'])) {
    unlink($personaggio['banner']);
}

// Elimino il record dal database
$stmt = $pdo->prepare("DELETE FROM personaggi WHERE id = :id");
$stmt->execute([':id' => $id]);

// Torno alla lista
header('Location: index.php');
exit;
?>
<?php

/*
 * db.php — Connessione al database tramite PDO
 *
 * PDO (PHP Data Objects) è un'interfaccia universale per accedere
 * a database in PHP. A differenza di mysqli (che funziona solo con MySQL),
 * PDO supporta molti tipi di database (MySQL, PostgreSQL, SQLite...).
 * Il vantaggio principale è che permette di usare le "prepared statements",
 * che proteggono automaticamente da attacchi SQL injection.
*/

$host     = "localhost";
$dbname   = "dnd_personaggi";
$username = "root";
$password = ""; 

/*
 * Creo un oggetto PDO passandogli il DSN (Data Source Name),
 * cioè una stringa che contiene tutte le info per raggiungere il database:
 *   "mysql:"         → tipo di database
 *   "host=$host"     → dove si trova il server
 *   "dbname=$dbname" → quale database usare
 *   "charset=utf8mb4"→ codifica dei caratteri (supporta anche emoji e caratteri speciali)
 *
 * Il costruttore PDO lancia automaticamente un'eccezione se la connessione fallisce,
 * per questo uso try/catch: se qualcosa va storto, bloccho tutto con die()
 * e mostro il messaggio di errore invece di continuare con un database rotto.
 */

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    /*
     * ATTR_ERRMODE → definisce come PDO gestisce gli errori.
     * Con ERRMODE_EXCEPTION, ogni errore SQL lancia un'eccezione (PDOException)
     * invece di restituire silenziosamente false.
     */

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    /*
     * ATTR_DEFAULT_FETCH_MODE → definisce il formato dei risultati delle query.
     * Con FETCH_ASSOC, i dati vengono restituiti come array associativi,
     * cioè puoi accedere ai campi per nome: $riga['nome'], $riga['classe']...
     * invece che per indice numerico: $riga[0], $riga[1]...
     */

    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {

    /*
     * Se la connessione fallisce (es. XAMPP non è avviato, credenziali sbagliate,
     * database non esistente), blocco l'esecuzione e mostro l'errore.
     */

    die("Errore di connessione: " . $e->getMessage());
}
?>
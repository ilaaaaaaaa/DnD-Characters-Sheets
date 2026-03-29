<?php
// Determina la pagina corrente per evidenziare la voce attiva nel menu
$paginaCorrente = basename($_SERVER['PHP_SELF']);
?>
<header class="site-header">
    <a href="index.php" class="site-logo">⚔️ Il Grimorio</a>
    <nav class="navbar">
        <a href="index.php"      class="nav-link <?= $paginaCorrente === 'index.php'    ? 'attivo' : '' ?>">Home</a>
        <a href="aggiungi.php"   class="nav-link <?= $paginaCorrente === 'aggiungi.php' ? 'attivo' : '' ?>">Aggiungi</a>
        <a href="proponi.php"    class="nav-link <?= $paginaCorrente === 'proponi.php'  ? 'attivo' : '' ?>">Proponi</a>
        <a href="about.php"      class="nav-link <?= $paginaCorrente === 'about.php'    ? 'attivo' : '' ?>">About</a>
    </nav>
</header>
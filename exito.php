<?php
session_start();
if (!isset($_SESSION['autenticado'])) {
    header("Location: login.php");
    exit;
}
?>
<h1>Benvingut/da, <?php echo $_SESSION['nombre_usuario']; ?>!</h1>
<p>L'autenticació contra el servidor LDAP ha estat un èxit.</p>
<a href="logout.php">Sortir</a>

<?php
// Iniciamos la sesión para mantener al usuario dentro tras el login
session_start();

// Datos de conexión al servidor LDAP local
$ldap_host = "ldap://localhost";
$ldap_port = 389;
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['usuario'];
    $pass = $_POST['password'];

    $ldap_dn = "cn=$user,ou=Usuaris,dc=adan,dc=cat";

    // Intentamos conectar con el servidor LDAP
    $ldap_conn = ldap_connect($ldap_host, $ldap_port);
    
    // Forzamos el uso del protocolo LDAP versión 3
    ldap_set_option($ldap_conn, LDAP_OPT_PROTOCOL_VERSION, 3);

    if ($ldap_conn) {
        // Intentamos el "bind" (autenticación) con el DN del usuario y su pass
        $ldap_bind = @ldap_bind($ldap_conn, $ldap_dn, $pass);

        if ($ldap_bind) {
            // Si tiene éxito, guardamos el usuario en la sesión y redirigimos
            $_SESSION['autenticado'] = true;
            $_SESSION['nombre_usuario'] = $user;
            header("Location: exito.php");
            exit;
        } else {
            // Si falla, preparamos el mensaje de error para el HTML
            $error_msg = "Credencials incorrectes. Torna-ho a intentar.";
        }
    }
    // Cerramos la conexión siempre
    ldap_close($ldap_conn);
}
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Login - <?php echo "adan.cat"; ?></title>
    <style>
        body { font-family: Arial; background: #f4f4f4; text-align: center; padding-top: 50px; }
        .login-box { background: white; width: 300px; margin: auto; padding: 20px; border-radius: 8px; box-shadow: 0px 0px 10px #ccc; }
        input { width: 90%; margin-bottom: 10px; padding: 8px; }
        button { background: #28a745; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; }
        .error { color: red; font-size: 14px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Inici de Sessió</h2>
        <?php if($error_msg) echo "<p class='error'>$error_msg</p>"; ?>
        <form method="POST" action="login.php">
            <input type="text" name="usuario" placeholder="Nom d'usuari complet" required>
            <input type="password" name="password" placeholder="Contrasenya" required>
            <button type="submit">Entrar</button>
        </form>
    </div>
</body>
</html>

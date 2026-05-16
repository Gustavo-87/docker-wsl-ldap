<?php

$ldap_host = "ldap://ldap";
$ldap_port = 389;
$base_dn = "dc=gestionconjuntos,dc=local";

$user = $_POST['user'] ?? '';
$pass = $_POST['pass'] ?? '';

if (empty($user) || empty($pass)) {
    echo "Debe ingresar usuario y contraseña.";
    exit;
}

$ldapconn = ldap_connect($ldap_host, $ldap_port);

if (!$ldapconn) {
    echo "No se pudo conectar al servidor LDAP.";
    exit;
}

ldap_set_option($ldapconn, LDAP_OPT_PROTOCOL_VERSION, 3);
ldap_set_option($ldapconn, LDAP_OPT_REFERRALS, 0);

/*
   Usuario administrador LDAP:
   usuario: admin
   contraseña: 4321
*/
if ($user === "admin") {
    $ldap_dn = "cn=admin," . $base_dn;
} else {
    $ldap_dn = "uid=" . $user . ",ou=Usuarios," . $base_dn;
}

if (@ldap_bind($ldapconn, $ldap_dn, $pass)) {
    echo "<h2>Login exitoso</h2>";
    echo "<p>Bienvenido: " . htmlspecialchars($user) . "</p>";
    echo "<p>Conexión LDAP funcionando correctamente.</p>";
} else {
    echo "<h2>Error de autenticación</h2>";
    echo "<p>Usuario o contraseña incorrectos.</p>";
}

ldap_close($ldapconn);

?>

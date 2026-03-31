<?php
session_start();
include 'config.php';
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$query = "SELECT * FROM usuario WHERE username='$username' AND password='$password' AND status=true";
$resultado = pg_query($conn, $query);
if ($resultado && pg_num_rows($resultado) > 0) {
    $linha = pg_fetch_assoc($resultado);
    $_SESSION['usuario'] = $linha['username'];
    $_SESSION['idusuario'] = $linha['idusuario'];
    pg_close($conn);
    header("Location: index.php");
    exit();
} else {
    pg_close($conn);
    header("Location: login.php?erro=1");
    exit();
}
?>
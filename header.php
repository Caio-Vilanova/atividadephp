<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Produtos</title>
</head>
<body>
<nav>
    <a href="index.php">Produtos</a>
    <?php if(isset($_SESSION['usuario'])): ?>
        Olá, <?php echo $_SESSION['usuario']; ?> |
        <a href="logout.php">Sair</a>
    <?php else: ?>
        <a href="login.php">Login</a>
    <?php endif; ?>
</nav>
<div>
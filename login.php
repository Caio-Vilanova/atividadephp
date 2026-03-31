<?php
include 'header.php';
if(isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
$erro = $_GET['erro'] ?? '';
?>
<h2>Login</h2>
<?php if($erro == '1'): ?>
    <p style="color:red">Usuário ou senha inválidos!</p>
<?php endif; ?>
<form action="login_proc.php" method="POST">
    <label>Usuário:</label><br>
    <input type="text" name="username" required><br><br>
    <label>Senha:</label><br>
    <input type="password" name="password" required><br><br>
    <input type="submit" value="Entrar">
</form>
<?php include 'footer.php'; ?>
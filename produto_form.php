<?php
include 'header.php';
include 'config.php';

if(!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$mensagem = '';

// Se o formulário foi enviado via POST
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome   = $_POST['produtonome'] ?? '';
    $preco  = $_POST['produtopreco'] ?? 0;
    $status = isset($_POST['produtostatus']) ? 'true' : 'false';

    $query = "INSERT INTO produto(produtonome, produtopreco, produtostatus)
              VALUES ('$nome', $preco, $status)";

    $resultado = pg_query($conn, $query);

    if($resultado) {
        $mensagem = '<p style="color:green">Produto cadastrado com sucesso!</p>';
    } else {
        $mensagem = '<p style="color:red">Erro ao cadastrar produto.</p>';
    }
}
?>

<h2>Cadastrar Produto</h2>

<?php echo $mensagem; ?>

<form action="produto_form.php" method="POST">
    <label>Nome:</label><br>
    <input type="text" name="produtonome" required><br><br>

    <label>Preço:</label><br>
    <input type="number" name="produtopreco" step="0.01" required><br><br>

    <label>
        <input type="checkbox" name="produtostatus"> Ativo
    </label><br><br>

    <input type="submit" value="Cadastrar">
    <a href="produto_form.php">Cadastrar Produto</a>
</form>

<?php pg_close($conn); include 'footer.php'; ?>
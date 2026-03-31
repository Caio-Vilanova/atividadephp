<?php
include 'header.php';
include 'config.php';
if(!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
$filtro = $_GET['nome'] ?? '';
$where = $filtro ? "WHERE produtonome ILIKE '%$filtro%'" : "";
$resultado = pg_query($conn, "SELECT * FROM produto $where ORDER BY idproduto");
?>
<h2>Produtos</h2>
<form method="GET" action="index.php">
    <input type="text" name="nome" value="<?php echo htmlspecialchars($filtro); ?>" placeholder="Buscar produto...">
    <input type="submit" value="Buscar">
</form>
<br>
<table border="1" width="100%">
    <tr bgcolor="#CCCCCC">
        <th>ID</th>
        <th>Nome</th>
        <th>Preço</th>
        <th>Status</th>
    </tr>
    <?php while ($linha = pg_fetch_assoc($resultado)): ?>
    <tr>
        <td><?php echo $linha["idproduto"]; ?></td>
        <td><?php echo $linha["produtonome"]; ?></td>
        <td>R$ <?php echo number_format($linha["produtopreco"], 2, ',', '.'); ?></td>
        <td><?php echo ($linha["produtostatus"] == "t") ? "Ativo" : "Desativado"; ?></td>
    </tr>
    <?php endwhile; ?>
</table>
<?php pg_close($conn); include 'footer.php'; ?>
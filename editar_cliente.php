<?php
require "conexao.php";

$id = intval($_GET["id"]);

$sql = "SELECT * FROM cliente WHERE id_cliente = $id";
$result = mysqli_query($conn, $sql);

if (!$result) {
  die("Erro: " . mysqli_error($conn));
}

$cliente = mysqli_fetch_assoc($result);
if (!$cliente) {
  die("Cliente não encontrado");
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Editar Cliente</title>
  <link rel="stylesheet" href="admin.css">
</head>

<body>
<div class="container">

<main class="content">
<div class="form-container">

<h2>Editar Cliente</h2>

<form action="salvar_edicao_cliente.php" method="post" class="form-conta">

<input type="hidden" name="id_cliente" value="<?= $cliente['id_cliente'] ?>">

<input type="text" name="nome" value="<?= htmlspecialchars($cliente['nome']) ?>" placeholder="Nome" required>

<input type="email" name="email" value="<?= htmlspecialchars($cliente['email']) ?>" placeholder="Email" required>

<input type="text" name="telefone" value="<?= htmlspecialchars($cliente['telefone']) ?>" placeholder="Telefone">

<input type="text" name="cpf" value="<?= htmlspecialchars($cliente['cpf']) ?>" placeholder="CPF">

<div class="form-botoes">
<button type="submit" class="btn btn-verde">Salvar Alterações</button>
<a href="adm.php#cadastro-cliente" class="btn btn-detalhes">Voltar</a>
</div>

</form>

</div>
</main>
</div>
</body>
</html>

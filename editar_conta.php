<?php
require "conexao.php";

$id = intval($_GET["id"]);

$sql = "SELECT * FROM conta_pagar WHERE id_conta = $id";
$result = mysqli_query($conn, $sql);

if (!$result) {
  die("Erro: " . mysqli_error($conn));
}

$conta = mysqli_fetch_assoc($result);
if (!$conta) {
  die("Conta não encontrada");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Editar Conta</title>
<link rel="stylesheet" href="admin.css">
</head>

<body>
<div class="container">
<main class="content">

<div class="form-container">

<h2>Editar Conta</h2>

<form action="salvar_edicao_conta.php" method="post" class="form-conta">

<input type="hidden" name="id_conta" value="<?= $conta['id_conta'] ?>">

<input type="text" name="descricao"
 value="<?= htmlspecialchars($conta['descricao']) ?>"
 placeholder="Descrição">

<input type="number" step="0.01" name="valor"
 value="<?= $conta['valor'] ?>"
 placeholder="Valor">

<input type="date" name="vencimento"
 value="<?= $conta['vencimento'] ?>">

<div class="form-botoes">
<button type="submit" class="btn btn-verde">Salvar Alterações</button>
<a href="adm.php#conta" class="btn btn-detalhes">Voltar</a>
</div>

</form>

</div>
</main>
</div>
</body>
</html>

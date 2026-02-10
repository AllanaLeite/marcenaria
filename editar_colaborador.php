<?php
require "conexao.php";

$id = intval($_GET["id"]);

$sql = "SELECT * FROM colaborador WHERE id_colaborador = $id";
$result = mysqli_query($conn, $sql);

if (!$result) {
  die("Erro: " . mysqli_error($conn));
}

$colab = mysqli_fetch_assoc($result);
if (!$colab) {
  die("Colaborador não encontrado");
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Editar Colaborador</title>
  <link rel="stylesheet" href="admin.css">
</head>

<body>
<div class="container">

<main class="content">
<div class="form-container">

<h2>Editar Colaborador</h2>

<form action="salvar_edicao_colaborador.php" method="post" class="form-conta">

<input type="hidden" name="id_colaborador" value="<?= $colab['id_colaborador'] ?>">

<input type="text" name="nome" value="<?= htmlspecialchars($colab['nome']) ?>" placeholder="Nome">
<input type="email" name="email" value="<?= htmlspecialchars($colab['email']) ?>" placeholder="Email">
<input type="text" name="cargo" value="<?= htmlspecialchars($colab['cargo']) ?>" placeholder="Cargo">

<input type="text" name="cpf" value="<?= htmlspecialchars($colab['cpf']) ?>" placeholder="CPF">
<input type="date" name="dt_nascimento" value="<?= $colab['dt_nascimento'] ?>">
<input type="text" name="telefone" value="<?= htmlspecialchars($colab['telefone']) ?>" placeholder="Telefone">

<input type="text" name="endereco" value="<?= htmlspecialchars($colab['endereco']) ?>" placeholder="Endereço">

<div class="form-botoes">
<button type="submit" class="btn btn-verde">Salvar Alterações</button>
<a href="adm.php#colaboradores" class="btn btn-detalhes">Voltar</a>
</div>

</form>

</div>
</main>
</div>
</body>
</html>

<?php
session_start();
require_once "conexao.php";

if (!isset($_SESSION["id_cliente"])) {
  header("location: login.php");
  exit;
}

$id_cliente = (int)$_SESSION["id_cliente"];

$sql = "SELECT nome, email, telefone, endereco, cpf FROM cliente WHERE id_cliente = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_cliente);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

$cli = mysqli_fetch_assoc($res);
if (!$cli) {
  die("Cliente não encontrado.");
}

$ok = isset($_GET["ok"]);
$erro = $_GET["erro"] ?? "";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Minha conta</title>
  <link rel="stylesheet" href="cadastro-cliente.css">
</head>
<body>

<nav class="menu">
  <div class="logo-menu">
    <img src="imagens/logobranco.png" alt="Logo da empresa">
  </div>
  <ul>
    <li><a href="index.php">𝐈𝐍𝐈́𝐂𝐈𝐎</a></li>
    <li><a href="orcamento.php">𝐅𝐀𝐂̧𝐀 𝐒𝐄𝐔 𝐎𝐑𝐂̧𝐀𝐌𝐄𝐍𝐓𝐎</a></li>
    <li><a href="contato.php">𝐂𝐎𝐍𝐓𝐀𝐓𝐎</a></li>
    <li><a href="admin-login.php">𝐀𝐃𝐌</a></li>
  </ul>

  <div class="usuario-logado">
    Bem-vindo(a), <?= htmlspecialchars($_SESSION["nome_cliente"] ?? $cli["nome"]) ?>!
    <a href="logout.php">Sair</a>
  </div>
</nav>

<main class="page-content">
  <section class="cadastro-container">
    <img src="imagens/logosemfundo.png" alt="Logo TN Marcenaria">

    <h2>Minha conta</h2>

    <?php if ($ok): ?>
      <p style="color:green; margin-bottom:12px;">Dados atualizados com sucesso!</p>
    <?php endif; ?>

    <?php if ($erro === "email_ja_existe"): ?>
      <p style="color:red; margin-bottom:12px;">Esse e-mail já está sendo usado por outra conta.</p>
    <?php elseif ($erro === "senha_fraca"): ?>
      <p style="color:red; margin-bottom:12px;">A senha precisa ter pelo menos 6 caracteres.</p>
    <?php endif; ?>

    <form action="atualizar-cliente.php" method="post">
      <label>Nome</label>
      <input type="text" name="nome" required value="<?= htmlspecialchars($cli["nome"]) ?>">

      <label>E-mail</label>
      <input type="email" name="email" required value="<?= htmlspecialchars($cli["email"]) ?>">

      <label>Telefone</label>
      <input type="text" name="telefone" value="<?= htmlspecialchars($cli["telefone"] ?? "") ?>">

      <label>Endereço</label>
      <input type="text" name="endereco" value="<?= htmlspecialchars($cli["endereco"] ?? "") ?>">

      <label>CPF</label>
      <input type="text" name="cpf" value="<?= htmlspecialchars($cli["cpf"] ?? "") ?>">

      <hr style="margin: 16px 0;">

      <label>Nova senha</label>
      <input type="password" name="nova_senha" placeholder="Deixe em branco para não alterar">

      <button type="submit">Salvar alterações</button>
    </form>

    <p style="margin-top:14px;">
      <a href="orcamento.php">Voltar</a>
    </p>
  </section>
</main>

</body>
</html>

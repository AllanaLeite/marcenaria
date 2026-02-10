<?php
require_once "conexao.php";

$email     = $_POST['email'] ?? '';
$codigo    = $_POST['codigo'] ?? '';
$senhaNova = $_POST['senha'] ?? '';

$tipo = "erro"; // sucesso | erro
$mensagem = "Dados incompletos. Volte e tente novamente.";

if ($email != '' && $codigo != '' && $senhaNova != '') {

  // busca cliente
  $sql = "SELECT codigo_recuperacao, codigo_expira 
          FROM cliente 
          WHERE email = ?";
  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, "s", $email);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);

  if (mysqli_num_rows($result) == 1) {
    $cliente = mysqli_fetch_assoc($result);

    if ($cliente['codigo_recuperacao'] !== $codigo) {
      $mensagem = "Código inválido. Verifique e tente novamente.";
    } elseif (!$cliente['codigo_expira'] || strtotime($cliente['codigo_expira']) < time()) {
      $mensagem = "Código expirado. Solicite um novo código.";
    } else {
      // atualiza senha
      $senhaHash = password_hash($senhaNova, PASSWORD_DEFAULT);

      $sql = "UPDATE cliente
              SET senha = ?,
                  codigo_recuperacao = NULL,
                  codigo_expira = NULL
              WHERE email = ?";
      $stmt = mysqli_prepare($conn, $sql);
      mysqli_stmt_bind_param($stmt, "ss", $senhaHash, $email);
      mysqli_stmt_execute($stmt);

      $tipo = "sucesso";
      $mensagem = "Senha alterada com sucesso! Agora você já pode fazer login.";
    }
  } else {
    $mensagem = "E-mail não encontrado.";
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Nova senha</title>

  <!-- MESMO CSS DO LOGIN -->
  <link rel="stylesheet" href="style_login.css">

  <style>
    /* só um detalhe pra mensagem ficar bonita */
    .msg-box{
      margin-top: 10px;
      padding: 12px 14px;
      border-radius: 8px;
      font-size: 14px;
      text-align: center;
    }
    .msg-sucesso{
      background: #e8f6ee;
      border: 1px solid #1e7e34;
      color: #1e7e34;
    }
    .msg-erro{
      background: #fdecec;
      border: 1px solid #b02a37;
      color: #b02a37;
    }
    .btn-voltar{
      display: inline-block;
      margin-top: 14px;
      text-decoration: none;
      padding: 10px 14px;
      border-radius: 6px;
      background: #000;
      color: #fff;
    }
  </style>
</head>
<body>

<!-- MENU PADRÃO -->
<nav class="menu">
  <div class="logo-menu">
    <img src="imagens/logobranco.png" alt="Logo">
  </div>
  <ul>
    <li><a href="index.php">INÍCIO</a></li>
    <li><a href="orcamento.php">FAÇA SEU ORÇAMENTO</a></li>
    <li><a href="contato.php">CONTATO</a></li>
    <li><a href="login.php">ENTRAR</a></li>
  </ul>
</nav>

<!-- CONTAINER IGUAL AO LOGIN -->
<div class="login-container">
  <h2>Recuperação de Senha</h2>

  <div class="msg-box <?= $tipo === 'sucesso' ? 'msg-sucesso' : 'msg-erro' ?>">
    <?= htmlspecialchars($mensagem) ?>
  </div>

  <?php if ($tipo === 'sucesso') { ?>
    <a class="btn-voltar" href="login.php">Fazer login</a>
  <?php } else { ?>
    <a class="btn-voltar" href="recuperar-senha.php">Tentar novamente</a>
  <?php } ?>
</div>

</body>
</html>

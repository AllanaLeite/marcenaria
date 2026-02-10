<?php
$email = $_GET['email'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Verificar Código</title>

  <!-- usa o mesmo css do login -->
  <link rel="stylesheet" href="style_login.css">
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
  <p>Digite o código enviado ao seu e-mail</p>

  <?php if (isset($_GET['erro'])) { ?>
    <p style="color:#8b1e1e; font-weight:bold; margin-bottom:10px;">
      Código inválido ou expirado. Peça um novo código.
    </p>
  <?php } ?>

  <?php if ($email == '') { ?>
    <p style="color:#8b1e1e; font-weight:bold;">
      E-mail não informado. Volte e tente novamente.
    </p>
    <a href="esqueci_senha.php">Voltar</a>
  <?php } else { ?>

    <form action="nova_senha.php" method="post">
      <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">

      <label>Código</label>
      <input type="text" name="codigo" placeholder="Código de 6 dígitos" required maxlength="6">

      <label>Nova senha</label>
      <input type="password" name="senha" placeholder="Nova senha" required>

      <button type="submit">Alterar senha</button>
    </form>

  <?php } ?>
</div>

</body>
</html>

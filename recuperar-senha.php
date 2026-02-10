<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recuperar senha</title>
  <link rel="stylesheet" href="cadastro-cliente.css">
</head>

<body>

<!-- MENU -->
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
</nav>

<main class="page-content">
  <section class="cadastro-container">
    <img src="imagens/logosemfundo.png" alt="Logo TN Marcenaria">

    <h2>Recuperar senha</h2>

    <p style="font-size:14px; color:#555; margin-bottom:14px;">
      Informe o e-mail cadastrado para receber o código de recuperação.
    </p>

    <?php if (isset($_GET['ok'])) { ?>
      <p style="color:green; font-weight:bold; margin-bottom:12px;">
        Código enviado! Verifique seu e-mail.
      </p>
    <?php } ?>

    <?php if (isset($_GET['erro'])) { ?>
      <p style="color:#8b1e1e; font-weight:bold; margin-bottom:12px;">
        <?php
          $msg = $_GET['erro'];
          if ($msg === 'nao_encontrado') echo "E-mail não encontrado.";
          else if ($msg === 'vazio') echo "Informe um e-mail válido.";
          else echo "Não foi possível enviar o código. Tente novamente.";
        ?>
      </p>
    <?php } ?>

    <form action="enviar-codigo.php" method="post">
      <label for="email">E-mail cadastrado</label>
      <input type="email" name="email" id="email" required>

      <button type="submit">Enviar código</button>
    </form>

    <p style="margin-top:14px;">
      <a href="login.php">Voltar para o login</a>
    </p>
  </section>
</main>

</body>
</html>

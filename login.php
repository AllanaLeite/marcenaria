<?php
session_start();

/* conexão com o banco */
$host = "localhost";
$user = "root";
$senha = "";
$banco = "marcenaria";

$conn = mysqli_connect($host, $user, $senha, $banco);

if (!$conn) {
  die("erro na conexão: " . mysqli_connect_error());
}

$erro = "";
$sucesso = "";

/* mensagem pós troca de senha */
if (isset($_GET['senha']) && $_GET['senha'] === 'alterada') {
  $sucesso = "Senha alterada com sucesso! Faça login novamente.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $email = trim($_POST["email"] ?? "");
  $senhaDigitada = $_POST["senha"] ?? "";

  $sql = "SELECT * FROM cliente WHERE email = ? LIMIT 1";
  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, "s", $email);
  mysqli_stmt_execute($stmt);
  $resultado = mysqli_stmt_get_result($stmt);

  if (mysqli_num_rows($resultado) === 1) {

    $cliente = mysqli_fetch_assoc($resultado);
    $senhaBanco = $cliente["senha"];

    $senhaCorreta = false;
    $veioDeMd5 = false;

    /* senha nova (password_hash) */
    if (!empty($senhaBanco) && password_verify($senhaDigitada, $senhaBanco)) {
      $senhaCorreta = true;
    }

    /* senha antiga (md5) */
    if (!$senhaCorreta && $senhaBanco === md5($senhaDigitada)) {
      $senhaCorreta = true;
      $veioDeMd5 = true;
    }

    if ($senhaCorreta) {

      /* MIGRAÇÃO AUTOMÁTICA: se era md5, salva como password_hash */
      if ($veioDeMd5) {
        $novoHash = password_hash($senhaDigitada, PASSWORD_DEFAULT);
        $sqlUp = "UPDATE cliente SET senha = ? WHERE id_cliente = ?";
        $stmtUp = mysqli_prepare($conn, $sqlUp);
        mysqli_stmt_bind_param($stmtUp, "si", $novoHash, $cliente["id_cliente"]);
        mysqli_stmt_execute($stmtUp);
      }

      $_SESSION["id_cliente"] = $cliente["id_cliente"];
      $_SESSION["nome_cliente"] = $cliente["nome"];
      $_SESSION["email_cliente"] = $cliente["email"];

      header("location: orcamento.php");
      exit;

    } else {
      $erro = "E-mail ou senha incorretos!";
    }

  } else {
    $erro = "E-mail ou senha incorretos!";
  }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Login Cliente</title>
  <link rel="stylesheet" href="style_login.css">
</head>

<body>

<nav class="menu">
  <div class="logo-menu">
    <img src="imagens/logobranco.png" alt="Logo">
  </div>
  <ul>
    <li><a href="index.php">𝐈𝐍𝐈́𝐂𝐈𝐎</a></li>
            <li><a href="orcamento.php">𝐅𝐀𝐂̧𝐀 𝐒𝐄𝐔 𝐎𝐑𝐂̧𝐀𝐌𝐄𝐍𝐓𝐎</a></li>
            <li><a href="contato.php">𝐂𝐎𝐍𝐓𝐀𝐓𝐎</a></li>
            <li><a href="admin-login.php">𝐀𝐃𝐌</a></li>
  </ul>
</nav>

<div class="login-container">
  <h2>Login Cliente</h2>

  <?php if (!empty($sucesso)) { ?>
    <p style="color:green; font-weight:bold;"><?= $sucesso ?></p>
  <?php } ?>

  <?php if (!empty($erro)) { ?>
    <p style="color:red;"><?= $erro ?></p>
  <?php } ?>

  <form method="post">
    <label>E-mail:</label>
    <input type="email" name="email" required>

    <label>Senha:</label>
    <input type="password" name="senha" required>

    <button type="submit">Entrar</button>
  </form>

  <p class="recuperar">
    <a href="recuperar-senha.php">Esqueci minha senha</a>
  </p>

  <p>Não tem conta? <a href="cadastro-cliente.php">Cadastre-se</a></p>
</div>

</body>
</html>

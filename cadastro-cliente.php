<?php
// conexão com o banco
$host = "localhost";
$user = "root";
$senha = "";
$banco = "marcenaria";

$conn = mysqli_connect($host, $user, $senha, $banco);
if (!$conn) {
  die("erro na conexão: " . mysqli_connect_error());
}

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $nome     = trim($_POST["nome"] ?? "");
  $email    = trim($_POST["email"] ?? "");
  $telefone = trim($_POST["telefone"] ?? "");
  $endereco = trim($_POST["endereco"] ?? "");
  $cpfRaw   = trim($_POST["cpf"] ?? "");
  $senhaDigitada = $_POST["senha"] ?? "";

  // normaliza CPF (remove tudo que não é número)
  $cpfDigits = preg_replace('/\D+/', '', $cpfRaw);
  $cpf = ($cpfDigits === "") ? null : $cpfDigits; // se vazio, vira NULL

  if ($nome === "" || $email === "" || $telefone === "" || $endereco === "" || $senhaDigitada === "") {
    $erro = "Preencha todos os campos.";
  } else {

    // criptografa senha
    $senhaHash = password_hash($senhaDigitada, PASSWORD_DEFAULT);

    // verifica email duplicado
    $sqlCheck = "SELECT id_cliente FROM cliente WHERE email = ?";
    $stmtCheck = mysqli_prepare($conn, $sqlCheck);
    mysqli_stmt_bind_param($stmtCheck, "s", $email);
    mysqli_stmt_execute($stmtCheck);
    mysqli_stmt_store_result($stmtCheck);

    if (mysqli_stmt_num_rows($stmtCheck) > 0) {
      $erro = "E-mail já cadastrado!";
    } else {

      // INSERT agora com cpf + endereco
      $sql = "INSERT INTO cliente (nome, email, senha, telefone, cpf, endereco)
              VALUES (?, ?, ?, ?, ?, ?)";
      $stmt = mysqli_prepare($conn, $sql);

    
      mysqli_stmt_bind_param($stmt, "ssssss", $nome, $email, $senhaHash, $telefone, $cpf, $endereco);

      if (mysqli_stmt_execute($stmt)) {
        header("Location: login.php");
        exit;
      } else {
        $erro = "erro ao cadastrar cliente: " . mysqli_error($conn);
      }
    }
  }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cadastro Cliente - TN Marcenaria</title>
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
</nav>

<main class="page-content">
  <section class="cadastro-container">
    <img src="imagens/logosemfundo.png" alt="Logo TN Marcenaria">
    <h2>Cadastro Cliente</h2>

    <?php if ($erro != "") { ?>
      <p style="color:red;"><?php echo $erro; ?></p>
    <?php } ?>

    <form method="post">
      <label for="nome">Nome</label>
      <input id="nome" name="nome" type="text" required>

      <label for="email">E-mail</label>
      <input id="email" name="email" type="email" required>

      <label for="telefone">Telefone</label>
      <input id="telefone" name="telefone" type="text" required>

      <label for="cpf">CPF</label>
      <input id="cpf" name="cpf" type="text" placeholder="Somente números" required>

      <label for="endereco">Endereço</label>
      <input id="endereco" name="endereco" type="text" required>

      <label for="senha">Senha</label>
      <input id="senha" name="senha" type="password" required>

      <button type="submit">Cadastrar</button>
    </form>

    <p>Já tem conta? <a href="login.php">Faça login</a></p>
  </section>
</main>

</body>
</html>

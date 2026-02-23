<?php
session_start();
require_once "conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $prontuario = $_POST["prontuario"] ?? "";
    $senha = $_POST["senha"] ?? "";

    if (!empty($prontuario) && !empty($senha)) {

        $sql = "select id_colaborador, nome, cargo, senha 
                from colaborador 
                where prontuario = ?";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $prontuario);
        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($resultado) === 1) {

            $colaborador = mysqli_fetch_assoc($resultado);

            $senhaBanco = $colaborador["senha"];
$ok = false;

// senha moderna (password_hash)
if (password_verify($senha, $senhaBanco)) {
  $ok = true;
}

// compatibilidade (caso alguém tenha sido salvo com md5 no passado)
if ($senhaBanco === md5($senha)) {
  $ok = true;
}

if ($ok) {


                $_SESSION["id_colaborador"] = $colaborador["id_colaborador"];
                $_SESSION["nome_colaborador"] = $colaborador["nome"];
                $_SESSION["cargo_colaborador"] = $colaborador["cargo"];

                header("location: adm.php");
                exit;
            } else {
                $erro = "senha incorreta!";
            }

        } else {
            $erro = "prontuário não encontrado!";
        }

    } else {
        $erro = "preencha todos os campos!";
    }
}
?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Administrador</title>
  <link rel="stylesheet" href="style_login.css">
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

  <div class="login-container">

    <h2>Login Administrador</h2>

    <?php if (!empty($erro)) { ?>
      <p style="color: red; text-align: center; margin-bottom: 10px;">
        <?= $erro ?>
      </p>
    <?php } ?>

    <form method="post">

      <label for="prontuario">Prontuário:</label>
      <input type="text" name="prontuario" id="prontuario" required>

      <label for="senha">Senha:</label>
      <input type="password" name="senha" id="senha" required>

      <button type="submit">Entrar</button>

    </form>

  </div>

</body>
</html>

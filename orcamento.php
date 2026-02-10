<?php
session_start();
require_once "conexao.php";

if (!isset($_SESSION["id_cliente"])) {
  header("location: login.php");
  exit;
}

$id_cliente = (int)$_SESSION["id_cliente"];

// Busca dados do cliente logado (nome/telefone/endereco/cpf)
$sqlCli = "SELECT nome, telefone, endereco, cpf FROM cliente WHERE id_cliente = $id_cliente";
$resCli = mysqli_query($conn, $sqlCli);

if (!$resCli) {
  die("Erro ao buscar cliente: " . mysqli_error($conn));
}

$cli = mysqli_fetch_assoc($resCli);
if (!$cli) {
  die("Cliente não encontrado.");
}

// Nome a exibir no topo (mantém seu padrão)
$nomeTopo = $_SESSION["nome_cliente"] ?? $cli["nome"];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Orçamento</title>
  <link rel="stylesheet" href="style_orcamento.css">

  <style>
    /* MODAL */
    .mensagem-orcamento {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.6);
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }

    .mensagem-box {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      max-width: 400px;
      width: 90%;
      text-align: center;
    }

    .mensagem-box img {
      max-width: 120px;
      margin-bottom: 15px;
    }

    .mensagem-box button {
      margin-top: 20px;
      padding: 10px 20px;
      border: none;
      background: #000;
      color: #fff;
      cursor: pointer;
      border-radius: 5px;
    }

    /* Só pra ficar bonito: campos do cadastro readonly */
    .readonly-info {
      background: #f7f7f7;
      border: 1px solid #ddd;
      padding: 10px;
      border-radius: 8px;
      width: 100%;
      max-width: 520px;
    }

    .readonly-info label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
    }

    .readonly-info input {
      width: 100%;
      padding: 10px;
      margin-top: 6px;
      border-radius: 8px;
      border: 1px solid #ccc;
    }

    /* ✅ ÍCONE (BONEQUINHO) DA CONTA */
    .usuario-logado {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .usuario-logado a {
      margin-left: 10px;
      text-decoration: none;
    }

    .perfil-icone {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 34px;
      height: 34px;
      border-radius: 50%;
      border: 1px solid #c9a24c;
      color: #c9a24c;
      text-decoration: none;
      font-size: 18px;
      font-weight: 700;
      transition: 0.2s;
      margin-left: 6px;
    }

    .perfil-icone:hover {
      background: rgba(201,162,76,0.12);
    }
  </style>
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

  <!-- ✅ APARECE SÓ QUANDO ESTÁ LOGADO (você já tem essa parte) -->
  <div class="usuario-logado">
    <span>Bem-vindo(a), <?php echo htmlspecialchars($nomeTopo); ?>!</span>

    <a href="logout.php">Sair</a>

    <!-- ✅ BONEQUINHO (MINHA CONTA) -->
    <a href="cliente-perfil.php" class="perfil-icone" title="Minha conta">👤</a>
  </div>
</nav>

<section style="padding: 40px;">
  <h1>𝐒𝐨𝐥𝐢𝐜𝐢𝐭𝐞 𝐬𝐞𝐮 𝐎𝐫𝐜̧𝐚𝐦𝐞𝐧𝐭𝐨</h1>

  <!-- FORM DO ORÇAMENTO -->
  <form action="enviar_orcamento.php" method="post">
    <!-- REMOVIDO: id_cliente hidden (SEGURANÇA: vem da sessão no enviar_orcamento.php) -->

    <label>Finalidade do móvel:</label><br>
    <input type="text" name="finalidade"><br><br>

    <label>Altura (cm):</label><br>
    <input type="number" step="0.01" name="altura_cm"><br><br>

    <label>Largura (cm):</label><br>
    <input type="number" step="0.01" name="largura_cm"><br><br>

    <label>Profundidade (cm):</label><br>
    <input type="number" step="0.01" name="profundidade_cm"><br><br>

    <label>Tipo de material:</label><br>
    <input type="text" name="tipo_material"><br><br>

    <label>Acabamento:</label><br>
    <textarea name="acabamento"></textarea><br><br>

    <label>Estilo:</label><br>
    <textarea name="estilo"></textarea><br><br>

    <label>Funcionalidades desejadas:</label><br>
    <textarea name="funcionalidades"></textarea><br><br>

    <label>Restrições:</label><br>
    <textarea name="restricoes"></textarea><br><br>

    <label>Prazo desejado:</label><br>
    <input type="date" name="prazo_entrega"><br><br>

    <button type="submit">Enviar orçamento</button>
  </form>
</section>

<!-- MODAL -->
<div id="mensagem-orcamento" class="mensagem-orcamento">
  <div class="mensagem-box">
    <img src="imagens/logosemfundo.png" alt="TN Marcenaria">
    <h2>Orçamento enviado com sucesso!</h2>
    <p>
      A <strong>TN Marcenaria</strong> recebeu seu pedido e em breve
      entrará em contato para dar continuidade ao seu projeto.
    </p>
    <button onclick="voltarInicio()">Voltar para a página inicial</button>
  </div>
</div>

<script>
<?php if (isset($_GET['enviado'])) { ?>
  document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("mensagem-orcamento").style.display = "flex";
  });
<?php } ?>

function voltarInicio() {
  window.location.href = "index.php";
}
</script>

</body>
</html>

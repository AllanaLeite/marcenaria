<?php
require "conexao.php";

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
if ($id <= 0) {
  die("ID inválido.");
}

$sql = "SELECT * FROM orcamento WHERE id_orcamento = $id";
$result = mysqli_query($conn, $sql);
if (!$result) {
  die("Erro na consulta: " . mysqli_error($conn));
}

$orc = mysqli_fetch_assoc($result);
if (!$orc) {
  die("Orçamento não encontrado.");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Editar Orçamento #<?= $orc["id_orcamento"] ?></title>

  <!-- CSS do seu painel -->
  <link rel="stylesheet" href="admin.css">
</head>
<body>

  <div class="container">
    <!-- SIDEBAR (igual ao admin) -->
    <aside class="sidebar">
      <div class="logo-area">
        <!-- ajuste o caminho da logo se necessário -->
        <img src="logo.png" alt="Logo">
        <h2>Administração</h2>
      </div>

      <ul>
        <li><a class="tab-btn" href="adm.php#solicitacoes">Solicitações</a></li>
        <li><a class="tab-btn" href="adm.php#finalizados">Finalizados</a></li>
        <li><a class="tab-btn" href="adm.php#cadastro-cliente">Cadastro Cliente</a></li>
        <li><a class="tab-btn active" href="adm.php#pendentes">Pendentes</a></li>
        <li><a class="tab-btn" href="adm.php#conta">Conta a Pagar</a></li>
        <li><a class="tab-btn" href="adm.php#colaboradores">Colaboradores</a></li>
        <li><a class="tab-btn" href="logout.php">Sair</a></li>
      </ul>
    </aside>

    <!-- CONTEÚDO -->
    <main class="content">

      <section class="tab-content active" id="editar-orcamento">
        <div class="form-container">
          <h2>Editar Orçamento #<?= $orc["id_orcamento"] ?></h2>

          <form action="salvar_edicao_orcamento.php" method="post" class="form-conta">
            <input type="hidden" name="id_orcamento" value="<?= $orc["id_orcamento"] ?>">

            <input type="text" name="nome_contato" placeholder="Nome do contato"
              value="<?= htmlspecialchars($orc["nome_contato"] ?? "") ?>">

            <input type="text" name="telefone_contato" placeholder="Telefone do contato"
              value="<?= htmlspecialchars($orc["telefone_contato"] ?? "") ?>">

            <input type="text" name="finalidade" placeholder="Finalidade"
              value="<?= htmlspecialchars($orc["finalidade"] ?? "") ?>">

            <input type="text" name="tipo_material" placeholder="Tipo de material"
              value="<?= htmlspecialchars($orc["tipo_material"] ?? "") ?>">

            <input type="text" name="acabamento" placeholder="Acabamento"
              value="<?= htmlspecialchars($orc["acabamento"] ?? "") ?>">

            <input type="text" name="estilo" placeholder="Estilo"
              value="<?= htmlspecialchars($orc["estilo"] ?? "") ?>">

            <input type="number" step="0.01" name="altura_cm" placeholder="Altura (cm)"
              value="<?= htmlspecialchars($orc["altura_cm"] ?? "") ?>">

            <input type="number" step="0.01" name="largura_cm" placeholder="Largura (cm)"
              value="<?= htmlspecialchars($orc["largura_cm"] ?? "") ?>">

            <input type="number" step="0.01" name="profundidade_cm" placeholder="Profundidade (cm)"
              value="<?= htmlspecialchars($orc["profundidade_cm"] ?? "") ?>">

            <input type="date" name="prazo_entrega"
              value="<?= htmlspecialchars($orc["prazo_entrega"] ?? "") ?>">

            <textarea name="funcionalidades" placeholder="Funcionalidades" class="textarea-full"><?= htmlspecialchars($orc["funcionalidades"] ?? "") ?></textarea>

            <textarea name="restricoes" placeholder="Restrições" class="textarea-full"><?= htmlspecialchars($orc["restricoes"] ?? "") ?></textarea>

            <div class="form-botoes">
              <button type="submit" class="btn btn-verde">Salvar Alterações</button>
              <a href="adm.php#pendentes" class="btn btn-detalhes">Voltar</a>
            </div>
          </form>
        </div>
      </section>

    </main>
  </div>

</body>
</html>

<?php  
require_once "conexao.php";

/* SOLICITAÇÕES */
$sqlSolicitacoes = "select * from orcamento 
where status = 'novo'
order by data_solicitacao desc";
$resultSolicitacoes = mysqli_query($conn, $sqlSolicitacoes);

/* Pendentes */

$sqlPendentes = "select * from orcamento 
where status = 'pendente'
order by data_atualizacao desc";
$resultPendentes = mysqli_query($conn, $sqlPendentes);

/* finalizados */
$sqlFinalizados = "select * from orcamento 
where status = 'finalizado' 
order by id_orcamento desc";

$resultFinalizados = mysqli_query($conn, $sqlFinalizados);


/* CLIENTES */
$busca = "";

if (isset($_GET['busca']) && $_GET['busca'] != "") {
  $busca = mysqli_real_escape_string($conn, $_GET['busca']);
  $sqlClientes = "select id_cliente, nome, email, telefone, endereco
                  from cliente
                  where nome like '%$busca%'
                  order by nome";
} else {
  $sqlClientes = "select id_cliente, nome, email, telefone, endereco
                  from cliente
                  order by id_cliente desc";
}

$resultClientes = mysqli_query($conn, $sqlClientes);

if (!$resultClientes) {
  die("Erro ao buscar clientes: " . mysqli_error($conn));
}



/* clientes aprovados */

$sqlAprovados = "SELECT id_cliente, nome, email, telefone, cpf, endereco, aprovado_em
                 FROM cliente
                 WHERE aprovado = 1
                 ORDER BY aprovado_em DESC";

/* COLABORADORES */
$sql = "select * from colaborador order by id_colaborador desc";
$result = mysqli_query($conn, $sql);

/* CONTAS A PAGAR */
if (isset($_POST['marcar_pago'])) {
  $id_conta = $_POST['id_conta'];

  $sql = "update conta_pagar 
          set pago = 1, data_pagamento = curdate() 
          where id_conta = ?";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$id_conta]);

  header("location: " . $_SERVER['PHP_SELF'] . "#conta");
  exit;
}

$sqlContas = "select * from conta_pagar order by vencimento asc";
$resultContas = mysqli_query($conn, $sqlContas);
$hoje = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Painel Administrativo</title>
  <link rel="stylesheet" href="admin.css">
</head>

<body>
<div class="container">

<aside class="sidebar">
  <div class="logo-area">
    <img src="imagens/logosemfundo.png">
    <h2>Administração</h2>
  </div>

  <ul>
  <li><a class="tab-btn" href="#solicitacoes">Solicitações</a></li>
  <li><a class="tab-btn" href="#pendentes">Pendentes</a></li>
  <li><a class="tab-btn" href="#finalizados">Finalizados</a></li>
  <li><a class="tab-btn" href="#cadastro-cliente">Cadastros</a></li>
  <li><a href="#clientes" class="tab-btn" onclick="ativarAba('clientes')">Clientes</a></li>
  <li><a class="tab-btn" href="#conta">Conta a Pagar</a></li>
  <li><a class="tab-btn" href="#colaboradores">Colaboradores</a></li>

  <li><a class="tab-btn sair-btn" href="index.php">Sair</a></li>
</ul>

</aside>

<main class="content">


    <!-- SOLICITAÇÔES -->
<section id="solicitacoes" class="tab-content active">
  <h1>Solicitações de Orçamento</h1>

  <table id="colaboradores-table">
    <thead>
      <tr>
        <th>Cliente</th>
        <th>Telefone</th>
        <th>Finalidade</th>
        <th>Ações</th>
      </tr>
    </thead>

    <tbody>
    <?php if (mysqli_num_rows($resultSolicitacoes) > 0): ?>
    <?php while ($orc = mysqli_fetch_assoc($resultSolicitacoes)): ?>

      <!-- LINHA PRINCIPAL (LISTA) -->
      <tr>
        <td><strong><?= htmlspecialchars($orc['nome_contato']) ?></strong></td>
        <td><?= htmlspecialchars($orc['telefone_contato']) ?></td>
        <td><?= htmlspecialchars($orc['finalidade']) ?></td>
        <td>
          <form action="aceitar_orcamento.php" method="post" style="display:inline;">
            <input type="hidden" name="id_orcamento" value="<?= $orc['id_orcamento'] ?>">
            <button class="btn-acao btn-pago">Aceitar</button>
          </form>

          <form action="negar_orcamento.php" method="post" style="display:inline;">
            <input type="hidden" name="id_orcamento" value="<?= $orc['id_orcamento'] ?>">
            <button class="btn-acao btn-excluir"
              onclick="return confirm('Deseja negar este orçamento?')">
              Negar
            </button>
          </form>

          <button class="btn-acao btn-detalhes"
        onclick="toggleDetalhes(<?= $orc['id_orcamento'] ?>)">
  Detalhes
</button>

        </td>
      </tr>

      <!-- DETALHES (ESCONDIDO) -->
      <tr id="detalhes-<?= $orc['id_orcamento'] ?>" style="display:none;">
        <td colspan="4">

          <p><strong>Altura:</strong> <?= $orc['altura_cm'] ?> cm</p>
          <p><strong>Largura:</strong> <?= $orc['largura_cm'] ?> cm</p>
          <p><strong>Profundidade:</strong> <?= $orc['profundidade_cm'] ?> cm</p>

          <p><strong>Tipo de material:</strong> <?= htmlspecialchars($orc['tipo_material']) ?></p>
          <p><strong>Acabamento:</strong> <?= htmlspecialchars($orc['acabamento']) ?></p>
          <p><strong>Estilo:</strong> <?= htmlspecialchars($orc['estilo']) ?></p>

          <p><strong>Funcionalidades:</strong><br>
            <?= nl2br(htmlspecialchars($orc['funcionalidades'])) ?>
          </p>

          <p><strong>Restrições:</strong><br>
            <?= nl2br(htmlspecialchars($orc['restricoes'])) ?>
          </p>

          <p><strong>Prazo desejado:</strong>
            <?= date('d/m/Y', strtotime($orc['prazo_entrega'])) ?>
          </p>

          <?php if (!empty($orc['fotos_links'])): ?>
            <p>
              <strong>Fotos / vídeos:</strong>
              <a href="<?= htmlspecialchars($orc['fotos_links']) ?>" target="_blank">
                visualizar
              </a>
            </p>
          <?php endif; ?>

        </td>
      </tr>

    <?php endwhile; ?>
    <?php else: ?>
      <tr>
        <td colspan="4" style="text-align:center;">
          Nenhuma solicitação no momento
        </td>
      </tr>
    <?php endif; ?>
    </tbody>
  </table>
</section>




<!-- FINALIZADOS -->
<section id="finalizados" class="tab-content">
  <h1>Orçamentos Finalizados</h1>

  <table id="colaboradores-table">
    <thead>
      <tr>
        <th>Cliente</th>
        <th>Telefone</th>
        <th>Finalidade</th>
        <th>Início</th>
        <th>Término</th>
        <th>Ações</th>
      </tr>
    </thead>

    <tbody>
    <?php if (mysqli_num_rows($resultFinalizados) > 0): ?>
    <?php while ($orc = mysqli_fetch_assoc($resultFinalizados)): ?>

      <!-- LINHA PRINCIPAL -->
      <tr>
        <td><strong><?= htmlspecialchars($orc['nome_contato']) ?></strong></td>
        <td><?= htmlspecialchars($orc['telefone_contato']) ?></td>
        <td><?= htmlspecialchars($orc['finalidade']) ?></td>

        <td>
          <?= $orc['data_inicio']
            ? date('d/m/Y', strtotime($orc['data_inicio']))
            : '-' ?>
        </td>

        <td>
          <?= $orc['data_termino']
            ? date('d/m/Y', strtotime($orc['data_termino']))
            : '-' ?>
        </td>

        <td>
          <button class="btn-acao btn-detalhes"
        onclick="toggleDetalhes(<?= $orc['id_orcamento'] ?>)">
  Detalhes
</button>


          <form action="excluir_orcamento.php" method="post" style="display:inline;">
            <input type="hidden" name="id_orcamento" value="<?= $orc['id_orcamento'] ?>">
            <button class="btn-acao btn-excluir"
              onclick="return confirm('Deseja excluir este orçamento finalizado?')">
              Excluir
            </button>
          </form>
        </td>
      </tr>

      <!-- DETALHES -->
      <tr id="detalhes-<?= $orc['id_orcamento'] ?>" style="display:none;">
        <td colspan="6">

          <p><strong>Altura:</strong> <?= $orc['altura_cm'] ?> cm</p>
          <p><strong>Largura:</strong> <?= $orc['largura_cm'] ?> cm</p>
          <p><strong>Profundidade:</strong> <?= $orc['profundidade_cm'] ?> cm</p>

          <p><strong>Material:</strong> <?= htmlspecialchars($orc['tipo_material']) ?></p>
          <p><strong>Acabamento:</strong> <?= htmlspecialchars($orc['acabamento']) ?></p>
          <p><strong>Estilo:</strong> <?= htmlspecialchars($orc['estilo']) ?></p>

          <p><strong>Funcionalidades:</strong><br>
            <?= nl2br(htmlspecialchars($orc['funcionalidades'])) ?>
          </p>

          <p><strong>Restrições:</strong><br>
            <?= nl2br(htmlspecialchars($orc['restricoes'])) ?>
          </p>

          <?php if (!empty($orc['fotos_links'])): ?>
            <p>
              <strong>Fotos / vídeos:</strong>
              <a href="<?= htmlspecialchars($orc['fotos_links']) ?>" target="_blank">
                visualizar
              </a>
            </p>
          <?php endif; ?>

          

        </td>
      </tr>

    <?php endwhile; ?>
    <?php else: ?>
      <tr>
        <td colspan="6" style="text-align:center;">
          Nenhum orçamento finalizado
        </td>
      </tr>
    <?php endif; ?>
    </tbody>
  </table>
</section>



<!-- PENDENTES -->

<section id="pendentes" class="tab-content">
  <h1>Orçamentos Pendentes</h1>

  <table id="colaboradores-table">
    <thead>
      <tr>
        <th>Cliente</th>
        <th>Telefone</th>
        <th>Finalidade</th>
        <th>Ações</th>
      </tr>
    </thead>

    <tbody>
    <?php if (mysqli_num_rows($resultPendentes) > 0): ?>
    <?php while ($orc = mysqli_fetch_assoc($resultPendentes)): ?>

      <!-- LINHA PRINCIPAL -->
      <tr>
        <td><strong><?= htmlspecialchars($orc['nome_contato']) ?></strong></td>
        <td><?= htmlspecialchars($orc['telefone_contato']) ?></td>
        <td><?= htmlspecialchars($orc['finalidade']) ?></td>
        <td>
          <button class="btn-acao btn-detalhes"
        onclick="toggleDetalhes(<?= $orc['id_orcamento'] ?>)">
  Detalhes
</button>



          <form action="finalizar_orcamento.php" method="post" style="display:inline;">
            <input type="hidden" name="id_orcamento" value="<?= $orc['id_orcamento'] ?>">
            <button class="btn-acao btn-verde">
              Finalizar
            </button>

            <a href="editar_orcamento.php?id=<?= $orc['id_orcamento'] ?>"
   class="btn-acao btn-editar">
   Editar
</a>




          </form>
        </td>
      </tr>

      <!-- DETALHES (ESCONDIDO) -->
      <tr id="detalhes-<?= $orc['id_orcamento'] ?>" style="display:none;">
        <td colspan="4">

          <p><strong>Altura:</strong> <?= $orc['altura_cm'] ?> cm</p>
          <p><strong>Largura:</strong> <?= $orc['largura_cm'] ?> cm</p>
          <p><strong>Profundidade:</strong> <?= $orc['profundidade_cm'] ?> cm</p>

          <p><strong>Tipo de material:</strong> <?= htmlspecialchars($orc['tipo_material']) ?></p>
          <p><strong>Acabamento:</strong> <?= htmlspecialchars($orc['acabamento']) ?></p>
          <p><strong>Estilo:</strong> <?= htmlspecialchars($orc['estilo']) ?></p>

          <p><strong>Funcionalidades:</strong><br>
            <?= nl2br(htmlspecialchars($orc['funcionalidades'])) ?>
          </p>

          <p><strong>Restrições:</strong><br>
            <?= nl2br(htmlspecialchars($orc['restricoes'])) ?>
          </p>

          <p><strong>Prazo desejado:</strong>
            <?= date('d/m/Y', strtotime($orc['prazo_entrega'])) ?>
          </p>

          <?php if (!empty($orc['fotos_links'])): ?>
            <p>
              <strong>Fotos / vídeos:</strong>
              <a href="<?= htmlspecialchars($orc['fotos_links']) ?>" target="_blank">
                visualizar
              </a>
            </p>
          <?php endif; ?>

        

        </td>
      </tr>

    <?php endwhile; ?>
    <?php else: ?>
      <tr>
        <td colspan="4" style="text-align:center;">
          Nenhum orçamento pendente
        </td>
      </tr>
    <?php endif; ?>
    </tbody>
  </table>
</section>






<!-- CADASTRO CLIENTE -->
<section id="cadastro-cliente" class="tab-content">
  <h1>Clientes Cadastrados</h1>


  <!-- BUSCA POR NOME -->
<form method="get" class="busca-cliente">
  <input
    type="text"
    name="busca"
    placeholder="🔍 Buscar cliente pelo nome"
    value="<?= isset($busca) ? htmlspecialchars($busca) : '' ?>"
  >

  <button type="submit" class="btn btn-verde">Buscar</button>

  <?php if (!empty($busca)) { ?>
    <a href="adm.php#cadastro-cliente" class="btn btn-detalhes">Limpar</a>
  <?php } ?>
</form>


  <table id="colaboradores-table">
    <thead>
      <tr>
  <th>ID</th>
  <th>Nome</th>
  <th>Email</th>
  <th>Telefone</th>
  <th>Endereço</th>
  <th>Ações</th>
</tr>

    </thead>

    <tbody>
      <?php while ($cliente = mysqli_fetch_assoc($resultClientes)) { ?>
        <tr>
          <td><?= $cliente['id_cliente'] ?></td>
          <td><?= htmlspecialchars($cliente['nome']) ?></td>
          <td><?= htmlspecialchars($cliente['email']) ?></td>
          <td><?= htmlspecialchars($cliente['telefone']) ?></td>
          <td><?= htmlspecialchars($cliente['endereco']) ?></td>

          <td>
           
          <form action="marcar_cliente_aprovado.php" method="post" style="display:inline;">
      <input type="hidden" name="id_cliente" value="<?= $cliente['id_cliente'] ?>">
      <button type="submit" class="btn-acao btn-verde"
        onclick="return confirm('Marcar este cliente como aprovado?')">
        Aprovar
      </button>
    </form>

            <a
              href="/marcenaria/excluir-cliente.php?id=<?= $cliente['id_cliente'] ?>"
              class="btn-acao btn-excluir"
              onclick="return confirm('tem certeza que deseja excluir este cliente?');">
              Excluir
            </a>

            <a href="editar_cliente.php?id=<?= $cliente['id_cliente'] ?>" 
   class="btn-acao btn-editar">
   Editar
</a>

          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</section>


<!-- CLIENTES APROVADOS -->
<section id="clientes" class="tab-content">
  <h1>Clientes Aprovados</h1>

  <?php
  $buscaAprovado = "";

  if (isset($_GET['busca_aprovado']) && $_GET['busca_aprovado'] != "") {
    $buscaAprovado = mysqli_real_escape_string($conn, $_GET['busca_aprovado']);

    $sqlAprovados = "SELECT id_cliente, nome, email, telefone, cpf, endereco, aprovado_em
                     FROM cliente
                     WHERE aprovado = 1
                     AND nome LIKE '%$buscaAprovado%'
                     ORDER BY aprovado_em DESC";
  } else {
    $sqlAprovados = "SELECT id_cliente, nome, email, telefone, cpf, endereco, aprovado_em
                     FROM cliente
                     WHERE aprovado = 1
                     ORDER BY aprovado_em DESC";
  }

  $resultAprovados = mysqli_query($conn, $sqlAprovados);

  if (!$resultAprovados) {
    die("Erro ao buscar clientes aprovados: " . mysqli_error($conn));
  }
  ?>

  <!-- BUSCA CLIENTES APROVADOS -->
  <form method="get" class="busca-cliente">
    <input
      type="text"
      name="busca_aprovado"
      placeholder="🔍 Buscar cliente aprovado pelo nome"
      value="<?= htmlspecialchars($buscaAprovado) ?>"
    >

    <button type="submit" class="btn btn-verde">Buscar</button>

    <?php if (!empty($buscaAprovado)) { ?>
      <a href="adm.php#clientes" class="btn btn-detalhes">Limpar</a>
    <?php } ?>
  </form>

  <table id="colaboradores-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Telefone</th>
        <th>CPF</th>
        <th>Endereço</th>
        <th>Aprovado em</th>
        <th>Ações</th>
      </tr>
    </thead>

    <tbody>
      <?php while ($c = mysqli_fetch_assoc($resultAprovados)) { ?>
        <tr>
          <td><?= $c['id_cliente'] ?></td>
          <td><?= htmlspecialchars($c['nome']) ?></td>
          <td><?= htmlspecialchars($c['email']) ?></td>
          <td><?= htmlspecialchars($c['telefone']) ?></td>
          <td><?= htmlspecialchars($c['cpf']) ?></td>
          <td><?= htmlspecialchars($c['endereco']) ?></td>
          <td><?= $c['aprovado_em'] ? date('d/m/Y H:i', strtotime($c['aprovado_em'])) : '' ?></td>
          <td>
            <form action="remover_cliente_aprovado.php" method="post" style="display:inline;">
              <input type="hidden" name="id_cliente" value="<?= $c['id_cliente'] ?>">
              <button type="submit"
                      class="btn-acao btn-excluir"
                      onclick="return confirm('Deseja remover este cliente da lista de aprovados?')">
                Remover
              </button>
            </form>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</section>



<!-- CONTAS A PAGAR -->
<section id="conta" class="tab-content">

  <div class="form-container">
    <h2>Adicionar Conta a Pagar</h2>

    <form action="./salvar_conta.php" method="post" class="form-conta">
  <input type="text" name="descricao" placeholder="Descrição da conta" required>
  <input type="number" name="valor" step="0.01" placeholder="Valor (R$)" required>
  <input type="date" name="vencimento" required>

  <div class="form-botoes">
    <button type="submit" class="btn btn-verde">Salvar Conta</button>
  </div>
</form>

  </div>

  <h2 style="margin-top:40px;">Contas Cadastradas</h2>

  <table id="colaboradores-table">
    <thead>
      <tr>
        <th>Descrição</th>
        <th>Valor</th>
        <th>Vencimento</th>
        <th>Status</th>
        <th>Ações</th>
      </tr>
    </thead>

    <tbody>
    <?php while ($conta = mysqli_fetch_assoc($resultContas)) {

      if ($conta['pago'] == 1) {
        $classe = "paga";
        $status = "Paga";
      } elseif ($conta['vencimento'] < $hoje) {
        $classe = "vencida";
        $status = "Vencida";
      } elseif (strtotime($conta['vencimento']) <= strtotime('+3 days')) {
        $classe = "vencendo";
        $status = "Vence em breve";
      } else {
        $classe = "";
        $status = "Em aberto";
      }
    ?>
      <tr class="<?= $classe ?>">
        <td><?= htmlspecialchars($conta['descricao']) ?></td>
        <td>R$ <?= number_format($conta['valor'], 2, ',', '.') ?></td>
        <td><?= date('d/m/Y', strtotime($conta['vencimento'])) ?></td>
        <td><?= $status ?></td>
        <td>

          <?php if ($conta['pago'] == 0) { ?>
            <form action="./marcar_paga.php" method="post" style="display:inline;">
              <input type="hidden" name="id_conta" value="<?= $conta['id_conta'] ?>">
              <button type="submit" class="btn-acao btn-pago"
        onclick="return confirm('Marcar esta conta como paga?')">
  Pago
</button>

            </form>
            |
          <?php } ?>

           <form action="./excluir_conta.php" method="post" style="display:inline;">
  <input type="hidden" name="id_conta" value="<?= $conta['id_conta'] ?>">
  <button type="submit"
          class="btn-acao btn-excluir"
          onclick="return confirm('Excluir conta?')">
    Excluir
  </button>
</form>

<a href="editar_conta.php?id=<?= $conta['id_conta'] ?>" 
   class="btn-acao btn-editar">
   Editar
</a>



        </td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</section>




<!-- COLABORADORES -->
<section id="colaboradores" class="tab-content">
  <h1>Colaboradores</h1>

  <div class="topo-colaboradores">

    <!-- botão adicionar -->
    <button type="button" class="btn btn-verde btn-adicionar" onclick="ativarAba('adicionar-colaborador')">
      Adicionar colaborador
    </button>

  </div>

  <table id="colaboradores-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Prontuário</th>
        <th>CPF</th>
        <th>Data Nascimento</th>
        <th>Telefone</th>
        <th>Endereço</th>
        <th>Cargo</th>
        <th>Excluir</th>
      </tr>
    </thead>

    <tbody>
      <?php while ($colab = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?= $colab['id_colaborador'] ?></td>
          <td><?= $colab['nome'] ?></td>
          <td><?= $colab['email'] ?></td>
          <td><?= $colab['prontuario'] ?></td>
          <td><?= $colab['cpf'] ?></td>
          <td><?= date('d/m/Y', strtotime($colab['dt_nascimento'])) ?></td>
          <td><?= $colab['telefone'] ?></td>
          <td><?= $colab['endereco'] ?></td>
          <td><?= $colab['cargo'] ?></td>
          <td>
            <form action="excluir_colaborador.php" method="post" style="display:inline;">
              <input type="hidden" name="id_colaborador" value="<?= $colab['id_colaborador'] ?>">
              
              <!-- botão excluir -->
              <button type="submit" class="btn btn-vermelho">Excluir</button>

              <a href="editar_colaborador.php?id=<?= $colab['id_colaborador'] ?>" 
   class="btn-acao btn-editar">
   Editar
</a>



            </form>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</section>


<!-- FORMULÁRIO DE ADICIONAR COLABORADOR -->
<section id="adicionar-colaborador" class="tab-content">
  <div class="form-container">

    <h2>Adicionar Colaborador</h2>

    <form action="salvar_colaborador.php" method="post">
      <input type="text" name="nome" placeholder="Nome Completo" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="text" name="cargo" placeholder="Cargo" required>

      <input type="text" name="cpf" placeholder="CPF" required>
      <input type="date" name="dt_nascimento" required>
      <input type="tel" name="telefone" placeholder="Telefone" required>

      <input type="text" name="endereco" placeholder="Endereço" required>
      <input type="password" name="senha" placeholder="Senha" required>

      <!-- botão salvar -->
      <div class="form-botoes">
  <button type="submit" class="btn btn-verde">Salvar</button>

  <button type="button" class="btn btn-detalhes" onclick="ativarAba('colaboradores')">
    Voltar
  </button>
</div>


    </form>

  </div>
</section>


  <script>
  function ativarAba(id) {
    document.querySelectorAll('.tab-content').forEach(sec => {
      sec.classList.remove('active');
    });

    document.querySelectorAll('.sidebar a').forEach(btn => {
      btn.classList.remove('active');
    });

    const aba = document.getElementById(id);
    if (aba) aba.classList.add('active');

    const botao = document.querySelector('.sidebar a[href="#' + id + '"]');
    if (botao) botao.classList.add('active');
  }

  // ao carregar a página
  window.addEventListener('load', () => {
    const hash = location.hash.replace('#', '');
    ativarAba(hash || 'cadastro-cliente');
  });

  // ao clicar no menu
  document.querySelectorAll('.sidebar a[href^="#"]').forEach(link => {
    link.addEventListener('click', e => {
      const id = link.getAttribute('href').replace('#', '');
      ativarAba(id);
    });
  });
</script>


      <script>
      function toggleDetalhes(id) {
        const linha = document.getElementById('detalhes-' + id);
        if (!linha) {
          alert('detalhes não encontrados');
          return;
        }

        linha.style.display =
          linha.style.display === 'table-row' ? 'none' : 'table-row';
      }

      function fecharDetalhes(id) {
        const linha = document.getElementById('detalhes-' + id);
        if (linha) {
          linha.style.display = 'none';
        }
      }
      </script>
      </body>


      <script>
function toggleDetalhes(id) {
  const linha = document.getElementById('detalhes-' + id);
  if (!linha) return;

  linha.style.display =
    linha.style.display === 'none' ? 'table-row' : 'none';
}
</script>





</body>
</html>

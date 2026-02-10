<?php
session_start();
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("location: orcamento.php");
  exit;
}

// Segurança: orçamento só de cliente logado
if (!isset($_SESSION["id_cliente"])) {
  header("location: login.php");
  exit;
}

$id_cliente = (int)$_SESSION["id_cliente"];

// Busca dados do cliente no banco (vínculo real)
$sqlCli = "SELECT nome, telefone FROM cliente WHERE id_cliente = ?";
$stmtCli = mysqli_prepare($conn, $sqlCli);
mysqli_stmt_bind_param($stmtCli, "i", $id_cliente);
mysqli_stmt_execute($stmtCli);
$resCli = mysqli_stmt_get_result($stmtCli);

$cli = mysqli_fetch_assoc($resCli);
if (!$cli) {
  die("Cliente não encontrado.");
}

// Estes campos agora vêm do CADASTRO do cliente (não do formulário)
$nome_contato     = $cli["nome"] ?? "";
$telefone_contato = $cli["telefone"] ?? "";

// Campos do formulário (só o que o orçamento precisa)
$finalidade      = trim($_POST['finalidade'] ?? '');
$tipo_material   = trim($_POST['tipo_material'] ?? '');
$acabamento      = trim($_POST['acabamento'] ?? '');
$estilo          = trim($_POST['estilo'] ?? '');
$funcionalidades = trim($_POST['funcionalidades'] ?? '');
$restricoes      = trim($_POST['restricoes'] ?? '');
$fotos_links     = trim($_POST['fotos_links'] ?? ''); // se você voltar a usar esse campo no form, já está pronto

// Números: se vier vazio, vira NULL
$altura_cm = ($_POST['altura_cm'] ?? '') !== '' ? (float)$_POST['altura_cm'] : null;
$largura_cm = ($_POST['largura_cm'] ?? '') !== '' ? (float)$_POST['largura_cm'] : null;
$profundidade_cm = ($_POST['profundidade_cm'] ?? '') !== '' ? (float)$_POST['profundidade_cm'] : null;

// Data: se vier vazio, vira NULL
$prazo_entrega = ($_POST['prazo_entrega'] ?? '') !== '' ? $_POST['prazo_entrega'] : null;

$sql = "INSERT INTO orcamento (
  id_cliente,
  nome_contato,
  telefone_contato,
  finalidade,
  altura_cm,
  largura_cm,
  profundidade_cm,
  fotos_links,
  tipo_material,
  acabamento,
  estilo,
  funcionalidades,
  restricoes,
  prazo_entrega,
  status
) VALUES (
  ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'novo'
)";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
  die("Erro ao preparar insert: " . mysqli_error($conn));
}

// Bind: note que os decimais vão como double (d). NULL funciona.
mysqli_stmt_bind_param(
  $stmt,
  "isssdddsssssss",
  $id_cliente,
  $nome_contato,
  $telefone_contato,
  $finalidade,
  $altura_cm,
  $largura_cm,
  $profundidade_cm,
  $fotos_links,
  $tipo_material,
  $acabamento,
  $estilo,
  $funcionalidades,
  $restricoes,
  $prazo_entrega
);

if (!mysqli_stmt_execute($stmt)) {
  die("Erro ao enviar orçamento: " . mysqli_error($conn));
}

// Redirecionamento obrigatório
header("location: orcamento.php?enviado=1");
exit;

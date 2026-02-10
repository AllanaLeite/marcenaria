<?php
$host = "localhost";
$user = "root";
$senha = "";
$banco = "marcenaria";

$conn = mysqli_connect($host, $user, $senha, $banco);
if (!$conn) {
  die("erro na conexão");
}

if (!isset($_GET['id'])) {
  header("location: admin.php");
  exit;
}

$id = intval($_GET['id']);

$sql = "select * from cliente where id_cliente = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$cliente = mysqli_fetch_assoc($result);

if (!$cliente) {
  echo "cliente não encontrado";
  exit;
}
?>

<h2>Detalhes do Cliente</h2>

<p><strong>ID:</strong> <?= $cliente['id_cliente'] ?></p>
<p><strong>Nome:</strong> <?= htmlspecialchars($cliente['nome']) ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($cliente['email']) ?></p>
<p><strong>Telefone:</strong> <?= htmlspecialchars($cliente['telefone']) ?></p>
<p><strong>CPF:</strong> <?= htmlspecialchars($cliente['cpf']) ?></p>

<a href="admin.php">voltar</a>

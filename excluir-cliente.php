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
  header("location: adm.php");
  exit;
}

$id = intval($_GET['id']);

/* apaga primeiro os orçamentos do cliente (pra não dar erro de FK) */
mysqli_begin_transaction($conn);

try {
  $sql1 = "DELETE FROM orcamento WHERE id_cliente = ?";
  $stmt1 = mysqli_prepare($conn, $sql1);
  mysqli_stmt_bind_param($stmt1, "i", $id);
  mysqli_stmt_execute($stmt1);

  $sql2 = "DELETE FROM cliente WHERE id_cliente = ?";
  $stmt2 = mysqli_prepare($conn, $sql2);
  mysqli_stmt_bind_param($stmt2, "i", $id);
  mysqli_stmt_execute($stmt2);

  mysqli_commit($conn);
} catch (Throwable $e) {
  mysqli_rollback($conn);
  die("Erro ao excluir cliente: " . $e->getMessage());
}

header("location: adm.php");
exit;

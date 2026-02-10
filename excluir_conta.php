<?php
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("location: adm.php#conta");
  exit;
}

$id = intval($_POST["id_conta"] ?? 0);

if ($id <= 0) {
  header("location: adm.php#conta");
  exit;
}

$sql = "DELETE FROM conta_pagar WHERE id_conta = ?";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
  die("Erro ao preparar: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (!mysqli_stmt_execute($stmt)) {
  die("Erro ao excluir: " . mysqli_error($conn));
}

mysqli_stmt_close($stmt);

header("location: adm.php#conta");

exit;

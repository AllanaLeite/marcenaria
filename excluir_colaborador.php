<?php
require_once "conexao.php";

if (!isset($_POST['id_colaborador'])) {
  die("ID não recebido");
}

$id = $_POST['id_colaborador'];

$sql = "delete from colaborador where id_colaborador = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (!mysqli_stmt_execute($stmt)) {
  die("erro ao excluir");
}

header("location: adm.php");
exit;

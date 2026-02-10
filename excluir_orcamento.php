<?php
require_once "conexao.php";

$id = $_POST['id_orcamento'];

$sql = "delete from orcamento where id_orcamento = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

header("location: adm.php#finalizados");
exit;

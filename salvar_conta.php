<?php
require_once "conexao.php";

$descricao = $_POST['descricao'];
$valor = $_POST['valor'];
$vencimento = $_POST['vencimento'];

$sql = "insert into conta_pagar (descricao, valor, vencimento)
        values (?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sds", $descricao, $valor, $vencimento);
mysqli_stmt_execute($stmt);

header("location: adm.php#conta");


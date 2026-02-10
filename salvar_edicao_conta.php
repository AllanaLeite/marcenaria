<?php
require "conexao.php";

$id = intval($_POST["id_conta"]);

$descricao = $_POST["descricao"];
$valor = $_POST["valor"];
$vencimento = $_POST["vencimento"];

$sql = "UPDATE conta_pagar SET
descricao='$descricao',
valor='$valor',
vencimento='$vencimento'
WHERE id_conta=$id";

mysqli_query($conn, $sql);

header("Location: adm.php#conta");
exit;

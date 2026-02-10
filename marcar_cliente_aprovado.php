<?php
require "conexao.php";

if (!isset($_POST['id_cliente'])) {
  die("ID do cliente não enviado.");
}

$id = intval($_POST['id_cliente']);

$sql = "UPDATE cliente
        SET aprovado = 1, aprovado_em = NOW()
        WHERE id_cliente = $id";

$result = mysqli_query($conn, $sql);

if (!$result) {
  die("Erro ao aprovar cliente: " . mysqli_error($conn));
}

header("Location: adm.php#cadastro-cliente");
exit;

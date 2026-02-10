<?php
require "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = intval($_POST["id_cliente"]);

    $sql = "UPDATE cliente 
            SET aprovado = 0,
                aprovado_em = NULL
            WHERE id_cliente = $id";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Erro ao remover cliente: " . mysqli_error($conn));
    }

    header("Location: adm.php#clientes");
    exit;
}
?>

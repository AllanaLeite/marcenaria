<?php
require_once "./conexao.php";

if (!empty($_POST['id_conta'])) {
    $id = (int) $_POST['id_conta'];

    $sql = "update conta_pagar 
            set pago = 1, data_pagamento = curdate()
            where id_conta = $id";

    mysqli_query($conn, $sql);
}

header("location: adm.php#conta");

exit;

<?php
require_once "conexao.php";

if (!isset($_POST['id_orcamento'])) {
  header("location: adm.php#pendentes");
  exit;
}

$id = intval($_POST['id_orcamento']);

$sql = "update orcamento
        set status = 'finalizado',
            data_inicio = ifnull(data_inicio, curdate()),
            data_termino = curdate()
        where id_orcamento = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

header("location: adm.php#finalizados");
exit;

<?php
require "conexao.php";

$id = intval($_POST["id_cliente"]);

$nome = $_POST["nome"];
$email = $_POST["email"];
$telefone = $_POST["telefone"];
$cpf = $_POST["cpf"];

$sql = "UPDATE cliente SET
nome='$nome',
email='$email',
telefone='$telefone',
cpf='$cpf'
WHERE id_cliente=$id";

mysqli_query($conn, $sql);

header("Location: adm.php#cadastro-cliente");
exit;

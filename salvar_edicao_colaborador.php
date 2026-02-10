<?php
require "conexao.php";

$id = intval($_POST["id_colaborador"]);

$nome = $_POST["nome"];
$email = $_POST["email"];
$cargo = $_POST["cargo"];
$cpf = $_POST["cpf"];
$dt_nascimento = $_POST["dt_nascimento"];
$telefone = $_POST["telefone"];
$endereco = $_POST["endereco"];

$sql = "UPDATE colaborador SET
nome='$nome',
email='$email',
cargo='$cargo',
cpf='$cpf',
dt_nascimento='$dt_nascimento',
telefone='$telefone',
endereco='$endereco'
WHERE id_colaborador=$id";

mysqli_query($conn, $sql);

header("Location: adm.php#colaboradores");
exit;

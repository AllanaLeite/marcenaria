<?php
require_once "conexao.php";

$nome = $_POST['nome'];
$email = $_POST['email'];
$cpf = $_POST['cpf'];
$nascimento = $_POST['nascimento'];
$telefone = $_POST['telefone'];
$endereco = $_POST['endereco'];
$cargo = $_POST['cargo'];

$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

$sql = "insert into colaborador 
(nome, email, cpf, dt_nascimento, telefone, endereco, cargo, senha)
values
('$nome', '$email', '$cpf', '$nascimento', '$telefone', '$endereco', '$cargo', '$senha')";

mysqli_query($conn, $sql);

$id = mysqli_insert_id($conn);

$prontuario = 'COL' . str_pad($id, 4, '0', STR_PAD_LEFT);

$sql2 = "update colaborador 
         set prontuario = '$prontuario' 
         where id_colaborador = $id";

mysqli_query($conn, $sql2);

header("location: adm.php#colaboradores");


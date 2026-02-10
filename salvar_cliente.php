<?php
include "conexao.php";

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
$telefone = $_POST['telefone'] ?? '';
$cpfRaw = $_POST['cpf'] ?? '';
$endereco = $_POST['endereco'] ?? '';

$cpfDigits = preg_replace('/\D+/', '', $cpfRaw);
$cpf = ($cpfDigits === '') ? null : $cpfDigits;

$sql = "INSERT INTO cliente (nome, email, senha, telefone, cpf, endereco)
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ssssss", $nome, $email, $senha, $telefone, $cpf, $endereco);

if (mysqli_stmt_execute($stmt)) {
  header("Location: login.php");
  exit;
} else {
  echo "erro ao cadastrar: " . mysqli_error($conn);
}
?>

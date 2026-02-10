<?php
require_once "conexao.php";
session_start();

$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";
$cpfInput = $_POST["cpf"] ?? "";

// limpa CPF: deixa só números
$cpfLimpo = preg_replace('/\D/', '', $cpfInput);

if ($email === "" || $senha === "" || $cpfLimpo === "") {
  die("Preencha e-mail, CPF e senha.");
}

// busca cliente pelo email
$sql = "SELECT id_cliente, nome, email, senha, cpf
        FROM cliente
        WHERE email = ? LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$cliente = mysqli_fetch_assoc($result);

if (!$cliente) {
  die("E-mail ou senha inválidos.");
}

// compara CPF do banco com o digitado (ambos só números)
$cpfBanco = preg_replace('/\D/', '', (string)$cliente["cpf"]);

if ($cpfBanco === "" || $cpfBanco !== $cpfLimpo) {
  die("CPF incorreto.");
}

// valida senha
if (!password_verify($senha, $cliente["senha"])) {
  die("E-mail ou senha inválidos.");
}

// ok: cria sessão
$_SESSION["cliente_id"] = $cliente["id_cliente"];
$_SESSION["cliente_nome"] = $cliente["nome"];

header("Location: cliente-detalhes.php");
exit;

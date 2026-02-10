<?php
session_start();
require_once "conexao.php";

if (!isset($_SESSION["id_cliente"])) {
  header("location: login.php");
  exit;
}

$id_cliente = (int)$_SESSION["id_cliente"];

$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$telefone = trim($_POST["telefone"] ?? "");
$endereco = trim($_POST["endereco"] ?? "");
$cpf = trim($_POST["cpf"] ?? "");
$novaSenha = $_POST["nova_senha"] ?? "";

if ($nome === "" || $email === "") {
  header("location: cliente-perfil.php?erro=vazio");
  exit;
}

/* verifica se o email já existe em OUTRO cliente */
$sql = "SELECT id_cliente FROM cliente WHERE email = ? AND id_cliente <> ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "si", $email, $id_cliente);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($res) > 0) {
  header("location: cliente-perfil.php?erro=email_ja_existe");
  exit;
}

/* prepara UPDATE (sem senha primeiro) */
$sqlUp = "UPDATE cliente
          SET nome = ?, email = ?, telefone = ?, endereco = ?, cpf = ?
          WHERE id_cliente = ?";
$stmtUp = mysqli_prepare($conn, $sqlUp);
mysqli_stmt_bind_param($stmtUp, "sssssi", $nome, $email, $telefone, $endereco, $cpf, $id_cliente);
mysqli_stmt_execute($stmtUp);

/* se digitou nova senha, atualiza */
$novaSenha = trim($novaSenha);
if ($novaSenha !== "") {
  if (strlen($novaSenha) < 6) {
    header("location: cliente-perfil.php?erro=senha_fraca");
    exit;
  }

  $hash = password_hash($novaSenha, PASSWORD_DEFAULT);

  $sqlSenha = "UPDATE cliente SET senha = ? WHERE id_cliente = ?";
  $stmtSenha = mysqli_prepare($conn, $sqlSenha);
  mysqli_stmt_bind_param($stmtSenha, "si", $hash, $id_cliente);
  mysqli_stmt_execute($stmtSenha);
}

/* atualiza sessão (pra refletir no topo) */
$_SESSION["nome_cliente"] = $nome;
$_SESSION["email_cliente"] = $email;

header("location: cliente-perfil.php?ok=1");
exit;

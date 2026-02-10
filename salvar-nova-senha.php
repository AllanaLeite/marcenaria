<?php
include "conexao.php";

$email = $_POST["email"];
$codigo = $_POST["codigo"];
$senha = password_hash($_POST["nova_senha"], PASSWORD_DEFAULT);

// verifica código e validade
$sql = "
select id_cliente 
from cliente 
where email = ? 
and codigo_recuperacao = ? 
and codigo_expira >= now()
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $email, $codigo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
  die("código inválido ou expirado.");
}

$cliente = $result->fetch_assoc();

// atualiza senha e limpa código
$sql = "
update cliente 
set senha = ?, codigo_recuperacao = null, codigo_expira = null
where id_cliente = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $senha, $cliente["id_cliente"]);
$stmt->execute();

echo "senha alterada com sucesso! <a href='login.php'>fazer login</a>";

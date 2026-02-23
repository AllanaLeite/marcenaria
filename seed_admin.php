<?php
require_once "conexao.php";

/*
  Cria 1 admin padrão SOMENTE se a tabela colaborador estiver vazia
  ou se não existir nenhum colaborador com cargo = 'Administrador'.
  Senha padrão: 12345
*/

mysqli_begin_transaction($conn);

try {
  // Verifica se já existe algum Administrador
  $sqlCheck = "SELECT id_colaborador FROM colaborador WHERE cargo = 'Administrador' LIMIT 1";
  $resCheck = mysqli_query($conn, $sqlCheck);

  if ($resCheck && mysqli_num_rows($resCheck) > 0) {
    mysqli_commit($conn);
    echo "Já existe Administrador no banco. Nenhuma ação foi feita.";
    exit;
  }

  // Insere admin padrão (sem prontuário ainda)
  $nome = "Administrador Padrão";
  $email = "admin@marcenaria.com";
  $cpf = null;
  $nascimento = "1970-01-01";
  $telefone = "";
  $endereco = "";
  $cargo = "Administrador";

  $senhaHash = password_hash("12345", PASSWORD_DEFAULT);

  $sqlInsert = "INSERT INTO colaborador
    (prontuario, nome, email, cpf, dt_nascimento, telefone, endereco, cargo, senha)
    VALUES
    ('', ?, ?, ?, ?, ?, ?, ?, ?)";

  $stmt = mysqli_prepare($conn, $sqlInsert);
  mysqli_stmt_bind_param($stmt, "ssisssss", $nome, $email, $cpf, $nascimento, $telefone, $endereco, $cargo, $senhaHash);
  mysqli_stmt_execute($stmt);

  $id = mysqli_insert_id($conn);

  // Gera prontuário no mesmo padrão do seu sistema: COL000X
  $prontuario = 'COL' . str_pad($id, 4, '0', STR_PAD_LEFT);

  $sqlUpdate = "UPDATE colaborador SET prontuario = ? WHERE id_colaborador = ?";
  $stmt2 = mysqli_prepare($conn, $sqlUpdate);
  mysqli_stmt_bind_param($stmt2, "si", $prontuario, $id);
  mysqli_stmt_execute($stmt2);

  mysqli_commit($conn);

  echo "Admin padrão criado com sucesso!<br>";
  echo "Prontuário: <strong>$prontuario</strong><br>";
  echo "Senha: <strong>12345</strong><br>";

} catch (Throwable $e) {
  mysqli_rollback($conn);
  echo "Erro ao criar admin padrão: " . $e->getMessage();
}

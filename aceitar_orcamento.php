<?php
require_once "conexao.php";

/* PHPMailer (ajuste o caminho se seu arquivo NÃO estiver na pasta /marcenaria) */
require_once __DIR__ . "/PHPMailer/src/PHPMailer.php";
require_once __DIR__ . "/PHPMailer/src/SMTP.php";
require_once __DIR__ . "/PHPMailer/src/Exception.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$id_orcamento = $_POST['id_orcamento'] ?? null;

if (!$id_orcamento) {
  header("location: adm.php#solicitacoes");
  exit;
}

/* Buscar o cliente vinculado ao orçamento + dados para e-mail */
$sqlBusca = "SELECT o.id_cliente, c.email, c.nome
             FROM orcamento o
             JOIN cliente c ON c.id_cliente = o.id_cliente
             WHERE o.id_orcamento = ?";

$stmtBusca = mysqli_prepare($conn, $sqlBusca);
mysqli_stmt_bind_param($stmtBusca, "i", $id_orcamento);
mysqli_stmt_execute($stmtBusca);
$resultBusca = mysqli_stmt_get_result($stmtBusca);

$orc = mysqli_fetch_assoc($resultBusca);

if (!$orc) {
  die("Orçamento não encontrado.");
}

$id_cliente   = $orc['id_cliente'];
$emailCliente = $orc['email'];
$nomeCliente  = $orc['nome'];

/* Atualizar status do orçamento */
$sqlOrc = "UPDATE orcamento 
           SET status = 'pendente' 
           WHERE id_orcamento = ?";
$stmtOrc = mysqli_prepare($conn, $sqlOrc);
mysqli_stmt_bind_param($stmtOrc, "i", $id_orcamento);
mysqli_stmt_execute($stmtOrc);

/* Marcar cliente como aprovado */
$sqlCliente = "UPDATE cliente 
               SET aprovado = 1,
                   aprovado_em = NOW()
               WHERE id_cliente = ?";
$stmtCliente = mysqli_prepare($conn, $sqlCliente);
mysqli_stmt_bind_param($stmtCliente, "i", $id_cliente);
mysqli_stmt_execute($stmtCliente);

/* Enviar e-mail de aceite (sem quebrar o fluxo do sistema se falhar) */
try {
  $mail = new PHPMailer(true);

  $mail->isSMTP();
  $mail->Host       = 'smtp.gmail.com';
  $mail->SMTPAuth   = true;
  $mail->Username   = 'tnmarcenariasbc@gmail.com';
  $mail->Password   = 'ygxmvrfcbcchdczd'; // <-- COLE A SENHA DE APP AQUI (sem espaços)
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
  $mail->Port       = 587;

  $mail->CharSet = 'UTF-8';
  $mail->setFrom('tnmarcenariasbc@gmail.com', 'TN Marcenaria');
  $mail->addAddress($emailCliente, $nomeCliente);

  $mail->Subject = 'Seu orçamento foi aceito - TN Marcenaria';
  $mail->Body =
    "Olá, $nomeCliente!\n\n" .
    "Seu orçamento foi aceito pela TN Marcenaria.\n\n" .
    "Nossa equipe entrará em contato em breve pelo número cadastrado para dar continuidade ao atendimento.\n\n" .
    "Atenciosamente,\nTN Marcenaria";

  $mail->send();
} catch (Exception $e) {
  // Se falhar, NÃO trava o sistema. Só segue o fluxo.
}

/* Redireciona */
header("location: adm.php#pendentes");
exit;

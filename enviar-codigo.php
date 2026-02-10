<?php
require_once "conexao.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . "/PHPMailer/src/Exception.php";
require_once __DIR__ . "/PHPMailer/src/PHPMailer.php";
require_once __DIR__ . "/PHPMailer/src/SMTP.php";

$email = trim($_POST['email'] ?? '');

if ($email === '') {
  header("Location: recuperar-senha.php?erro=vazio");
  exit;
}

/* verifica se o email existe */
$sql = "SELECT id_cliente FROM cliente WHERE email = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
  header("Location: recuperar-senha.php?erro=nao_encontrado");
  exit;
}

/* gera código */
$codigo = strval(random_int(100000, 999999));
$expira = date('Y-m-d H:i:s', strtotime('+15 minutes'));

/* salva código no banco */
$sql = "UPDATE cliente
        SET codigo_recuperacao = ?, codigo_expira = ?
        WHERE email = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sss", $codigo, $expira, $email);
mysqli_stmt_execute($stmt);

/* ENVIO COM PHPMailer */
$mail = new PHPMailer(true);

try {
  $mail->isSMTP();
  $mail->Host       = 'smtp.gmail.com';
  $mail->SMTPAuth   = true;

  // SEU EMAIL EMPRESARIAL:
  $mail->Username   = 'tnmarcenariasbc@gmail.com';

  // SUA SENHA DE APP (sem espaços!):
  $mail->Password   = 'ygxmvrfcbcchdczd';

  $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS
  $mail->Port       = 587;

  // IMPORTANTE: Gmail exige remetente = mesmo email do login
  $mail->setFrom('tnmarcenariasbc@gmail.com', 'TN Marcenaria');
  $mail->addAddress($email);

  $mail->isHTML(true);
  $mail->Subject = 'Recuperacao de senha - TN Marcenaria';
  $mail->Body    = "
    <h2>Recuperacao de senha</h2>
    <p>Seu codigo e:</p>
    <h1 style='letter-spacing:2px;'>$codigo</h1>
    <p>Esse codigo expira em <strong>15 minutos</strong>.</p>
  ";
  $mail->AltBody = "Seu codigo de recuperacao e: $codigo (expira em 15 minutos).";

  $mail->send();

  header("Location: verificar_codigo.php?email=" . urlencode($email));
  exit;

} catch (Exception $e) {
  // Se quiser depurar: descomente a linha abaixo por 1 teste
  // die("Falha no envio: " . $mail->ErrorInfo);

  header("Location: recuperar-senha.php?erro=email_falhou");
  exit;
}

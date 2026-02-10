<?php
require_once "conexao.php";

/* PHPMailer */
require_once __DIR__ . "/PHPMailer/src/PHPMailer.php";
require_once __DIR__ . "/PHPMailer/src/SMTP.php";
require_once __DIR__ . "/PHPMailer/src/Exception.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!isset($_POST['id_orcamento'])) {
  header("location: adm.php#solicitacoes");
  exit;
}

$id = intval($_POST['id_orcamento']);

/* Buscar dados do cliente antes de excluir */
$sqlBusca = "SELECT c.email, c.nome
             FROM orcamento o
             JOIN cliente c ON c.id_cliente = o.id_cliente
             WHERE o.id_orcamento = ?";
$stmtBusca = mysqli_prepare($conn, $sqlBusca);
mysqli_stmt_bind_param($stmtBusca, "i", $id);
mysqli_stmt_execute($stmtBusca);
$resultBusca = mysqli_stmt_get_result($stmtBusca);

$dados = mysqli_fetch_assoc($resultBusca);

if ($dados) {

    $emailCliente = $dados['email'];
    $nomeCliente  = $dados['nome'];

    /*  Enviar e-mail */
    try {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'tnmarcenariasbc@gmail.com';
        $mail->Password   = 'ygxmvrfcbcchdczd'; // coloque sua senha de app sem espaços
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->CharSet = 'UTF-8';
        $mail->setFrom('tnmarcenariasbc@gmail.com', 'TN Marcenaria');
        $mail->addAddress($emailCliente, $nomeCliente);

        $mail->Subject = 'Atualização sobre seu orçamento - TN Marcenaria';
        $mail->Body =
            "Olá, $nomeCliente!\n\n" .
            "Infelizmente não poderemos dar continuidade ao seu orçamento neste momento.\n\n" .
            "Agradecemos o seu contato e permanecemos à disposição para futuras oportunidades.\n\n" .
            "Atenciosamente,\nTN Marcenaria";

        $mail->send();

    } catch (Exception $e) {
        // Não interrompe o sistema se o e-mail falhar
    }
}

/* ❌ Agora exclui o orçamento (como você já fazia) */
$sql = "DELETE FROM orcamento WHERE id_orcamento = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("location: adm.php#solicitacoes");
exit;


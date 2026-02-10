<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    // Config SMTP (Gmail)
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'tnmarcenariasbc@gmail.com';
    $mail->Password   = 'ygxm vrfc bcch dczd'; // pode deixar com espaços
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Remetente e destino
    $mail->setFrom('tnmarcenariasbc@gmail.com', 'TN Marcenaria');
    $mail->addAddress('allanasousaleite53@gmail.com', 'Teste');

    // Conteúdo
    $mail->isHTML(true);
    $mail->Subject = 'Teste de envio (XAMPP + PHPMailer)';
    $mail->Body    = 'Funcionou! <b>Seu PHP conseguiu enviar email pelo Gmail.</b>';

    $mail->send();
    echo "✅ Email enviado com sucesso!";
} catch (Exception $e) {
    echo "❌ Erro ao enviar: {$mail->ErrorInfo}";
}

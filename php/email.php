<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

extract($_POST);
session_start();
$_SESSION['troca'] = $login;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require __DIR__ . '/vendor/autoload.php';
$config = require '/home/luiz/old_sup_email/smtp.php';
$mail = new PHPMailer(true);

try {

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = $config['usuario'];
    $mail->Password = $config['senha'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($config['usuario'], 'Old Sup');
    $mail->addAddress($login);
    $link = 'http://localhost/whey-site-main/troca.html';
    $mail->isHTML(true);
    $mail->Subject = 'Recuperação de senha - Old Sup';
    $mail->Body = "
    <html>
    <body style='margin:0; padding:30px; background:#0f0f0f;
    font-family:Arial; color:white;'>

        <div style='max-width:500px; margin:auto; background:#171717;
        padding:30px; text-align:center; border-radius:10px;'>

            <img src='cid:logo' width='180' alt='Old Sup'>

            <h2 style='color:#00ff78;'>
                Recuperação de senha
            </h2>

            <p style='color:#ddd;'>
                Recebemos uma solicitação para alterar sua senha.
            </p>

            <p style='color:#ddd;'>
                Clique no botão abaixo para continuar.
            </p>

            <br>

            <a href='$link' style='background:#00ff78;
            color:#000; padding:15px 30px; text-decoration:none;
            border-radius:5px; font-weight:bold;'>
                ALTERAR SENHA
            </a>

            <br><br>

            <p style='color:#888; font-size:12px;'>
                Se você não solicitou essa alteração, ignore este e-mail.
            </p>

            <hr style='border:1px solid #333;'>

            <p style='color:#00ff78; font-size:13px;'>
                OLD SUP - Suplementação
            </p>

        </div>

    </body>
    </html>
    ";
    $mail->AltBody = "Acesse o link para alterar sua senha: $link";
    $mail->send();
    echo 'E-mail enviado com sucesso!';
} catch (Exception $e) {
    error_log('Erro PHPMailer: ' . $mail->ErrorInfo);
    echo 'Falha no envio. Consulte o log do PHP.';

}

?>
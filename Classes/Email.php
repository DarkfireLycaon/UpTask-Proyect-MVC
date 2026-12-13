<?php
namespace Classes;
use PHPMailer\PHPMailer\PHPMailer;

class Email {
    protected $email;
    protected $nombre;
    protected $token;


    public function __construct($email, $nombre, $token)
    {
        $this->email = $email;
        $this->nombre = $nombre;
        $this->token = $token;

    }
    public function enviarConfirmacion(){
        $mail = new PHPMailer();
$mail->isSMTP();
$mail->Host = $_ENV['MAIL_HOST'];
$mail->SMTPAuth = true;
$mail->Port = (int)($_ENV['MAIL_PORT'] ?? 2525);
$mail->Username = $_ENV['MAIL_USER'];
$mail->Password = $_ENV['MAIL_PASS'];

$mail->setFrom($_ENV['MAIL_FROM']);
$mail->addAddress($this->email, $this->nombre);
$mail->Subject = 'Confirm your account';

$mail->isHTML(TRUE);
$mail->CharSet = 'UTF-8';

$contenido = '<html>';
$contenido .= "<p><strong>Hi " . $this->nombre . "</strong> You have created your account in uptask, just need to confirm it in the following link</p>";
$contenido .= "<p>Press here: <a href='". $_ENV['APP_URL'] ."confirmar?token=". $this->token ."'>Confirm Account </a> </p>";
$contenido .= "<p> If you haven't created this account, you can ignore this message </p>";
$contenido .= '</html>';

$mail->Body = $contenido;
//enviar mail
$mail->send();
    }
    public function enviarInstrucciones(){
        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = $_ENV['MAIL_HOST'];
        $mail->SMTPAuth = true;
        $mail->Port = (int)($_ENV['MAIL_PORT'] ?? 2525);
        $mail->Username = $_ENV['MAIL_USER'];
        $mail->Password = $_ENV['MAIL_PASS'];
        
        $mail->setFrom($_ENV['MAIL_FROM']);
        $mail->addAddress($this->email, $this->nombre);
        $mail->Subject = 'Reset your password';
        
        $mail->isHTML(TRUE);
        $mail->CharSet = 'UTF-8';
        
        $contenido = '<html>';
        $contenido .= "<p><strong>Hi " . $this->nombre . "</strong> It seems that you have forgotten your password, follorw the next link to reset your password</p>";
        $contenido .= "<p>Press here: <a href='". $_ENV['APP_URL'] ."/restablecer?token=". $this->token ."'>Reset Password </a> </p>";
        $contenido .= "<p> If you haven't created this account, you can ignore this message </p>";
        $contenido .= '</html>';
        
        $mail->Body = $contenido;
        //enviar mail
        $mail->send();
    }
}
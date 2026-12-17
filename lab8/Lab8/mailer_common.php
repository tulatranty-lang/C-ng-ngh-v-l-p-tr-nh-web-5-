<?php
require_once __DIR__ . '/PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer-master/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;

function createMailer(): PHPMailer
{
    $config = require __DIR__ . '/config.php';

    $email = trim($config['email'] ?? '');

    $password = preg_replace(
        '/\s+/',
        '',
        $config['app_password'] ?? ''
    );

    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $password === '' ||
        strpos($password, 'YOUR_') === 0
    ) {
        throw new RuntimeException(
            'Hãy điền Gmail và mật khẩu ứng dụng trong config.php.'
        );
    }

    $mail = new PHPMailer(true);

    // Cấu hình SMTP Gmail
    $mail->isSMTP();

    $mail->Host = 'smtp.gmail.com';

    $mail->SMTPAuth = true;

    $mail->Username = $email;

    $mail->Password = $password;

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;

    $mail->Port = 465;

    // Hỗ trợ tiếng Việt
    $mail->CharSet = PHPMailer::CHARSET_UTF8;

    // Thông tin người gửi
    $mail->setFrom(
        $email,
        $config['sender_name'] ?? 'Lab 8'
    );

    return $mail;
}
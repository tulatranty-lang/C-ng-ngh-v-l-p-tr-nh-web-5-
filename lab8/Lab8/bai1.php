<?php
// BÀI 1: GỬI EMAIL ĐẾN ĐỊA CHỈ CỐ ĐỊNH

require_once __DIR__ . '/mailer_common.php';

try {
    // Khởi tạo PHPMailer
    $mail = createMailer();

    // Địa chỉ người nhận
    $mail->addAddress(
        'quangtd.25it@vku.udn.vn',
        'Nguoi nhan'
    );

    // Cho phép gửi nội dung HTML
    $mail->isHTML(true);

    // Tiêu đề email
    $mail->Subject = 'Bai 1 - Gui thu tu PHP';

    // Nội dung email
    $mail->Body = '<b>Chao ban!</b><br>Chuc an lanh!';

    // Nội dung thay thế nếu không hỗ trợ HTML
    $mail->AltBody = 'Chao ban! Chuc an lanh!';

    // Đính kèm hình ảnh 4.jpg nếu tồn tại
    if (is_file(__DIR__ . '/4.jpg')) {
        $mail->addAttachment(
            __DIR__ . '/4.jpg',
            '4.jpg'
        );
    }

    // Tiến hành gửi email
    $mail->send();

    echo 'Bai 1: Da gui email thanh cong!';

} catch (Throwable $e) {

    http_response_code(500);

    echo 'Bai 1 - Loi: ' .
        htmlspecialchars(
            $e->getMessage(),
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
}
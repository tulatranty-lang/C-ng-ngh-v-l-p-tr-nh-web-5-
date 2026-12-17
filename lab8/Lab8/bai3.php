<?php
// BÀI 3: GỬI EMAIL CHO NHIỀU ĐỊA CHỈ

require_once __DIR__ . '/mailer_common.php';

// Danh sách địa chỉ người nhận
// Các địa chỉ phân cách bằng dấu phẩy
$recipients =
    'dqlight1@gmail.com,dqlight11@gmail.com, quangtd.25it@vku.udn.vn';

try {

    // 1. Khởi tạo PHPMailer
    $mail = createMailer();

    // 2. Tách danh sách email thành mảng
    $email_array = explode(',', $recipients);

    // 3. Xóa khoảng trắng
    $email_array = array_map('trim', $email_array);

    // 4. Xóa phần tử rỗng
    $email_array = array_filter($email_array);

    // 5. Xóa email trùng lặp
    $email_array = array_unique($email_array);

    $count = 0;

    // 6. Duyệt từng địa chỉ email
    foreach ($email_array as $email) {

        // Kiểm tra địa chỉ hợp lệ
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            throw new InvalidArgumentException(
                'Địa chỉ email không hợp lệ: ' . $email
            );
        }

        // Thêm địa chỉ người nhận
        $mail->addAddress($email);

        $count++;
    }

    // 7. Kiểm tra danh sách
    if ($count === 0) {

        throw new InvalidArgumentException(
            'Danh sách người nhận trống.'
        );
    }

    // 8. Thiết lập email
    $mail->isHTML(true);

    $mail->Subject = 'Bai 3 - Gui email cho nhieu nguoi';

    $mail->Body =
        '<b>Xin chào!</b>' .
        '<p>Đây là email thử nghiệm của bài 3.</p>';

    $mail->AltBody =
        'Xin chao! Day la email thu nghiem cua bai 3.';

    // 9. Gửi email
    $mail->send();

    echo 'Bai 3: Da gui email cho ' .
         $count .
         ' dia chi!';

} catch (Throwable $e) {

    http_response_code(500);

    echo 'Bai 3 - Loi: ' .
        htmlspecialchars(
            $e->getMessage(),
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
}
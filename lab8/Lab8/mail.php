<?php
// BÀI 2: XỬ LÝ GỬI EMAIL TỪ FORM

require_once __DIR__ . '/mailer_common.php';

// Chỉ xử lý dữ liệu được gửi bằng POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

try {

    // 1. Lấy dữ liệu từ form
    $email = trim($_POST['email'] ?? '');

    $subject = trim($_POST['tieude'] ?? '');

    $content = trim($_POST['content'] ?? '');

    // 2. Kiểm tra địa chỉ email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException(
            'Email người nhận không hợp lệ.'
        );
    }

    // 3. Kiểm tra tiêu đề và nội dung
    if ($subject === '' || $content === '') {
        throw new InvalidArgumentException(
            'Vui lòng điền tiêu đề và nội dung.'
        );
    }

    // 4. Khởi tạo PHPMailer
    $mail = createMailer();

    // 5. Thêm địa chỉ người nhận
    $mail->addAddress($email, 'Ban');

    // 6. Cho phép định dạng HTML
    $mail->isHTML(true);

    // 7. Gán tiêu đề
    $mail->Subject = $subject;

    // 8. Xử lý nội dung để hiển thị an toàn
    $safeContent = nl2br(
        htmlspecialchars(
            $content,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        )
    );

    // 9. Thiết lập nội dung HTML
    $mail->Body =
        '<b>Xin chào bạn!</b><p>' .
        $safeContent .
        '</p>';

    // 10. Nội dung thay thế dạng văn bản
    $mail->AltBody = "Xin chao ban!\n" . $content;

    // 11. Xử lý file đính kèm (nếu có)
    if (
        isset($_FILES['file']) &&
        $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        // Kiểm tra lỗi upload
        if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException(
                'Lỗi tải tệp lên.'
            );
        }

        // Giới hạn dung lượng 5 MB
        if ($_FILES['file']['size'] > 5 * 1024 * 1024) {
            throw new InvalidArgumentException(
                'Tệp phải nhỏ hơn hoặc bằng 5 MB.'
            );
        }

        // Lấy tên file
        $filename = basename(
            $_FILES['file']['name']
        );

        // Lấy phần mở rộng
        $extension = strtolower(
            pathinfo($filename, PATHINFO_EXTENSION)
        );

        // Danh sách định dạng được phép
        $allowed = [
            'pdf',
            'jpg',
            'jpeg',
            'png',
            'txt',
            'doc',
            'docx'
        ];

        // Kiểm tra file
        if (
            !in_array($extension, $allowed, true) ||
            !is_uploaded_file($_FILES['file']['tmp_name'])
        ) {
            throw new InvalidArgumentException(
                'Tệp đính kèm không hợp lệ.'
            );
        }

        // Đính kèm file vào email
        $mail->addAttachment(
            $_FILES['file']['tmp_name'],
            $filename
        );
    }

    // 12. Gửi email
    $mail->send();

    echo '<meta charset="UTF-8">';
    echo '<h2>Đã gửi email thành công!</h2>';
    echo '<p><a href="index.php">Quay lại biểu mẫu</a></p>';

} catch (Throwable $e) {

    http_response_code(400);

    echo '<meta charset="UTF-8">';

    echo '<h2>Chưa gửi được email</h2>';

    echo '<p>' .
        htmlspecialchars(
            $e->getMessage(),
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        ) .
        '</p>';

    echo '<p><a href="index.php">Thử lại</a></p>';
}
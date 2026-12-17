<?php
session_start();
$message = "";

if (isset($_POST['submit'])) {
    $input_captcha = trim($_POST['captcha'] ?? '');
    $session_captcha = $_SESSION['captcha'] ?? '';

    if ($input_captcha === '') {
        $message = '<p style="color: red; margin-top: 15px;">* Please enter captcha !!!</p>';
    } elseif (strtolower($input_captcha) === strtolower($session_captcha)) {
        $message = '<p style="color: red; margin-top: 15px;">* Right captcha !!!</p>';
    } else {
        $message = '<p style="color: red; margin-top: 15px;">* Wrong captcha !!!</p>';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Captcha Form</title>
</head>
<body>

<form action="" method="POST">
    <p style="margin-bottom: 8px;">Please enter the captcha:</p>
    <div style="display: flex; align-items: center; gap: 10px;">
        <input type="text" name="captcha" style="padding: 8px; width: 180px;" required>
        <img src="capcha.php" alt="captcha" style="height: 38px;">
    </div>
    <br>
    <input type="submit" name="submit" value="Send" style="padding: 4px 15px;">
</form>

<?php echo $message; ?>

</body>
</html>
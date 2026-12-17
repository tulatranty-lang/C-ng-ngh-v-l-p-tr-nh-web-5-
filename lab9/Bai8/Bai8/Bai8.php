<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 8 - TinyMCE</title>
    <!-- Nhúng file JS của TinyMCE theo đúng cấu hình thư mục của bạn -->
    <script src="tinymce/js/tinymce/tinymce.min.js"></script>
    <script>
        tinymce.init({
            selector: 'textarea', // Biến tất cả các thẻ <textarea> thành bộ soạn thảo (thay thế cho replaceall)
            license_key: 'gpl',   // Yêu cầu bắt buộc từ TinyMCE v7 trở lên
            plugins: 'image link lists media table code',
            toolbar: 'undo redo | bold italic | alignleft aligncenter alignright | bullist numlist | link image media | code'
        });
    </script>
</head>
<body>

    <form action="" method="post">
        <label>Tóm tắt 1:</label><br>
        <textarea name="tomtat" cols="80" rows="8"></textarea><br><br>

        <label>Tóm tắt 2:</label><br>
        <textarea name="tomtat1" cols="80" rows="8"></textarea><br><br>

        <input name="ok" type="submit" value="Ok" />
    </form>

    <hr>

    <?php
    if (isset($_POST["ok"])) {
        if (isset($_POST["tomtat"])) {
            echo "<h3>Nội dung Tóm tắt 1:</h3>";
            echo stripslashes($_POST["tomtat"]);
        }

        if (isset($_POST["tomtat1"])) {
            echo "<h3>Nội dung Tóm tắt 2:</h3>";
            echo $_POST["tomtat1"];
        }
    }
    ?>

</body>
</html>
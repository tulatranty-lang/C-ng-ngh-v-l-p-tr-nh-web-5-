<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Lab 8 - Bài 2: Gửi Email</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 580px;
            margin: 48px auto;
            padding: 0 16px;
            color: #17212b;
        }

        form {
            border: 1px solid #dadde2;
            padding: 24px;
            border-radius: 12px;
        }

        label {
            display: block;
            margin: 14px 0 6px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            border: 1px solid #aaa;
            border-radius: 6px;
            font: inherit;
        }

        textarea {
            min-height: 140px;
            resize: vertical;
        }

        button {
            margin-top: 18px;
            border: 0;
            border-radius: 6px;
            padding: 12px 18px;
            color: white;
            background: #1967d2;
            cursor: pointer;
        }

        small {
            color: #586475;
        }
    </style>
</head>

<body>

    <h1>Email tới bạn</h1>

    <p>Lab 8 - Bài 2: Gửi email bằng PHP và PHPMailer.</p>

    <form action="mail.php"
          enctype="multipart/form-data"
          method="POST">

        <!-- Email người nhận -->
        <label for="email">Email người nhận</label>

        <input
            type="email"
            id="email"
            name="email"
            placeholder="nguoinhan@gmail.com"
            required
        >

        <!-- Tiêu đề -->
        <label for="tieude">Tiêu đề</label>

        <input
            type="text"
            id="tieude"
            name="tieude"
            placeholder="Nhập tiêu đề email"
            required
        >

        <!-- Nội dung -->
        <label for="editor">Nội dung</label>

        <textarea
            name="content"
            id="editor"
            placeholder="Nhập nội dung email"
            required
        ></textarea>

        <!-- File đính kèm -->
        <label for="file">Tệp đính kèm</label>

        <input
            type="file"
            id="file"
            name="file"
            accept=".pdf,.jpg,.jpeg,.png,.txt,.doc,.docx"
        >

        <small>
            Tệp tối đa 5 MB, hỗ trợ PDF, ảnh, TXT và Word.
        </small>

        <br>

        <!-- Nút gửi -->
        <button type="submit">
            Gửi
        </button>

    </form>

</body>
</html>
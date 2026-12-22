<?php
$ten = $email = $chude = $noidung = "";
$loi = "";
$thanhcong = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ten = trim($_POST["ten"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $chude = $_POST["chude"] ?? "";
    $noidung = trim($_POST["noidung"] ?? "");

    // Kiểm tra 1: Họ tên và nội dung không được rỗng
    if ($ten == "" || $noidung == "") {
        $loi = "Họ tên và nội dung không được để trống!";
    }
    // Kiểm tra 2: Email đúng định dạng
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $loi = "Email không đúng định dạng!";
    }
    // Kiểm tra 3: Ảnh đại diện hợp lệ
    elseif (
        !isset($_FILES["anh"]) ||
        $_FILES["anh"]["error"] != UPLOAD_ERR_OK
    ) {
        $loi = "Vui lòng chọn ảnh đại diện!";
    } else {
        $loaiAnh = [
            "image/jpeg",
            "image/png",
            "image/gif"
        ];

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES["anh"]["tmp_name"]);

        if (!in_array($mime, $loaiAnh, true)) {
            $loi = "Chỉ chấp nhận ảnh JPG, PNG hoặc GIF!";
        } elseif ($_FILES["anh"]["size"] > 2 * 1024 * 1024) {
            $loi = "Ảnh không được lớn hơn 2MB!";
        } else {
            $thanhcong = "Gửi liên hệ thành công!";
        }
    }
}

function hienThi($giatri) {
    return htmlspecialchars($giatri, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form liên hệ</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            padding: 30px;
        }

        .form-box {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 10px #ccc;
        }

        h2 {
            text-align: center;
            color: #24517a;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            height: 120px;
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #3575b9;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #24517a;
        }

        .loi {
            color: red;
        }

        .thanhcong {
            color: green;
        }
    </style>
</head>

<body>

<div class="form-box">
    <h2>LIÊN HỆ</h2>
    <p>Vui lòng nhập đầy đủ thông tin bên dưới.</p>

    <?php if ($loi != ""): ?>
        <p class="loi"><?php echo hienThi($loi); ?></p>
    <?php endif; ?>

    <?php if ($thanhcong != ""): ?>
        <p class="thanhcong">
            <?php echo hienThi($thanhcong); ?>
        </p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Họ tên</label>
        <input type="text" name="ten"
               value="<?php echo hienThi($ten); ?>">

        <label>Email</label>
        <input type="email" name="email"
               value="<?php echo hienThi($email); ?>">

        <label>Chủ đề</label>
        <select name="chude">
            <?php
            $dsChuDe = [
                "Hỗ trợ kỹ thuật",
                "Góp ý",
                "Khác"
            ];

            foreach ($dsChuDe as $cd) {
                $selected = ($chude == $cd) ? "selected" : "";

                echo '<option value="' . hienThi($cd) . '" '
                    . $selected . '>'
                    . hienThi($cd) . '</option>';
            }
            ?>
        </select>

        <label>Nội dung</label>
        <textarea name="noidung"><?php
            echo hienThi($noidung);
        ?></textarea>

        <label>Upload ảnh đại diện</label>
        <input type="file" name="anh"
               accept=".jpg,.jpeg,.png,.gif">

        <button type="submit">Gửi liên hệ</button>
    </form>
</div>

</body>
</html>
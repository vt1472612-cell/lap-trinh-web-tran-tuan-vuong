<?php
$ketqua = "";
$loi = "";

function tinhDiem($a11, $a12, $a2) {
    return $a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4;
}

function phanLoai($diem) {
    if ($diem >= 8) {
        return "Giỏi";
    } elseif ($diem >= 6.5) {
        return "Khá";
    } elseif ($diem >= 5) {
        return "Trung bình";
    } else {
        return "Chưa đạt";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ten = trim($_POST["name"] ?? "");
    $lop = trim($_POST["class"] ?? "");
    $a11 = $_POST["a11"] ?? "";
    $a12 = $_POST["a12"] ?? "";
    $a2 = $_POST["a2"] ?? "";

    if ($ten === "" || $lop === "" ||
        $a11 === "" || $a12 === "" || $a2 === "") {
        $loi = "Vui lòng nhập đầy đủ thông tin!";
    } elseif (!is_numeric($a11) || !is_numeric($a12) || !is_numeric($a2) ||
              $a11 < 0 || $a11 > 10 ||
              $a12 < 0 || $a12 > 10 ||
              $a2 < 0 || $a2 > 10) {
        $loi = "Điểm phải là số từ 0 đến 10!";
    } else {
        $diem = tinhDiem($a11, $a12, $a2);
        $loai = phanLoai($diem);

        $ten = htmlspecialchars($ten, ENT_QUOTES, "UTF-8");
        $lop = htmlspecialchars($lop, ENT_QUOTES, "UTF-8");

        $ketqua = "Họ tên: $ten <br>
                   Lớp: $lop <br>
                   Điểm tổng kết: " . number_format($diem, 2) . "<br>
                   Phân loại: $loai";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nhập thông tin sinh viên</title>
</head>
<body>

<h2>NHẬP THÔNG TIN SINH VIÊN</h2>

<form method="POST">
    Họ tên:
    <input type="text" name="name" required>
    <br><br>

    Lớp:
    <input type="text" name="class" required>
    <br><br>

    Điểm A11 (30%):
    <input type="number" name="a11"
           min="0" max="10" step="0.1" required>
    <br><br>

    Điểm A12 (30%):
    <input type="number" name="a12"
           min="0" max="10" step="0.1" required>
    <br><br>

    Điểm A2 (40%):
    <input type="number" name="a2"
           min="0" max="10" step="0.1" required>
    <br><br>

    <button type="submit">Tính kết quả</button>
</form>

<p style="color:red;">
    <?php echo $loi; ?>
</p>

<?php if ($ketqua != "") { ?>
    <h3>KẾT QUẢ SINH VIÊN</h3>
    <p><?php echo $ketqua; ?></p>
<?php } ?>

</body>
</html>

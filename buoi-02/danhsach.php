<?php
// Tao mang 5 sinh vien
$students = [
    ["name" => "Tran Tuan Vuong", "class" => "CNTT1", "A11" => 9, "A12" => 8, "A2" => 9],
    ["name" => "Nguyen Van An", "class" => "CNTT1", "A11" => 7, "A12" => 8, "A2" => 7],
    ["name" => "Tran Thi Binh", "class" => "CNTT2", "A11" => 6, "A12" => 5, "A2" => 6],
    ["name" => "Le Van Nam", "class" => "CNTT2", "A11" => 4, "A12" => 5, "A2" => 4],
    ["name" => "Pham Thi Hoa", "class" => "CNTT1", "A11" => 8, "A12" => 9, "A2" => 8]
];

// Ham tinh diem tong ket
function tinhDiem($A11, $A12, $A2) {
    return $A11 * 0.3 + $A12 * 0.3 + $A2 * 0.4;
}

// Ham phan loai
function phanLoai($diem) {
    if ($diem >= 8) {
        return "Gioi";
    } elseif ($diem >= 6.5) {
        return "Kha";
    } elseif ($diem >= 5) {
        return "Trung binh";
    } else {
        return "Chua dat";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bang diem sinh vien</title>

    <style>
        body {
            font-family: Arial;
            margin: 40px;
        }

        h2 {
            text-align: center;
            color: blue;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: lightblue;
        }
    </style>
</head>

<body>

<h2>BANG DIEM 5 SINH VIEN</h2>

<table>
    <tr>
        <th>STT</th>
        <th>Ho ten</th>
        <th>Lop</th>
        <th>A11 (30%)</th>
        <th>A12 (30%)</th>
        <th>A2 (40%)</th>
        <th>Diem tong ket</th>
        <th>Phan loai</th>
    </tr>

    <?php
    $stt = 1;

    foreach ($students as $sv) {

        $diem = tinhDiem(
            $sv["A11"],
            $sv["A12"],
            $sv["A2"]
        );

        $loai = phanLoai($diem);

        echo "<tr>";
        echo "<td>" . $stt++ . "</td>";
        echo "<td>" . htmlspecialchars($sv["name"]) . "</td>";
        echo "<td>" . htmlspecialchars($sv["class"]) . "</td>";
        echo "<td>" . $sv["A11"] . "</td>";
        echo "<td>" . $sv["A12"] . "</td>";
        echo "<td>" . $sv["A2"] . "</td>";
        echo "<td>" . number_format($diem, 2) . "</td>";
        echo "<td>" . $loai . "</td>";
        echo "</tr>";
    }
    ?>

</table>

</body>
</html>
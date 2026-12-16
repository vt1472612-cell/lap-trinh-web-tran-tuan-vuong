<?php
$name = "Trần Tuấn Vương";
$studentId = "225002058";
$major = "Công nghệ thông tin";

$projects = [
    [
        "icon" => "🛍️",
        "name" => "Hệ thống quản lý sản phẩm thủ công",
        "tech" => "Java Swing • SQL Server",
        "description" => "Ứng dụng quản lý sản phẩm, kho hàng, hóa đơn, tài khoản và thống kê doanh thu."
    ],
    [
        "icon" => "🏥",
        "name" => "Hệ thống quản lý bệnh nhân",
        "tech" => "Java • OOP",
        "description" => "Chương trình quản lý thông tin bệnh nhân, chi phí khám chữa bệnh và bảo hiểm."
    ],
    [
        "icon" => "💻",
        "name" => "Quản lý phòng thực hành và thiết bị",
        "tech" => "C++",
        "description" => "Dự án nhóm xây dựng hệ thống quản lý phòng thực hành và thiết bị."
    ],
    [
        "icon" => "🌐",
        "name" => "Dự án lập trình Web",
        "tech" => "PHP • HTML • CSS • MySQL",
        "description" => "Thực hành xây dựng website bằng PHP, HTML, CSS và MySQL."
    ],
    [
        "icon" => "🏠",
        "name" => "Hệ thống nhà thông minh",
        "tech" => "Arduino • Cảm biến • IoT",
        "description" => "Xây dựng mô hình nhà thông minh sử dụng Arduino và cảm biến."
    ],
    [
        "icon" => "📦",
        "name" => "Dự án thiết kế hộp giấy",
        "tech" => "Adobe Photoshop • CorelDRAW",
        "description" => "Thiết kế bao bì hộp giấy, xây dựng bố cục, phối màu và trình bày mẫu thiết kế."
    ]
];

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Portfolio - Trần Tuấn Vương</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #0f172a;
            color: #f8fafc;
            line-height: 1.7;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: auto;
        }

        header {
            padding: 70px 20px;
            text-align: center;
            background: linear-gradient(
                135deg,
                #1e1b4b,
                #581c87,
                #312e81
            );
        }

        .avatar {
            width: 110px;
            height: 110px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: #a78bfa;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 45px;
            border: 4px solid white;
        }

        header h1 {
            font-size: 38px;
            margin: 10px 0;
        }

        header p {
            color: #ddd6fe;
            font-size: 18px;
        }

        .badge {
            display: inline-block;
            background: #7c3aed;
            padding: 8px 20px;
            border-radius: 30px;
            margin-top: 15px;
        }

        section {
            padding: 45px 0;
        }

        h2 {
            color: #c4b5fd;
            font-size: 28px;
            margin-bottom: 25px;
        }

        .card {
            background: #1e293b;
            padding: 25px;
            border-radius: 15px;
            border: 1px solid #334155;
        }

        .info p {
            margin: 10px 0;
        }

        .projects {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(min(100%, 280px), 1fr));
            gap: 20px;
        }

        .project {
            background: #1e293b;
            padding: 25px;
            border-radius: 15px;
            border: 1px solid #334155;
            transition: 0.3s;
        }

        .project:hover {
            transform: translateY(-8px);
            border-color: #a78bfa;
            box-shadow: 0 10px 25px #0005;
        }

        .project-icon {
            font-size: 40px;
        }

        .project h3 {
            color: white;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .tech {
            color: #c4b5fd;
            font-weight: bold;
            font-size: 14px;
        }

        .project p {
            color: #cbd5e1;
        }

        .skills {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .skill {
            background: #312e81;
            color: #ddd6fe;
            padding: 10px 18px;
            border-radius: 25px;
            font-weight: bold;
        }

        footer {
            text-align: center;
            padding: 30px;
            background: #020617;
            color: #94a3b8;
        }

        @media (max-width: 600px) {
            header h1 {
                font-size: 28px;
            }

            h2 {
                font-size: 24px;
            }

            header {
                padding: 45px 15px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="avatar">👨‍💻</div>

    <h1><?php echo e($name); ?></h1>

    <p>Sinh viên ngành Công nghệ thông tin</p>

    <span class="badge">
        PHP Developer | Java | C++ | IoT
    </span>
</header>

<main class="container">

    <section>
        <h2>👤 Giới thiệu bản thân</h2>

        <div class="card info">
            <p>
                <strong>Họ và tên:</strong>
                <?php echo e($name); ?>
            </p>

            <p>
                <strong>Mã sinh viên:</strong>
                <?php echo e($studentId); ?>
            </p>

            <p>
                <strong>Ngành học:</strong>
                <?php echo e($major); ?>
            </p>

            <p>
                Xin chào! Em là Trần Tuấn Vương,
                sinh viên ngành Công nghệ thông tin.

                Em yêu thích lập trình phần mềm,
                phát triển website và nghiên cứu
                các ứng dụng công nghệ IoT.

                Trong quá trình học tập,
                mình đã tham gia thực hiện
                nhiều dự án sử dụng Java,
                C++, PHP và Arduino .
            </p>
        </div>
    </section>

    <section>
        <h2>🚀 Các dự án của tôi</h2>

        <div class="projects">

            <?php foreach ($projects as $project): ?>

                <div class="project">

                    <div class="project-icon">
                        <?php echo e($project["icon"]); ?>
                    </div>

                    <h3>
                        <?php echo e($project["name"]); ?>
                    </h3>

                    <div class="tech">
                        <?php echo e($project["tech"]); ?>
                    </div>

                    <p>
                        <?php echo e($project["description"]); ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>
    </section>

    <section>
        <h2>🛠️ Kỹ năng và công nghệ</h2>

        <div class="skills">
            <span class="skill">Java</span>
            <span class="skill">C++</span>
            <span class="skill">PHP</span>
            <span class="skill">HTML</span>
            <span class="skill">CSS</span>
            <span class="skill">MySQL</span>
            <span class="skill">SQL Server</span>
            <span class="skill">Arduino</span>
            <span class="skill">GitHub</span>
        </div>
    </section>

    <section>
        <h2>🎯 Mục tiêu học tập</h2>

        <div class="card">
            <p>
                Tiếp tục nâng cao kiến thức
                về lập trình và phát triển phần mềm.

                Hoàn thành tốt học phần Lập trình Web,
                xây dựng các ứng dụng thực tế
                và tích lũy kinh nghiệm làm việc nhóm.
            </p>
        </div>
    </section>

</main>

<footer>
    <p>
        © <?php echo date("Y"); ?>
        - <?php echo e($name); ?>
    </p>

    <p>Made with PHP ❤️</p>
</footer>

</body>
</html>
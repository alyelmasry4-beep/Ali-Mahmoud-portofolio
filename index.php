<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "EduShop_Project";

$conn = mysqli_connect($host, $user, $pass);

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
mysqli_select_db($conn, $dbname);

$table_query = "CREATE TABLE IF NOT EXISTS customers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100),
    age INT,
    gender ENUM('male', 'female'),
    email VARCHAR(100)
)";
mysqli_query($conn, $table_query);

$check_empty = mysqli_query($conn, "SELECT id FROM customers LIMIT 1");
if (mysqli_num_rows($check_empty) == 0) {
    mysqli_query($conn, "INSERT INTO customers (full_name, age, gender, email) VALUES 
    ('Jilli Rieger', 67, 'female', 'jilli@example.com'),
    ('Dasi Woosnam', 94, 'female', 'dasi@example.com'),
    ('Ahmed Mohamed', 30, 'male', 'ahmed@example.com'),
    ('Ashlan Stiddard', 38, 'female', 'ashlan@example.com'),
    ('Erskine Vlahos', 116, 'male', 'vlahos@example.com')");
}

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_customer'])) {
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $age = intval($_POST['age']);
    $gender = $_POST['gender'];
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    $insert_query = "INSERT INTO customers (full_name, age, gender, email) VALUES ('$name', '$age', '$gender', '$email')";
    if (mysqli_query($conn, $insert_query)) {
        $message = "<div class='alert alert-success shadow-sm'>✅ تمت إضافة العميل بنجاح!</div>";
    }
}

if (isset($_GET['format']) && $_GET['format'] == 'json') {
    header('Content-Type: application/json');
    $result = mysqli_query($conn, "SELECT * FROM customers");
    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
    echo json_encode(["status" => "success", "count" => count($data), "results" => $data], JSON_PRETTY_PRINT);
    exit;
}

$customers = mysqli_query($conn, "SELECT * FROM customers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>EduShop Pro | نظام إدارة المتدربين</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap');
        body { background-color: #0b0e11; color: #f0f0f0; font-family: 'Cairo', sans-serif; }
        .main-card { background: #15191c; border: 1px solid #2d3339; border-radius: 15px; }
        .table { --bs-table-bg: transparent; color: #fff; }
        .form-control { background: #1b2023; border: 1px solid #343a40; color: #fff; }
        .form-control:focus { background: #22282c; color: #fff; border-color: #0d6efd; box-shadow: none; }
    </style>
</head>
<body class="py-5">

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold text-primary mb-0">EduShop <span class="text-white">Pro</span></h2>
            <small class="text-muted">مشروع تخرج نظام Backend متكامل</small>
        </div>
        <a href="?format=json" target="_blank" class="btn btn-outline-info">إظهار مخرجات الـ API (JSON)</a>
    </div>

    <?= $message ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="main-card p-4 shadow">
                <h5 class="mb-4 border-bottom pb-2">➕ إضافة متدرب جديد</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small">الاسم الكامل</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label small">العمر</label>
                            <input type="number" name="age" class="form-control" value="20">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small">الجنس</label>
                            <select name="gender" class="form-select bg-dark text-white border-secondary">
                                <option value="male">ذكر</option>
                                <option value="female">أنثى</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" name="add_customer" class="btn btn-primary w-100 fw-bold">حفظ البيانات</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="main-card p-0 overflow-hidden shadow">
                <div class="p-3 bg-dark d-flex justify-content-between">
                    <span class="fw-bold">قائمة العملاء (مستوردة من MySQL)</span>
                </div>
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>الاسم</th>
                            <th>العمر</th>
                            <th>الجنس</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($customers)): ?>
                        <tr class="align-middle">
                            <td>#<?= $row['id'] ?></td>
                            <td class="text-info fw-bold"><?= htmlspecialchars($row['full_name']) ?></td>
                            <td><?= $row['age'] ?> عام</td>
                            <td>
                                <span class="badge rounded-pill <?= $row['gender'] == 'male' ? 'bg-primary' : 'bg-danger' ?>">
                                    <?= $row['gender'] == 'male' ? 'ذكر' : 'أنثى' ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-link text-warning p-0 mx-1">تعديل</button>
                                <button class="btn btn-sm btn-link text-danger p-0 mx-1">حذف</button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>
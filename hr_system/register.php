<?php 
include_once 'config.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "รหัสผ่านไม่ตรงกัน";
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetch()) {
            $error = "ชื่อผู้ใช้งานนี้มีคนใช้แล้ว";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (fullname, username, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$fullname, $username, $hashed_password])) {
                echo "<script>alert('ลงทะเบียนสำเร็จ!'); window.location.href='login.php';</script>";
                exit();
            } else {
                $error = "เกิดข้อผิดพลาดในการบันทึกข้อมูล";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ลงทะเบียน - HR System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #e0f2fe 0%, #bfdbfe 100%);
            font-family: 'Prompt', sans-serif;
            min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;
        }
        .reg-card {
            background: #fff; padding: 35px; border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); width: 100%; max-width: 450px;
        }
        .form-control { border-radius: 12px; padding: 10px 15px; border: 2px solid #e2e8f0; }
        .btn-reg { background: #2563eb; color: white; border: none; border-radius: 12px; padding: 12px; font-weight: 600; transition: 0.3s; }
        .btn-reg:hover { background: #1d4ed8; transform: translateY(-2px); }
        .btn-back { background: #f1f5f9; color: #64748b; border: none; border-radius: 12px; padding: 12px; font-weight: 600; text-decoration: none; text-align: center; transition: 0.3s; }
        .btn-back:hover { background: #e2e8f0; color: #1e293b; }
    </style>
</head>
<body>

<div class="reg-card">
    <div class="text-center mb-4">
        <i class="bi bi-person-plus-fill text-primary" style="font-size: 3rem;"></i>
        <h3 class="fw-bold text-dark mt-2">สมัครสมาชิกใหม่</h3>
        <p class="text-muted small">กรุณากรอกข้อมูลให้ครบถ้วนเพื่อเข้าใช้งานระบบ</p>
    </div>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger py-2 text-center small mb-3" style="border-radius: 10px;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label small fw-bold">ชื่อ-นามสกุล</label>
            <input type="text" name="fullname" class="form-control" placeholder="สมชาย ใจดี" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-bold">ชื่อผู้ใช้งาน (Username)</label>
            <input type="text" name="username" class="form-control" placeholder="User123" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-bold">รหัสผ่าน</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <div class="mb-4">
            <label class="form-label small fw-bold">ยืนยันรหัสผ่าน</label>
            <input type="password" name="confirm_password" class="form-control" placeholder="••••••••" required>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-reg shadow-sm">
                ยืนยันการลงทะเบียน <i class="bi bi-check-lg ms-1"></i>
            </button>
            <a href="login.php" class="btn btn-back">
                <i class="bi bi-arrow-left me-1"></i> กลับไปหน้าเข้าสู่ระบบ
            </a>
        </div>
    </form>
</div>

</body>
</html>
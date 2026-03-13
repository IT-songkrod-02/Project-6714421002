<?php 
include_once 'config.php'; 

// ตรวจสอบการ Login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$_POST['username']]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['fullname'];
        header("Location: index.php");
        exit();
    } else { 
        $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง"; 
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - HR System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #c3dafe 100%);
            font-family: 'Prompt', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-card {
            background: #fff;
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            border: none;
        }
        .login-card h2 {
            font-weight: 600;
            color: #2563eb;
            margin-bottom: 30px;
            text-align: center;
        }
        .form-label {
            color: #64748b;
            font-size: 0.9rem;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }
        .btn-login {
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px;
            width: 100%;
            font-weight: 600;
            margin-top: 20px;
            transition: 0.3s;
        }
        .btn-login:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }
        .brand-icon {
            font-size: 3rem;
            color: #2563eb;
            text-align: center;
            display: block;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <i class="bi bi-shield-lock-fill brand-icon"></i>
        <h2>HR Management</h2>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger py-2 text-center" style="font-size: 0.85rem; border-radius: 10px;">
                <i class="bi bi-exclamation-circle me-2"></i><?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">ชื่อผู้ใช้งาน (Username)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0" style="border-radius: 12px 0 0 12px;"><i class="bi bi-person text-muted"></i></span>
                    <input type="text" name="username" class="form-control border-start-0" placeholder="กรอกชื่อผู้ใช้" required>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label">รหัสผ่าน (Password)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0" style="border-radius: 12px 0 0 12px;"><i class="bi bi-key text-muted"></i></span>
                    <input type="password" name="password" class="form-control border-start-0" placeholder="กรอกรหัสผ่าน" required>
                </div>
            </div>

            <button type="submit" class="btn btn-login shadow">
                เข้าสู่ระบบ <i class="bi bi-arrow-right-short ms-1"></i>
            </button>
        </form>
        
        <p class="text-center mt-4 text-muted small">
            ยังไม่มีบัญชี? <a href="register.php" class="text-primary text-decoration-none fw-bold">ลงทะเบียนที่นี่</a>
        </p>
    </div>

</body>
</html>
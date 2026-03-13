<?php 
include_once 'config.php'; 
checkLogin(); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $data = [
            ':emp_code'         => $_POST['emp_code'],
            ':first_name'       => $_POST['first_name'],
            ':last_name'        => $_POST['last_name'],
            ':nickname'         => $_POST['nickname'],
            ':gender'           => $_POST['gender'],
            ':birth_date'       => $_POST['birth_date'],
            ':id_card_number'   => $_POST['id_card_number'],
            ':phone'            => $_POST['phone'],
            ':email'            => $_POST['email'],
            ':address'          => $_POST['address'],
            ':position'         => $_POST['position'],
            ':department'       => $_POST['department'],
            ':salary'           => $_POST['salary'] ?: 0,
            ':start_date'       => $_POST['start_date'],
            ':education_level'  => $_POST['education_level'],
            ':blood_type'       => $_POST['blood_type'],
            ':emergency_contact'=> $_POST['emergency_contact'],
            ':status'           => 'Active' 
        ];

        $sql = "INSERT INTO employees (
                    emp_code, first_name, last_name, nickname, gender, 
                    birth_date, id_card_number, phone, email, address, 
                    position, department, salary, start_date, 
                    education_level, blood_type, emergency_contact, status
                ) VALUES (
                    :emp_code, :first_name, :last_name, :nickname, :gender, 
                    :birth_date, :id_card_number, :phone, :email, :address, 
                    :position, :department, :salary, :start_date, 
                    :education_level, :blood_type, :emergency_contact, :status
                )";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);
        
        echo "<script>window.location.href='index.php?status=added';</script>";
        exit();

    } catch (PDOException $e) {
        $error_msg = "ไม่สามารถเพิ่มข้อมูลได้: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มพนักงานใหม่ - HR System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f0f9ff; font-family: 'Prompt', sans-serif; color: #334155; display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: #fff; border-right: 1px solid #e2e8f0; }
        .main-content { flex: 1; padding: 40px; }
        .nav-link { color: #64748b; padding: 12px 20px; border-radius: 10px; margin: 4px 15px; }
        .nav-link.active { background: #eff6ff; color: #3b82f6; font-weight: 600; }
        .card-custom { background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); border: none; }
        .form-label { font-size: 0.9rem; font-weight: 500; color: #64748b; }
        .form-control, .form-select { border-radius: 10px; padding: 10px 15px; border: 2px solid #e2e8f0; }
        .section-divider { border-top: 1px solid #f1f5f9; margin-top: 30px; padding-top: 20px; }
    </style>
</head>
<body>

<div class="sidebar d-none d-lg-block">
    <div class="p-4 text-center"><h4 class="fw-bold text-primary">HR-PROJECT</h4></div>
    <nav class="nav flex-column">
        <a class="nav-link" href="index.php"><i class="bi bi-house-door me-2"></i> หน้าหลัก</a>
        <a class="nav-link active" href="add.php"><i class="bi bi-person-plus me-2"></i> เพิ่มพนักงาน</a>
        <a class="nav-link" href="report.php"><i class="bi bi-graph-up me-2"></i> รายงานสถิติ</a>
        <hr class="mx-3">
        <a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> ออกจากระบบ</a>
    </nav>
</div>

<div class="main-content">
    <div class="mb-4">
        <h3 class="fw-bold"><i class="bi bi-person-plus-fill me-2 text-primary"></i>ลงทะเบียนพนักงานใหม่</h3>
        <p class="text-muted">กรอกข้อมูลรายละเอียดพนักงานเพื่อบันทึกเข้าสู่ระบบ</p>
    </div>

    <?php if(isset($error_msg)): ?>
        <div class="alert alert-danger text-center"><?= $error_msg ?></div>
    <?php endif; ?>

    <div class="card card-custom">
        <div class="card-body p-5">
            <form method="POST" class="row g-3">
                
                <div class="col-12"><h6 class="fw-bold text-dark"><i class="bi bi-briefcase me-2"></i>ข้อมูลตำแหน่งงาน</h6></div>
                <div class="col-md-3"><label class="form-label">รหัสพนักงาน</label>
                    <input type="text" name="emp_code" class="form-control" placeholder="เช่น EMP001" required></div>
                <div class="col-md-3"><label class="form-label">แผนก</label>
                    <input type="text" name="department" class="form-control" placeholder="เช่น ไอที, บัญชี"></div>
                <div class="col-md-3"><label class="form-label">ตำแหน่ง</label>
                    <input type="text" name="position" class="form-control" placeholder="เช่น พนักงานอาวุโส"></div>
                <div class="col-md-3"><label class="form-label">เงินเดือน</label>
                    <input type="number" step="0.01" name="salary" class="form-control" placeholder="0.00"></div>

                <div class="section-divider col-12"><h6 class="fw-bold text-dark"><i class="bi bi-person me-2"></i>ข้อมูลส่วนตัวและช่องทางการติดต่อ</h6></div>
                <div class="col-md-4"><label class="form-label">ชื่อ</label>
                    <input type="text" name="first_name" class="form-control" required></div>
                <div class="col-md-4"><label class="form-label">นามสกุล</label>
                    <input type="text" name="last_name" class="form-control" required></div>
                <div class="col-md-4"><label class="form-label">ชื่อเล่น</label>
                    <input type="text" name="nickname" class="form-control"></div>
                
                <div class="col-md-2"><label class="form-label">เพศ</label>
                    <select name="gender" class="form-select">
                        <option value="Male">ชาย</option>
                        <option value="Female">หญิง</option>
                        <option value="Other">อื่นๆ</option>
                    </select>
                </div>
                <div class="col-md-3"><label class="form-label">วันเกิด</label>
                    <input type="date" name="birth_date" class="form-control"></div>
                <div class="col-md-4"><label class="form-label">เลขบัตรประชาชน</label>
                    <input type="text" name="id_card_number" class="form-control" maxlength="13"></div>
                <div class="col-md-3"><label class="form-label">กรุ๊ปเลือด</label>
                    <input type="text" name="blood_type" class="form-control" placeholder="เช่น A, B, O, AB"></div>

                <div class="col-md-4"><label class="form-label">เบอร์โทรศัพท์</label>
                    <input type="text" name="phone" class="form-control"></div>
                <div class="col-md-4"><label class="form-label">อีเมล</label>
                    <input type="email" name="email" class="form-control"></div>
                <div class="col-md-4"><label class="form-label">ระดับการศึกษา</label>
                    <input type="text" name="education_level" class="form-control"></div>

                <div class="col-md-4"><label class="form-label">วันที่เริ่มงาน</label>
                    <input type="date" name="start_date" class="form-control"></div>
                <div class="col-md-8"><label class="form-label">ติดต่อฉุกเฉิน (ชื่อ-เบอร์โทร)</label>
                    <input type="text" name="emergency_contact" class="form-control"></div>
                
                <div class="col-12"><label class="form-label">ที่อยู่ปัจจุบัน</label>
                    <textarea name="address" class="form-control" rows="2"></textarea></div>

                <div class="col-12 mt-5 text-end border-top pt-4">
                    <a href="index.php" class="btn btn-light px-4 me-2 border">ยกเลิก</a>
                    <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow">บันทึกพนักงานใหม่</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
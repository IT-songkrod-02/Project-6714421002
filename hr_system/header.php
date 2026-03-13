<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --main-color: #2563eb; --bg-color: #f8fafc; }
        body { font-family: 'Prompt', sans-serif; background-color: var(--bg-color); margin: 0; }
        .sidebar { width: 280px; height: 100vh; background: #fff; position: fixed; border-right: 1px solid #e2e8f0; padding-top: 20px; }
        .main-content { margin-left: 280px; padding: 40px; min-height: 100vh; }
        .nav-link { color: #64748b; padding: 12px 25px; border-radius: 12px; margin: 4px 15px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background: #eff6ff; color: var(--main-color); font-weight: 600; }
        .card { border: none; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); background: #fff; }
        .btn-primary { background: var(--main-color); border: none; border-radius: 12px; padding: 12px 24px; }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="px-4 mb-4"><h4 class="fw-bold text-primary"><i class="bi bi-person-workspace"></i> HR-SYSTEM</h4></div>
    <nav class="nav flex-column">
        <a class="nav-link active" href="index.php"><i class="bi bi-grid-1x2-fill me-2"></i> หน้าหลัก</a>
        <a class="nav-link" href="add.php"><i class="bi bi-person-plus-fill me-2"></i> เพิ่มพนักงาน</a>
        <a class="nav-link" href="report.php"><i class="bi bi-bar-chart-line-fill me-2"></i> สถิติรายงาน</a>
        <hr class="mx-4 my-3 text-muted">
        <a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> ออกจากระบบ</a>
    </nav>
</div>
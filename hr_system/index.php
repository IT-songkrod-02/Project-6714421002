<?php include_once 'config.php'; checkLogin(); include 'header.php'; ?>

<div class="main-content">
    <div class="card overflow-hidden shadow-sm">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">รหัส</th>
                    <th>พนักงาน</th>
                    <th>ตำแหน่ง</th>
                    <th>สถานะ</th> <th class="text-center">จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $stmt = $pdo->query("SELECT * FROM employees ORDER BY id DESC");
                while($row = $stmt->fetch()): 
                ?>
                <tr>
                    <td class="ps-4 fw-bold">#<?= $row['emp_code'] ?></td>
                    <td><?= $row['first_name'].' '.$row['last_name'] ?></td>
                    <td><?= $row['position'] ?></td>

                    <td>
                        <?php if ($row['status'] == 'Resigned'): ?>
                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2 fw-normal">
                                <i class="bi bi-person-x-fill me-1"></i> Resigned
                            </span>
                        <?php else: ?>
                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 fw-normal">
                                <i class="bi bi-check-circle-fill me-1"></i> Active
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-light border text-primary"><i class="bi bi-pencil"></i></a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-light border text-danger" onclick="return confirm('ลบข้อมูล?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
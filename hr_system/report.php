<?php include_once 'config.php'; checkLogin(); include 'header.php';
$depts = $pdo->query("SELECT department, COUNT(*) as c FROM employees WHERE department!='' GROUP BY department")->fetchAll();
?>
<div class="main-content">
    <h3 class="fw-bold mb-4">รายงานสถิติแยกตามแผนก</h3>
    <div class="card p-4 shadow-sm" style="max-width: 800px;">
        <canvas id="chart"></canvas>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('chart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($depts, 'department')) ?>,
        datasets: [{ label: 'จำนวนพนักงาน', data: <?= json_encode(array_column($depts, 'c')) ?>, backgroundColor: '#2563eb', borderRadius: 10 }]
    },
    options: { plugins: { legend: { display: false } } }
});
</script>
</body></html>
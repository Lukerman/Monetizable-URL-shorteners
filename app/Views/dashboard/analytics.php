<?php ob_start(); ?>
<div class="row">
    <div class="col-12 mb-4">
        <a href="/dashboard" class="btn btn-outline-light btn-sm">&larr; Back to Dashboard</a>
    </div>

    <div class="col-12 mb-4">
        <div class="glass-card p-4">
            <h3 class="mb-0 text-primary fw-bold"><?= htmlspecialchars($link['alias']) ?></h3>
            <p class="text-muted mb-0"><?= htmlspecialchars($link['long_url']) ?></p>
            <h5 class="mt-3">Total Clicks: <span class="badge bg-success"><?= $total_clicks ?></span></h5>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="glass-card p-4 h-100">
            <h4>Device Types</h4>
            <canvas id="deviceChart"></canvas>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="glass-card p-4 h-100">
            <h4>Top Referrers</h4>
            <ul class="list-group list-group-flush bg-transparent">
                <?php arsort($referrers); $i=0; foreach($referrers as $ref => $count): if($i++>5) break; ?>
                    <li class="list-group-item bg-transparent text-white d-flex justify-content-between align-items-center">
                        <?= htmlspecialchars($ref) ?>
                        <span class="badge bg-primary rounded-pill"><?= $count ?></span>
                    </li>
                <?php endforeach; ?>
                <?php if(empty($referrers)): ?>
                    <li class="list-group-item bg-transparent text-white">No referrers yet.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('deviceChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Desktop', 'Mobile', 'Tablet', 'Bot'],
            datasets: [{
                data: [<?= $devices['desktop'] ?>, <?= $devices['mobile'] ?>, <?= $devices['tablet'] ?>, <?= $devices['bot'] ?>],
                backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3545'],
                borderWidth: 0
            }]
        },
        options: {
            plugins: {
                legend: { labels: { color: '#fff' } }
            }
        }
    });
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/main.php';
?>

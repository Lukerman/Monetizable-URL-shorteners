<?php ob_start(); ?>
<div class="row">
    <div class="col-md-3">
        <div class="list-group glass-card">
            <a href="/dashboard" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">Dashboard</a>
            <a href="/bio-pages" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">Bio Pages</a>
            <a href="/qr-codes" class="list-group-item list-group-item-action active bg-primary border-0">QR Codes</a>
        </div>
    </div>

    <div class="col-md-9">
        <div class="glass-card p-4 mb-4">
            <h4>Generate QR Code</h4>
            <form action="/qr-codes/generate" method="POST" class="row g-3">
                <?= \Core\Security::csrfField() ?>
                <div class="col-md-4">
                    <input type="text" name="name" class="form-control bg-dark text-white border-secondary" placeholder="QR Name (e.g., WiFi, Menu)" required>
                </div>
                <div class="col-md-6">
                    <input type="text" name="data" class="form-control bg-dark text-white border-secondary" placeholder="Data (URL, Text, etc)" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Generate</button>
                </div>
            </form>
        </div>

        <div class="glass-card p-4">
            <h4>Your QR Codes</h4>
            <div class="row">
                <?php foreach($qrs as $qr): ?>
                <?php $settings = json_decode($qr['settings'], true); ?>
                <div class="col-md-4 mb-4">
                    <div class="card bg-dark text-white border-secondary h-100 text-center">
                        <div class="card-body">
                            <img src="<?= htmlspecialchars($settings['image_url']) ?>" alt="QR" class="img-fluid bg-white p-2 rounded mb-3" style="max-width: 150px;">
                            <h5 class="card-title"><?= htmlspecialchars($qr['name']) ?></h5>
                            <p class="card-text text-truncate small"><?= htmlspecialchars($qr['data']) ?></p>
                            <a href="<?= htmlspecialchars($settings['image_url']) ?>" download="qr-code.png" target="_blank" class="btn btn-sm btn-outline-success">Download</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if(empty($qrs)): ?>
                    <p class="text-center w-100 mt-3">You haven't generated any QR codes yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/main.php';
?>

<?php ob_start(); ?>
<div class="row">
    <div class="col-md-3">
        <div class="list-group glass-card">
            <a href="/dashboard" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">Dashboard</a>
            <a href="/bio-pages" class="list-group-item list-group-item-action active bg-primary border-0">Bio Pages</a>
            <a href="/qr-codes" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">QR Codes</a>
        </div>
    </div>

    <div class="col-md-9">
        <div class="glass-card p-4 mb-4">
            <h4>Create Link-in-Bio Page</h4>
            <form action="/bio-pages/create" method="POST" class="row g-3">
                <?= \Core\Security::csrfField() ?>
                <div class="col-md-6">
                    <input type="text" name="title" class="form-control bg-dark text-white border-secondary" placeholder="Page Title (e.g., My Links)" required>
                </div>
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-dark text-white border-secondary">/bio-</span>
                        <input type="text" name="alias" class="form-control bg-dark text-white border-secondary" placeholder="alias" required>
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Create</button>
                </div>
            </form>
        </div>

        <div class="glass-card p-4">
            <h4>Your Bio Pages</h4>
            <div class="row">
                <?php foreach($pages as $page): ?>
                <div class="col-md-6 mb-3">
                    <div class="card bg-dark text-white border-secondary h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($page['title']) ?></h5>
                            <p class="card-text text-muted mb-2">/<?= htmlspecialchars($page['alias']) ?></p>
                            <a href="/<?= htmlspecialchars($page['alias']) ?>" target="_blank" class="btn btn-sm btn-outline-info">View Page</a>
                            <a href="/bio-pages/edit/<?= htmlspecialchars($page['alias']) ?>" class="btn btn-sm btn-outline-warning ms-2">Edit</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if(empty($pages)): ?>
                    <p class="text-center w-100 mt-3">You haven't created any Bio pages yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/main.php';
?>

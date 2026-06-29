<?php ob_start(); ?>
<div class="row align-items-center mt-5">
    <div class="col-12 text-center mb-5">
        <h1 class="display-5 fw-bold text-white">Simple, Transparent Pricing</h1>
        <p class="lead text-muted">Choose the perfect plan for your link management needs.</p>
    </div>

    <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-danger mx-auto" style="max-width: 600px;"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <?php foreach($plans as $plan): ?>
    <?php $features = json_decode($plan['features'], true); ?>
    <div class="col-md-4 mb-4">
        <div class="glass-card p-4 h-100 text-center <?= $plan['name'] === 'Pro' ? 'border-primary' : '' ?>">
            <?php if($plan['name'] === 'Pro'): ?>
                <span class="badge bg-primary position-absolute top-0 start-50 translate-middle">Most Popular</span>
            <?php endif; ?>
            <h3 class="mt-3"><?= htmlspecialchars($plan['name']) ?></h3>
            <h1 class="display-4 fw-bold mt-3">$<?= number_format($plan['price_monthly'], 2) ?></h1>
            <p class="text-muted">per month</p>

            <ul class="list-group list-group-flush bg-transparent text-start mt-4 mb-4">
                <li class="list-group-item bg-transparent text-white border-secondary"><i class="bi bi-check-circle-fill text-success me-2"></i> <?= $features['links'] ?> Links</li>
                <li class="list-group-item bg-transparent text-white border-secondary"><i class="bi bi-check-circle-fill text-success me-2"></i> <?= $features['domains'] ?> Custom Domains</li>
                <li class="list-group-item bg-transparent text-white border-secondary"><i class="bi bi-check-circle-fill text-success me-2"></i> <?= $features['bio_pages'] ?> Bio Pages</li>
                <li class="list-group-item bg-transparent text-white border-secondary"><i class="bi bi-check-circle-fill text-success me-2"></i> Advanced Analytics</li>
                <li class="list-group-item bg-transparent text-white border-secondary"><i class="bi bi-check-circle-fill text-success me-2"></i> Link Monetization</li>
            </ul>

            <a href="/checkout/<?= $plan['id'] ?>" class="btn <?= $plan['name'] === 'Pro' ? 'btn-primary' : 'btn-outline-light' ?> w-100">Choose Plan</a>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="text-center mt-5 text-muted">
    <p>Need an enterprise solution? <a href="mailto:contact@linksphere.pro" class="text-info">Contact us</a>.</p>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/main.php';
?>

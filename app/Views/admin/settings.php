<?php ob_start(); ?>
<div class="row">
    <div class="col-md-3">
        <div class="list-group glass-card">
            <a href="/admin/settings" class="list-group-item list-group-item-action active bg-warning border-0 text-dark fw-bold">Settings & Ads</a>
            <a href="/admin/users" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">Users</a>
            <a href="/dashboard" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">&larr; User Dashboard</a>
        </div>
    </div>

    <div class="col-md-9">
        <div class="glass-card p-4">
            <h3 class="mb-4">Platform Settings</h3>

            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success">Settings saved successfully.</div>
            <?php endif; ?>

            <form action="/admin/settings" method="POST">
                <?= \Core\Security::csrfField() ?>
                <h5 class="text-primary mb-3">General Settings</h5>
                <div class="mb-3">
                    <label>Site Name</label>
                    <input type="text" name="site_name" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($settings['site_name']) ?>">
                </div>

                <h5 class="text-primary mt-4 mb-3">Monetization / Ad Engine</h5>
                <p class="text-muted small">Paste your Ad Network JS (e.g., Google AdSense, Adsterra, Monetag) below. This will be shown on the interstitial redirect page.</p>
                <div class="mb-3">
                    <label>Interstitial Ad JS Code</label>
                    <textarea name="ad_interstitial_js" rows="5" class="form-control bg-dark text-white border-secondary"><?= htmlspecialchars($settings['ad_interstitial_js']) ?></textarea>
                </div>

                <h5 class="text-primary mt-4 mb-3">AI Integration (OpenAI)</h5>
                <div class="mb-3">
                    <label>API Key</label>
                    <input type="text" name="ai_api_key" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($settings['ai_api_key']) ?>">
                </div>

                <h5 class="text-primary mt-4 mb-3">Billing Gateway (Stripe)</h5>
                <div class="mb-3">
                    <label>Public Key</label>
                    <input type="text" name="stripe_public_key" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($settings['stripe_public_key']) ?>">
                </div>

                <button type="submit" class="btn btn-warning text-dark fw-bold px-4 mt-3">Save All Settings</button>
            </form>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/main.php';
?>

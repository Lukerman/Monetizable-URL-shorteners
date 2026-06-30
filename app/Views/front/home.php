<?php ob_start(); ?>
<div class="row align-items-center min-vh-75 mt-5 py-5">
    <div class="col-lg-6 mb-5 mb-lg-0">
        <h1 class="display-4 fw-bold mb-4">Enterprise URL Management <span class="text-primary">Evolved</span>.</h1>
        <p class="lead mb-4 text-muted">Shorten links, generate QR codes, build bio pages, and monetize your traffic globally with advanced routing and A/B testing.</p>
        <div class="d-flex gap-3">
            <a href="/register" class="btn btn-gradient btn-lg px-4">Get Started Free</a>
            <a href="#features" class="btn btn-outline-light btn-lg px-4">Explore Features</a>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="glass-card p-4 text-center mt-4 mt-lg-0">
            <h3 class="mb-3">Shorten a Link Quickly</h3>
            <form action="/api/v1/shorten" method="POST" id="quickShorten">
                <?= isset($_SESSION['user_id']) ? \Core\Security::csrfField() : '' ?>
                <div class="input-group mb-3">
                    <input type="url" name="long_url" class="form-control form-control-lg bg-dark text-white border-secondary" placeholder="Paste long url here..." required>
                    <button class="btn btn-primary px-4" type="submit">Shorten</button>
                </div>
            </form>
            <div id="quickResult" class="mt-3 text-success fw-bold"></div>
        </div>
    </div>
</div>

<div class="row mt-5" id="features">
    <div class="col-md-4 mb-4">
        <div class="glass-card p-4 h-100">
            <h4 class="text-primary">Monetize Links</h4>
            <p class="text-muted">Earn money with every click through our smart Ad network routing engine.</p>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="glass-card p-4 h-100">
            <h4 class="text-primary">Advanced Analytics</h4>
            <p class="text-muted">Track GEO, devices, browsers, and conversions in real-time.</p>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="glass-card p-4 h-100">
            <h4 class="text-primary">Bio Pages & QR</h4>
            <p class="text-muted">Create stunning Link-in-Bio pages and trackable QR codes in seconds.</p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/main.php';
?>

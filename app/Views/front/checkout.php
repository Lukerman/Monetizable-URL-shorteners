<?php ob_start(); ?>
<div class="row justify-content-center mt-5">
    <div class="col-md-6">
        <div class="glass-card p-5">
            <h3 class="mb-4">Secure Checkout</h3>

            <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-dark rounded border border-secondary">
                <div>
                    <h5 class="mb-0 text-white"><?= htmlspecialchars($plan['name']) ?> Plan</h5>
                    <small class="text-muted">Monthly Subscription</small>
                </div>
                <h3 class="mb-0 text-success">$<?= number_format($plan['price_monthly'], 2) ?></h3>
            </div>

            <form action="/checkout/process" method="POST">
                <?= \Core\Security::csrfField() ?>
                <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">

                <div class="mb-3">
                    <label class="form-label">Name on Card</label>
                    <input type="text" class="form-control bg-dark text-white border-secondary" placeholder="John Doe" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Card Number</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary text-muted"><i class="bi bi-credit-card"></i></span>
                        <input type="text" class="form-control bg-dark text-white border-secondary" placeholder="0000 0000 0000 0000" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Expiry Date</label>
                        <input type="text" class="form-control bg-dark text-white border-secondary" placeholder="MM/YY" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label">CVC</label>
                        <input type="text" class="form-control bg-dark text-white border-secondary" placeholder="123" required>
                    </div>
                </div>

                <div class="alert alert-info py-2 small">
                    <i class="bi bi-info-circle me-2"></i> This is a secure 256-bit SSL encrypted connection.
                </div>

                <button type="submit" class="btn btn-gradient w-100 py-3 fw-bold">Pay $<?= number_format($plan['price_monthly'], 2) ?> & Subscribe</button>
            </form>
            <div class="text-center mt-3">
                <a href="/pricing" class="text-muted text-decoration-none">&larr; Back to Pricing</a>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/main.php';
?>

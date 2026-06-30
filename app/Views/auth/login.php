<?php ob_start(); ?>
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="glass-card p-5">
            <h3 class="text-center mb-4">Welcome Back</h3>

            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if(isset($_GET['registered'])): ?>
                <div class="alert alert-success">Registration successful! Please login.</div>
            <?php endif; ?>

            <form action="/login" method="POST">
                <?= \Core\Security::csrfField() ?>
                <div class="mb-3">
                    <label class="form-label">Email address</label>
                    <input type="email" name="email" class="form-control bg-dark text-white border-secondary" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control bg-dark text-white border-secondary" required>
                </div>
                <div class="mb-4 form-check">
                    <input type="checkbox" name="remember_me" class="form-check-input bg-dark border-secondary" id="rememberMe">
                    <label class="form-check-label text-muted" for="rememberMe">Remember Me</label>
                </div>
                <button type="submit" class="btn btn-gradient w-100 py-2">Login</button>
            </form>
            <div class="text-center mt-3">
                <a href="/register" class="text-muted text-decoration-none">Don't have an account? Sign up</a>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/main.php';
?>

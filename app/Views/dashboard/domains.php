<?php ob_start(); ?>
<div class="row">
    <div class="col-md-3">
        <div class="list-group glass-card">
            <a href="/dashboard" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">Dashboard</a>
            <a href="/domains" class="list-group-item list-group-item-action active bg-primary border-0">Custom Domains</a>
            <a href="/bio-pages" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">Bio Pages</a>
            <a href="/qr-codes" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">QR Codes</a>
        </div>
    </div>

    <div class="col-md-9">
        <div class="glass-card p-4 mb-4">
            <h4>Add Custom Domain</h4>

            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
            <?php endif; ?>
            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
            <?php endif; ?>

            <p class="text-muted mb-3">To use your own domain (e.g., <code>link.yourbrand.com</code>), create a CNAME record in your DNS settings pointing to <strong><?= htmlspecialchars($target_cname) ?></strong>.</p>

            <form action="/domains/add" method="POST" class="row g-3">
                <?= \Core\Security::csrfField() ?>
                <div class="col-md-9">
                    <input type="text" name="domain" class="form-control bg-dark text-white border-secondary" placeholder="link.yourdomain.com" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">Add Domain</button>
                </div>
            </form>
        </div>

        <div class="glass-card p-4">
            <h4>Your Domains</h4>
            <div class="table-responsive">
                <table class="table table-dark table-hover text-white align-middle">
                    <thead>
                        <tr>
                            <th>Domain</th>
                            <th>Status</th>
                            <th>Date Added</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($domains as $domain): ?>
                        <tr>
                            <td><?= htmlspecialchars($domain['domain']) ?></td>
                            <td>
                                <?php if($domain['status'] == 'active'): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php elseif($domain['status'] == 'pending'): ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Failed</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('M d, Y', strtotime($domain['created_at'])) ?></td>
                            <td>
                                <?php if($domain['status'] != 'active'): ?>
                                    <form action="/domains/verify/<?= $domain['id'] ?>" method="POST" class="d-inline">
                                        <?= \Core\Security::csrfField() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-info">Verify DNS</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($domains)): ?>
                            <tr><td colspan="4" class="text-center">No custom domains added yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/main.php';
?>

<?php ob_start(); ?>
<div class="row">
    <div class="col-md-3">
        <div class="list-group glass-card">
            <a href="/admin/settings" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">Settings & Ads</a>
            <a href="/admin/users" class="list-group-item list-group-item-action active bg-warning border-0 text-dark fw-bold">Users</a>
            <a href="/dashboard" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">&larr; User Dashboard</a>
        </div>
    </div>

    <div class="col-md-9">
        <div class="glass-card p-4">
            <h3 class="mb-4">Manage Users</h3>

            <div class="table-responsive">
                <table class="table table-dark table-hover text-white align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Balance</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $u): ?>
                        <tr>
                            <td><?= $u['id'] ?></td>
                            <td><?= htmlspecialchars($u['username']) ?></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td><span class="badge <?= $u['role'] == 'superadmin' ? 'bg-danger' : 'bg-primary' ?>"><?= $u['role'] ?></span></td>
                            <td>$<?= number_format($u['balance'], 4) ?></td>
                            <td><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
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

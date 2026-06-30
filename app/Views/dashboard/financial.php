<?php ob_start(); ?>
<div class="row">
    <div class="col-md-3">
        <div class="list-group glass-card">
            <a href="/dashboard" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">Dashboard</a>
            <a href="/financial" class="list-group-item list-group-item-action active bg-success border-0">Financials</a>
            <a href="/dashboard" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">My Links</a>
        </div>
    </div>

    <div class="col-md-9">
        <div class="glass-card p-4 mb-4 text-center">
            <h4 class="text-muted">Available Balance</h4>
            <h1 class="display-3 text-success fw-bold">$<?= number_format($user['balance'], 4) ?></h1>
            <button class="btn btn-success px-5 mt-3" data-bs-toggle="modal" data-bs-target="#withdrawModal">Request Withdrawal</button>
        </div>

        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>
        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6">
                <div class="glass-card p-4">
                    <h4>Recent Earnings</h4>
                    <div class="table-responsive">
                        <table class="table table-dark table-sm text-white">
                            <tbody>
                                <?php foreach(array_slice($earnings, 0, 10) as $earning): ?>
                                <tr>
                                    <td><?= date('M d', strtotime($earning['created_at'])) ?></td>
                                    <td><small class="text-muted"><?= htmlspecialchars($earning['description'] ?? $earning['source']) ?></small></td>
                                    <td class="text-success text-end">+$<?= number_format($earning['amount'], 4) ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($earnings)): ?><tr><td colspan="3">No earnings yet.</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="glass-card p-4">
                    <h4>Withdrawal History</h4>
                    <div class="table-responsive">
                        <table class="table table-dark table-sm text-white">
                            <tbody>
                                <?php foreach($withdrawals as $w): ?>
                                <tr>
                                    <td><?= date('M d', strtotime($w['created_at'])) ?></td>
                                    <td>$<?= number_format($w['amount'], 2) ?></td>
                                    <td class="text-end">
                                        <?php if($w['status'] == 'approved') echo '<span class="badge bg-success">Approved</span>'; ?>
                                        <?php if($w['status'] == 'pending') echo '<span class="badge bg-warning text-dark">Pending</span>'; ?>
                                        <?php if($w['status'] == 'rejected') echo '<span class="badge bg-danger">Rejected</span>'; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($withdrawals)): ?><tr><td colspan="3">No withdrawals yet.</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Withdraw Modal -->
<div class="modal fade text-dark" id="withdrawModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Request Withdrawal</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="/financial/withdraw" method="POST">
        <?= \Core\Security::csrfField() ?>
        <div class="modal-body">
            <div class="mb-3">
                <label>Amount ($5.00 min)</label>
                <input type="number" step="0.01" min="5" name="amount" class="form-control" value="<?= number_format($user['balance'], 2, '.', '') ?>" required>
            </div>
            <div class="mb-3">
                <label>Withdrawal Method</label>
                <select name="method" class="form-select" required>
                    <option value="paypal">PayPal</option>
                    <option value="crypto">Crypto (USDT)</option>
                    <option value="bank">Bank Transfer</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Payment Details (Email / Wallet Address)</label>
                <textarea name="details" class="form-control" rows="3" required></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-success">Submit Request</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/main.php';
?>

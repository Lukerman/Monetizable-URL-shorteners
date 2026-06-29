<?php ob_start(); ?>
<div class="row">
    <div class="col-md-3">
        <div class="list-group glass-card">
            <a href="/dashboard" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">Dashboard</a>
            <a href="/api-docs" class="list-group-item list-group-item-action active bg-primary border-0">Developer API</a>
            <a href="/domains" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">Custom Domains</a>
        </div>
    </div>

    <div class="col-md-9">
        <div class="glass-card p-4 mb-4">
            <h3 class="mb-1">API Credentials</h3>
            <p class="text-muted">Use this API key to authenticate your requests. Do not share it with anyone.</p>

            <div class="input-group mb-3 mt-4">
                <span class="input-group-text bg-dark text-muted border-secondary">API Key</span>
                <input type="text" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($user['api_key']) ?>" readonly>
                <button class="btn btn-outline-secondary" onclick="navigator.clipboard.writeText('<?= htmlspecialchars($user['api_key']) ?>');alert('Copied!')">Copy</button>
            </div>
        </div>

        <div class="glass-card p-4">
            <h4 class="mb-4">Shorten URL Endpoint</h4>
            <p>To programmatically shorten URLs, send a POST request to our API.</p>

            <h6 class="text-primary mt-4">Endpoint</h6>
            <pre class="bg-dark text-white p-3 rounded border border-secondary"><code>POST <?= $site_url ?>/api/v1/shorten</code></pre>

            <h6 class="text-primary mt-4">Headers</h6>
            <table class="table table-dark table-bordered">
                <tr><td><code>Authorization</code></td><td>Bearer <?= htmlspecialchars($user['api_key']) ?></td></tr>
            </table>

            <h6 class="text-primary mt-4">Parameters (x-www-form-urlencoded or JSON)</h6>
            <table class="table table-dark table-bordered">
                <tr><td><code>long_url</code></td><td>Required</td><td>The destination URL.</td></tr>
                <tr><td><code>custom_alias</code></td><td>Optional</td><td>A custom string for the shortened link.</td></tr>
                <tr><td><code>is_monetized</code></td><td>Optional</td><td>Set to 1 to enable Ad interstitial.</td></tr>
            </table>

            <h6 class="text-primary mt-4">Example Request (cURL)</h6>
            <pre class="bg-dark text-white p-3 rounded border border-secondary"><code>curl -X POST <?= $site_url ?>/api/v1/shorten \
  -H "Authorization: Bearer <?= htmlspecialchars($user['api_key']) ?>" \
  -d "long_url=https://example.com" \
  -d "custom_alias=mycustomlink"</code></pre>

            <h6 class="text-primary mt-4">Example Response</h6>
            <pre class="bg-dark text-white p-3 rounded border border-secondary"><code>{
  "success": true,
  "short_url": "<?= $site_url ?>/mycustomlink"
}</code></pre>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/main.php';
?>

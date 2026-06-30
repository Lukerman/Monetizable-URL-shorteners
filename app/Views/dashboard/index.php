<?php ob_start(); ?>
<div class="row">
    <div class="col-md-3">
        <div class="list-group glass-card">
            <a href="/dashboard" class="list-group-item list-group-item-action active bg-primary border-0">Dashboard</a>
            <a href="/dashboard" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">My Links</a>
            <a href="/domains" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">Custom Domains</a>
            <a href="/financial" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">Financials</a>
            <a href="/bio-pages" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">Bio Pages</a>
            <a href="/qr-codes" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">QR Codes</a>
        </div>
    </div>
    <div class="col-md-9">
        <div class="glass-card p-4 mb-4">
            <h4>Create New Link</h4>
            <form id="dashboardShorten">
                <?= \Core\Security::csrfField() ?>
                <div class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <input type="url" name="long_url" class="form-control bg-dark text-white border-secondary" placeholder="Enter long URL" required>
                    </div>
                    <div class="col-md-3">
                        <select name="domain_id" class="form-select bg-dark text-white border-secondary">
                            <option value="">Default Domain</option>
                            <?php foreach($active_domains ?? [] as $d): ?>
                                <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['domain']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="custom_alias" class="form-control bg-dark text-white border-secondary" placeholder="Custom Alias">
                    </div>
                    <div class="col-12 mt-3">
                        <input type="text" name="title" id="linkTitle" class="form-control bg-dark text-white border-secondary mb-2" placeholder="Link Title (Optional)">
                        <button type="button" class="btn btn-sm btn-outline-info ai-btn" onclick="generateAI('title')"><i class="bi bi-magic"></i> AI Optimize Title</button>
                    </div>
                    <div class="col-12 mt-3">
                        <button class="btn btn-sm btn-outline-secondary mb-2" type="button" data-bs-toggle="collapse" data-bs-target="#geoTargeting" aria-expanded="false" aria-controls="geoTargeting">
                            <i class="bi bi-globe"></i> Add Geo-Targeting
                        </button>
                        <div class="collapse" id="geoTargeting">
                            <div class="card card-body bg-dark border-secondary">
                                <label class="text-muted small mb-1">Country Code (e.g. US, GB, IN) : URL</label>
                                <div id="geoFields">
                                    <div class="input-group mb-2">
                                        <input type="text" name="geo_country[]" class="form-control bg-dark text-white border-secondary" placeholder="US">
                                        <input type="url" name="geo_url[]" class="form-control bg-dark text-white border-secondary w-50" placeholder="https://example.com/us">
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addGeoField()">+ Add Another Country</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mt-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_monetized" id="monetizeCheck">
                            <label class="form-check-label" for="monetizeCheck">Monetize this link (Show Ads)</label>
                        </div>
                    </div>
                    <div class="col-12 mt-3">
                        <button type="submit" class="btn btn-gradient">Shorten URL</button>
                    </div>
                </div>
            </form>
            <div id="dashResult" class="mt-3 text-success fw-bold"></div>
        </div>

        <script>
        function addGeoField() {
            const html = `<div class="input-group mb-2">
                            <input type="text" name="geo_country[]" class="form-control bg-dark text-white border-secondary" placeholder="GB">
                            <input type="url" name="geo_url[]" class="form-control bg-dark text-white border-secondary w-50" placeholder="https://example.com/gb">
                          </div>`;
            document.getElementById('geoFields').insertAdjacentHTML('beforeend', html);
        }

        function generateAI(type) {
            const urlInput = document.querySelector('input[name="long_url"]').value;
            if(!urlInput) {
                alert("Please enter a long URL first to use AI generation.");
                return;
            }

            const btn = document.querySelector('.ai-btn');
            btn.innerHTML = 'Generating...';
            btn.disabled = true;

            const formData = new FormData();
            formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
            formData.append('type', type);
            formData.append('url', urlInput);

            fetch('/api/v1/ai-generate', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    document.getElementById('linkTitle').value = data.result;
                } else {
                    alert(data.error);
                }
            })
            .catch(err => console.error(err))
            .finally(() => {
                btn.innerHTML = '<i class="bi bi-magic"></i> AI Optimize Title';
                btn.disabled = false;
            });
        }
        </script>

        <div class="glass-card p-4">
            <h4>Recent Links</h4>
            <div class="table-responsive">
                <table class="table table-dark table-hover text-white align-middle">
                    <thead>
                        <tr>
                            <th>Alias</th>
                            <th>Original URL</th>
                            <th>Clicks</th>
                            <th>Monetized</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody id="linksTableBody">
                        <?php foreach($links as $link): ?>
                        <tr>
                            <td><a href="/<?= htmlspecialchars($link['alias']) ?>" target="_blank" class="text-info fw-bold"><?= htmlspecialchars($link['alias']) ?></a></td>
                            <td class="text-truncate" style="max-width: 200px;"><?= htmlspecialchars($link['long_url']) ?></td>
                            <td><a href="/analytics/<?= htmlspecialchars($link['alias']) ?>" class="badge bg-primary text-decoration-none"><?= $link['total_clicks'] ?> Clicks</a></td>
                            <td><?= $link['is_monetized'] ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>' ?></td>
                            <td><?= date('M d, Y', strtotime($link['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($links)): ?>
                            <tr><td colspan="5" class="text-center">No links created yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('dashboardShorten').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch('/api/v1/shorten', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        const resDiv = document.getElementById('dashResult');
        if(data.error) {
            resDiv.className = 'mt-3 text-danger fw-bold';
            resDiv.innerText = data.error;
        } else {
            resDiv.className = 'mt-3 text-success fw-bold';
            resDiv.innerHTML = `Success! Short URL: <a href="${data.short_url}" target="_blank">${data.short_url}</a>`;
            setTimeout(() => window.location.reload(), 1500);
        }
    });
});
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/main.php';
?>

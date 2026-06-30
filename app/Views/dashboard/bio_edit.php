<?php ob_start(); ?>
<div class="row">
    <div class="col-md-3">
        <div class="list-group glass-card">
            <a href="/dashboard" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">Dashboard</a>
            <a href="/bio-pages" class="list-group-item list-group-item-action active bg-primary border-0">Bio Pages</a>
            <a href="/qr-codes" class="list-group-item list-group-item-action bg-transparent text-white border-secondary">QR Codes</a>
        </div>
    </div>

    <div class="col-md-9">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="m-0">Edit Bio Page: <?= htmlspecialchars($page['title']) ?></h4>
                <a href="/bio-pages" class="btn btn-sm btn-outline-light">&larr; Back</a>
            </div>

            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success">Bio page updated successfully! <a href="/<?= htmlspecialchars($page['alias']) ?>" target="_blank" class="alert-link">View Page</a></div>
            <?php endif; ?>

            <form action="/bio-pages/edit/<?= htmlspecialchars($page['alias']) ?>" method="POST">
                <?= \Core\Security::csrfField() ?>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Page Title</label>
                        <input type="text" name="title" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($page['title']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Profile Image URL</label>
                        <input type="url" name="profile_image" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($content['profile_image'] ?? '') ?>" placeholder="https://...">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Description (Bio)</label>
                    <textarea name="description" class="form-control bg-dark text-white border-secondary" rows="3"><?= htmlspecialchars($content['description'] ?? '') ?></textarea>
                </div>

                <h5 class="mb-3">Links</h5>
                <div id="linksContainer">
                    <?php if(!empty($content['links'])): ?>
                        <?php foreach($content['links'] as $i => $link): ?>
                        <div class="link-item row g-2 mb-3 align-items-center border border-secondary rounded p-2 bg-dark">
                            <div class="col-md-4">
                                <input type="text" name="link_title[]" class="form-control bg-dark text-white border-secondary" placeholder="Link Title" value="<?= htmlspecialchars($link['title'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-5">
                                <input type="url" name="link_url[]" class="form-control bg-dark text-white border-secondary" placeholder="https://..." value="<?= htmlspecialchars($link['url'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="link_icon[]" class="form-control bg-dark text-white border-secondary" placeholder="Icon (e.g. globe)" value="<?= htmlspecialchars($link['icon'] ?? 'link') ?>">
                            </div>
                            <div class="col-md-1 text-center">
                                <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="this.closest('.link-item').remove()"><i class="bi bi-trash"></i> X</button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <button type="button" class="btn btn-sm btn-outline-info mb-4" onclick="addLinkField()">+ Add New Link</button>

                <hr class="border-secondary">
                <button type="submit" class="btn btn-gradient px-5 py-2">Save Changes</button>
            </form>
        </div>

        <script>
        function addLinkField() {
            const html = `<div class="link-item row g-2 mb-3 align-items-center border border-secondary rounded p-2 bg-dark">
                            <div class="col-md-4">
                                <input type="text" name="link_title[]" class="form-control bg-dark text-white border-secondary" placeholder="Link Title" required>
                            </div>
                            <div class="col-md-5">
                                <input type="url" name="link_url[]" class="form-control bg-dark text-white border-secondary" placeholder="https://..." required>
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="link_icon[]" class="form-control bg-dark text-white border-secondary" placeholder="Icon (e.g. globe)" value="link">
                            </div>
                            <div class="col-md-1 text-center">
                                <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="this.closest('.link-item').remove()"><i class="bi bi-trash"></i> X</button>
                            </div>
                          </div>`;
            document.getElementById('linksContainer').insertAdjacentHTML('beforeend', html);
        }
        </script>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/main.php';
?>

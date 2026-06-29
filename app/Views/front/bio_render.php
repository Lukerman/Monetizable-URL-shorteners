<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #1e1e2f 0%, #12121c 100%);
            color: #fff;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            min-height: 100vh;
        }
        .bio-container {
            max-width: 480px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }
        .link-btn {
            display: block;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 15px 20px;
            border-radius: 30px;
            color: #fff;
            text-decoration: none;
            margin-bottom: 15px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            font-weight: 500;
        }
        .link-btn:hover {
            background: rgba(255,255,255,0.15);
            transform: translateY(-2px);
            color: #fff;
        }
    </style>
</head>
<body>

<div class="bio-container text-center">
    <img src="<?= htmlspecialchars($content['profile_image'] ?? 'https://via.placeholder.com/150') ?>" alt="Profile" class="profile-img shadow">

    <h2 class="fw-bold mb-2"><?= htmlspecialchars($page['title']) ?></h2>
    <p class="text-muted mb-4"><?= htmlspecialchars($content['description'] ?? '') ?></p>

    <div class="links-wrapper mt-4">
        <?php if(!empty($content['links'])): ?>
            <?php foreach($content['links'] as $link): ?>
                <a href="<?= htmlspecialchars($link['url']) ?>" target="_blank" class="link-btn shadow-sm">
                    <?php if(!empty($link['icon'])): ?>
                        <i class="bi bi-<?= htmlspecialchars($link['icon']) ?> me-2"></i>
                    <?php endif; ?>
                    <?= htmlspecialchars($link['title']) ?>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="mt-5 text-muted small">
        Powered by <a href="/" class="text-muted fw-bold text-decoration-none">LinkSphere Pro</a>
    </div>
</div>

</body>
</html>

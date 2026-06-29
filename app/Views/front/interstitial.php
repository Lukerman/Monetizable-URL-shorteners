<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting...</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #121212; color: #fff; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .ad-container { border: 1px solid rgba(255,255,255,0.1); padding: 20px; background: #1e1e1e; min-height: 250px; display:flex; align-items:center; justify-content:center; }
    </style>
</head>
<body>

<div class="container text-center">
    <h2>Please wait...</h2>
    <p>You will be redirected in <span id="timer" class="fw-bold fs-3 text-primary">5</span> seconds.</p>

    <div class="ad-container my-4">
        <?= $ad_js ?? '<!-- Ad Space -->' ?>
    </div>

    <!-- Use destination_url instead of long_url for Geo Targeting compat -->
    <a href="<?= htmlspecialchars($destination_url ?? $link['long_url']) ?>" id="skipBtn" class="btn btn-outline-light disabled">Skip Ad</a>
</div>

<script>
    let timeLeft = 5;
    const timerEl = document.getElementById('timer');
    const skipBtn = document.getElementById('skipBtn');

    const countdown = setInterval(() => {
        timeLeft--;
        timerEl.innerText = timeLeft;
        if(timeLeft <= 0) {
            clearInterval(countdown);
            skipBtn.classList.remove('disabled');
            skipBtn.classList.add('btn-primary');
            skipBtn.classList.remove('btn-outline-light');
            skipBtn.innerText = "Continue";
            window.location.href = skipBtn.href;
        }
    }, 1000);
</script>
</body>
</html>

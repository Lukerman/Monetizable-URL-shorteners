<?php
session_start();

// Block access if already installed
if (file_exists(__DIR__ . '/../config/database.php')) {
    die("LinkSphere Pro is already installed. Please delete public/install.php or config/database.php to reinstall.");
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = $_POST['host'] ?? '127.0.0.1';
    $dbname = $_POST['dbname'] ?? '';
    $user = $_POST['user'] ?? '';
    $password = $_POST['password'] ?? '';

    $admin_user = $_POST['admin_user'] ?? 'admin';
    $admin_email = $_POST['admin_email'] ?? 'admin@localhost.com';
    $admin_pass = $_POST['admin_pass'] ?? '';

    try {
        $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);

        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
        $pdo->exec("USE `$dbname`");

        // Read schema file
        $schema = file_get_contents(__DIR__ . '/../schema.sql');
        if ($schema) {
            $pdo->exec($schema);
        }

        // Insert Admin
        $hashed_pass = password_hash($admin_pass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'superadmin')");
        $stmt->execute([$admin_user, $admin_email, $hashed_pass]);

        // Write Config File securely
        $host_safe = addslashes($host);
        $dbname_safe = addslashes($dbname);
        $user_safe = addslashes($user);
        $password_safe = addslashes($password);

        $config_content = "<?php\nreturn [\n    'host' => '{$host_safe}',\n    'dbname' => '{$dbname_safe}',\n    'user' => '{$user_safe}',\n    'password' => '{$password_safe}',\n    'charset' => 'utf8mb4'\n];\n";
        file_put_contents(__DIR__ . '/../config/database.php', $config_content);

        $success = "Installation successful! Please delete this file for security.";

    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>LinkSphere Pro - Installer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #121212; color: #fff; }
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">

<div class="container" style="max-width: 600px;">
    <div class="card glass-card p-4">
        <h2 class="text-center mb-4">LinkSphere Pro Installer</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <div class="text-center"><a href="/" class="btn btn-primary">Go to Home</a></div>
        <?php else: ?>
            <form method="POST">
                <h4>Database Configuration</h4>
                <div class="mb-3">
                    <label>Database Host</label>
                    <input type="text" name="host" class="form-control" value="127.0.0.1" required>
                </div>
                <div class="mb-3">
                    <label>Database Name</label>
                    <input type="text" name="dbname" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Database User</label>
                    <input type="text" name="user" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Database Password</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <h4 class="mt-4">Super Admin Account</h4>
                <div class="mb-3">
                    <label>Admin Username</label>
                    <input type="text" name="admin_user" class="form-control" value="admin" required>
                </div>
                <div class="mb-3">
                    <label>Admin Email</label>
                    <input type="email" name="admin_email" class="form-control" value="admin@localhost" required>
                </div>
                <div class="mb-3">
                    <label>Admin Password</label>
                    <input type="password" name="admin_pass" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 mt-3">Install LinkSphere Pro</button>
            </form>
        <?php endif; ?>
    </div>
</div>

</body>
</html>

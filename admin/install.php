<?php
// Simple installation script
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbHost = trim($_POST['db_host']);
    $dbName = trim($_POST['db_name']);
    $dbUser = trim($_POST['db_user']);
    $dbPass = $_POST['db_pass'];
    $adminUsername = trim($_POST['admin_username']);
    $adminEmail = trim($_POST['admin_email']);
    $adminPassword = $_POST['admin_password'];
    $adminName = trim($_POST['admin_name']);

    try {
        // Test database connection
        $pdo = new PDO("mysql:host=$dbHost;charset=utf8mb4", $dbUser, $dbPass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Create database
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$dbName`");

        // Create tables
        $sql = file_get_contents(__DIR__ . '/config/setup.sql');
        $pdo->exec($sql);

        // Update config file
        $configContent = "<?php\n";
        $configContent .= "define('DB_HOST', '$dbHost');\n";
        $configContent .= "define('DB_NAME', '$dbName');\n";
        $configContent .= "define('DB_USER', '$dbUser');\n";
        $configContent .= "define('DB_PASS', '$dbPass');\n\n";
        $configContent .= file_get_contents(__DIR__ . '/config/database.php');
        $configContent = str_replace('<?php', '', $configContent);
        
        file_put_contents(__DIR__ . '/config/database.php', "<?php\n" . $configContent);

        // Create admin user
        $hashedPassword = password_hash($adminPassword, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO admins (username, email, password, full_name, role) VALUES (?, ?, ?, ?, 'admin') ON DUPLICATE KEY UPDATE password = VALUES(password)");
        $stmt->execute([$adminUsername, $adminEmail, $hashedPassword, $adminName]);

        $success = 'Installation completed successfully! You can now <a href="login.php">login</a> to the admin panel.';
        
        // Create .htaccess for security
        $htaccessContent = "# Deny access to sensitive files\n";
        $htaccessContent .= "<Files ~ \"\\.(sql|log|ini)$\">\n";
        $htaccessContent .= "    Order allow,deny\n";
        $htaccessContent .= "    Deny from all\n";
        $htaccessContent .= "</Files>\n\n";
        $htaccessContent .= "# Deny access to config directory\n";
        $htaccessContent .= "RedirectMatch 403 ^/admin/config/.*$\n";
        
        file_put_contents(__DIR__ . '/.htaccess', $htaccessContent);

    } catch (Exception $e) {
        $error = 'Installation failed: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install TechNest CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; padding: 2rem 0; }
        .install-card { max-width: 600px; margin: 0 auto; }
    </style>
</head>
<body>
    <div class="container">
        <div class="install-card">
            <div class="card">
                <div class="card-header bg-primary text-white text-center">
                    <h3><i class="fas fa-cog"></i> TechNest CMS Installation</h3>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php else: ?>
                    
                    <form method="POST">
                        <h5>Database Configuration</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="db_host" class="form-label">Database Host</label>
                                    <input type="text" class="form-control" id="db_host" name="db_host" value="localhost" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="db_name" class="form-label">Database Name</label>
                                    <input type="text" class="form-control" id="db_name" name="db_name" value="technest_cms" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="db_user" class="form-label">Database Username</label>
                                    <input type="text" class="form-control" id="db_user" name="db_user" value="root" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="db_pass" class="form-label">Database Password</label>
                                    <input type="password" class="form-control" id="db_pass" name="db_pass">
                                </div>
                            </div>
                        </div>

                        <hr>

                        <h5>Admin Account</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="admin_username" class="form-label">Admin Username</label>
                                    <input type="text" class="form-control" id="admin_username" name="admin_username" value="admin" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="admin_email" class="form-label">Admin Email</label>
                                    <input type="email" class="form-control" id="admin_email" name="admin_email" value="admin@technest.com" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="admin_name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="admin_name" name="admin_name" value="Administrator" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="admin_password" class="form-label">Admin Password</label>
                                    <input type="password" class="form-control" id="admin_password" name="admin_password" required>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-rocket"></i> Install CMS
                        </button>
                    </form>
                    
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

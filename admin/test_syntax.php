<?php
// PHP Syntax Validation Script for TechNest CMS
echo "=== TechNest CMS Syntax Validation ===\n\n";

$adminDir = __DIR__;
$phpFiles = [
    'config/database.php',
    'includes/db.php', 
    'includes/auth.php',
    'includes/security.php',
    'includes/header.php',
    'includes/footer.php',
    'login.php',
    'logout.php',
    'index.php',
    'services.php',
    'testimonials.php',
    'content.php',
    'contacts.php',
    'users.php',
    'install.php',
    'api/services.php',
    'api/testimonials.php',
    'api/content.php',
    'api/contact.php'
];

$errors = 0;
$total = 0;

foreach ($phpFiles as $file) {
    $fullPath = $adminDir . DIRECTORY_SEPARATOR . $file;
    $total++;
    
    if (!file_exists($fullPath)) {
        echo "❌ MISSING: $file\n";
        $errors++;
        continue;
    }
    
    // Check PHP syntax
    $output = [];
    $returnCode = 0;
    exec("php -l \"$fullPath\" 2>&1", $output, $returnCode);
    
    if ($returnCode === 0) {
        echo "✅ VALID: $file\n";
    } else {
        echo "❌ SYNTAX ERROR: $file\n";
        echo "   " . implode("\n   ", $output) . "\n";
        $errors++;
    }
}

echo "\n=== SUMMARY ===\n";
echo "Total files checked: $total\n";
echo "Valid files: " . ($total - $errors) . "\n";
echo "Files with errors: $errors\n";

if ($errors === 0) {
    echo "\n🎉 All PHP files have valid syntax!\n";
    echo "\nNext steps:\n";
    echo "1. Install PHP and MySQL (XAMPP recommended)\n";
    echo "2. Place this project in web server directory\n";
    echo "3. Navigate to /admin/install.php to setup\n";
    echo "4. Login at /admin/login.php\n";
} else {
    echo "\n⚠️  Some files have issues that need to be fixed.\n";
}

echo "\n=== REQUIREMENTS CHECK ===\n";
echo "PHP Version: " . PHP_VERSION . "\n";
echo "Required Extensions:\n";

$requiredExtensions = ['pdo', 'pdo_mysql', 'json', 'session', 'mbstring'];
foreach ($requiredExtensions as $ext) {
    $loaded = extension_loaded($ext);
    echo ($loaded ? "✅" : "❌") . " $ext: " . ($loaded ? "Loaded" : "Missing") . "\n";
}
?>

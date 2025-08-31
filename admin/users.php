<?php
$pageTitle = 'Admin Users';
require_once 'includes/header.php';

// Check admin permission
if (!$auth->hasPermission('admin')) {
    header('Location: index.php');
    exit;
}

$db = Database::getInstance();
$message = '';
$action = $_GET['action'] ?? 'list';
$userId = $_GET['id'] ?? null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$auth->validateCSRFToken($_POST['csrf_token'])) {
        $message = '<div class="alert alert-danger">Invalid security token. Please try again.</div>';
    } else {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $fullName = trim($_POST['full_name']);
        $role = $_POST['role'];
        $password = $_POST['password'] ?? '';

        if ($action === 'add') {
            if (empty($password)) {
                $message = '<div class="alert alert-danger">Password is required for new users.</div>';
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                try {
                    $db->insert(
                        "INSERT INTO admins (username, email, password, full_name, role) VALUES (?, ?, ?, ?, ?)",
                        [$username, $email, $hashedPassword, $fullName, $role]
                    );
                    $message = '<div class="alert alert-success">User added successfully!</div>';
                } catch (Exception $e) {
                    $message = '<div class="alert alert-danger">Error: Username or email already exists.</div>';
                }
            }
        } elseif ($action === 'edit' && $userId && $userId != $currentUser['id']) {
            $updateData = [$username, $email, $fullName, $role, $userId];
            $updateSql = "UPDATE admins SET username = ?, email = ?, full_name = ?, role = ? WHERE id = ?";
            
            if (!empty($password)) {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $updateSql = "UPDATE admins SET username = ?, email = ?, full_name = ?, role = ?, password = ? WHERE id = ?";
                $updateData = [$username, $email, $fullName, $role, $hashedPassword, $userId];
            }
            
            try {
                $db->execute($updateSql, $updateData);
                $message = '<div class="alert alert-success">User updated successfully!</div>';
            } catch (Exception $e) {
                $message = '<div class="alert alert-danger">Error: Username or email already exists.</div>';
            }
        }
        $action = 'list';
    }
}

// Handle delete
if ($action === 'delete' && $userId && $userId != $currentUser['id']) {
    $db->execute("DELETE FROM admins WHERE id = ?", [$userId]);
    $message = '<div class="alert alert-success">User deleted successfully!</div>';
    $action = 'list';
}

// Get user for editing
$user = null;
if ($action === 'edit' && $userId) {
    $user = $db->fetch("SELECT * FROM admins WHERE id = ?", [$userId]);
    if (!$user) {
        $message = '<div class="alert alert-danger">User not found!</div>';
        $action = 'list';
    }
}

// Get all users for listing
$users = $db->fetchAll("SELECT * FROM admins ORDER BY created_at DESC");
?>

<?php echo $message; ?>

<?php if ($action === 'list'): ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Admin Users</h3>
    <a href="?action=add" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New User
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Full Name</th>
                        <th>Role</th>
                        <th>Last Login</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $user['role'] === 'admin' ? 'danger' : 'primary'; ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </td>
                        <td><?php echo $user['last_login'] ? date('M j, Y H:i', strtotime($user['last_login'])) : 'Never'; ?></td>
                        <td>
                            <?php if ($user['id'] != $currentUser['id']): ?>
                            <a href="?action=edit&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="?action=delete&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete">
                                <i class="fas fa-trash"></i>
                            </a>
                            <?php else: ?>
                            <span class="text-muted">Current User</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php else: ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><?php echo $action === 'add' ? 'Add New User' : 'Edit User'; ?></h3>
    <a href="users.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to List
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $auth->generateCSRFToken(); ?>">
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username *</label>
                        <input type="text" class="form-control" id="username" name="username" 
                               value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name *</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" 
                               value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-control" id="role" name="role">
                            <option value="editor" <?php echo ($user['role'] ?? 'editor') === 'editor' ? 'selected' : ''; ?>>Editor</option>
                            <option value="admin" <?php echo ($user['role'] ?? '') === 'admin' ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password <?php echo $action === 'edit' ? '(leave blank to keep current)' : '*'; ?></label>
                <input type="password" class="form-control" id="password" name="password" 
                       <?php echo $action === 'add' ? 'required' : ''; ?>>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> <?php echo $action === 'add' ? 'Add User' : 'Update User'; ?>
            </button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>

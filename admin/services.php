<?php
$pageTitle = 'Services Management';
require_once 'includes/header.php';

$db = Database::getInstance();
$message = '';
$action = $_GET['action'] ?? 'list';
$serviceId = $_GET['id'] ?? null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$auth->validateCSRFToken($_POST['csrf_token'])) {
        $message = '<div class="alert alert-danger">Invalid security token. Please try again.</div>';
    } else {
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $icon = trim($_POST['icon']);
        $price = floatval($_POST['price']);
        $features = explode("\n", trim($_POST['features']));
        $features = array_map('trim', array_filter($features));
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $sortOrder = intval($_POST['sort_order']);

        if ($action === 'add') {
            $db->insert(
                "INSERT INTO services (title, description, icon, price, features, is_active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)",
                [$title, $description, $icon, $price, json_encode($features), $isActive, $sortOrder]
            );
            $message = '<div class="alert alert-success">Service added successfully!</div>';
        } elseif ($action === 'edit' && $serviceId) {
            $db->execute(
                "UPDATE services SET title = ?, description = ?, icon = ?, price = ?, features = ?, is_active = ?, sort_order = ? WHERE id = ?",
                [$title, $description, $icon, $price, json_encode($features), $isActive, $sortOrder, $serviceId]
            );
            $message = '<div class="alert alert-success">Service updated successfully!</div>';
        }
        $action = 'list';
    }
}

// Handle delete
if ($action === 'delete' && $serviceId) {
    $db->execute("DELETE FROM services WHERE id = ?", [$serviceId]);
    $message = '<div class="alert alert-success">Service deleted successfully!</div>';
    $action = 'list';
}

// Get service for editing
$service = null;
if ($action === 'edit' && $serviceId) {
    $service = $db->fetch("SELECT * FROM services WHERE id = ?", [$serviceId]);
    if (!$service) {
        $message = '<div class="alert alert-danger">Service not found!</div>';
        $action = 'list';
    }
}

// Get all services for listing
$services = $db->fetchAll("SELECT * FROM services ORDER BY sort_order, created_at DESC");
?>

<?php echo $message; ?>

<?php if ($action === 'list'): ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Services</h3>
    <a href="?action=add" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Service
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Sort Order</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $svc): ?>
                    <tr>
                        <td>
                            <i class="<?php echo htmlspecialchars($svc['icon']); ?>"></i>
                            <?php echo htmlspecialchars($svc['title']); ?>
                        </td>
                        <td>₹<?php echo number_format($svc['price'], 2); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $svc['is_active'] ? 'success' : 'secondary'; ?>">
                                <?php echo $svc['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                        </td>
                        <td><?php echo $svc['sort_order']; ?></td>
                        <td>
                            <a href="?action=edit&id=<?php echo $svc['id']; ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="?action=delete&id=<?php echo $svc['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete">
                                <i class="fas fa-trash"></i>
                            </a>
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
    <h3><?php echo $action === 'add' ? 'Add New Service' : 'Edit Service'; ?></h3>
    <a href="services.php" class="btn btn-secondary">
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
                        <label for="title" class="form-label">Service Title *</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="<?php echo htmlspecialchars($service['title'] ?? ''); ?>" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="icon" class="form-label">Icon Class</label>
                        <input type="text" class="form-control" id="icon" name="icon" 
                               value="<?php echo htmlspecialchars($service['icon'] ?? 'fas fa-cog'); ?>" 
                               placeholder="fas fa-cog">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="price" class="form-label">Price (₹)</label>
                        <input type="number" step="0.01" class="form-control" id="price" name="price" 
                               value="<?php echo $service['price'] ?? '0'; ?>">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($service['description'] ?? ''); ?></textarea>
            </div>

            <div class="mb-3">
                <label for="features" class="form-label">Features (one per line)</label>
                <textarea class="form-control" id="features" name="features" rows="5"><?php 
                    if ($service && $service['features']) {
                        $features = json_decode($service['features'], true);
                        echo htmlspecialchars(implode("\n", $features));
                    }
                ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="sort_order" class="form-label">Sort Order</label>
                        <input type="number" class="form-control" id="sort_order" name="sort_order" 
                               value="<?php echo $service['sort_order'] ?? '0'; ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" 
                                   <?php echo ($service['is_active'] ?? 1) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_active">
                                Active
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> <?php echo $action === 'add' ? 'Add Service' : 'Update Service'; ?>
            </button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>

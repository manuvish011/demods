<?php
$pageTitle = 'Testimonials Management';
require_once 'includes/header.php';

$db = Database::getInstance();
$message = '';
$action = $_GET['action'] ?? 'list';
$testimonialId = $_GET['id'] ?? null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$auth->validateCSRFToken($_POST['csrf_token'])) {
        $message = '<div class="alert alert-danger">Invalid security token. Please try again.</div>';
    } else {
        $clientName = trim($_POST['client_name']);
        $clientCompany = trim($_POST['client_company']);
        $content = trim($_POST['content']);
        $rating = intval($_POST['rating']);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $sortOrder = intval($_POST['sort_order']);

        if ($action === 'add') {
            $db->insert(
                "INSERT INTO testimonials (client_name, client_company, content, rating, is_active, sort_order) VALUES (?, ?, ?, ?, ?, ?)",
                [$clientName, $clientCompany, $content, $rating, $isActive, $sortOrder]
            );
            $message = '<div class="alert alert-success">Testimonial added successfully!</div>';
        } elseif ($action === 'edit' && $testimonialId) {
            $db->execute(
                "UPDATE testimonials SET client_name = ?, client_company = ?, content = ?, rating = ?, is_active = ?, sort_order = ? WHERE id = ?",
                [$clientName, $clientCompany, $content, $rating, $isActive, $sortOrder, $testimonialId]
            );
            $message = '<div class="alert alert-success">Testimonial updated successfully!</div>';
        }
        $action = 'list';
    }
}

// Handle delete
if ($action === 'delete' && $testimonialId) {
    $db->execute("DELETE FROM testimonials WHERE id = ?", [$testimonialId]);
    $message = '<div class="alert alert-success">Testimonial deleted successfully!</div>';
    $action = 'list';
}

// Get testimonial for editing
$testimonial = null;
if ($action === 'edit' && $testimonialId) {
    $testimonial = $db->fetch("SELECT * FROM testimonials WHERE id = ?", [$testimonialId]);
    if (!$testimonial) {
        $message = '<div class="alert alert-danger">Testimonial not found!</div>';
        $action = 'list';
    }
}

// Get all testimonials for listing
$testimonials = $db->fetchAll("SELECT * FROM testimonials ORDER BY sort_order, created_at DESC");
?>

<?php echo $message; ?>

<?php if ($action === 'list'): ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Testimonials</h3>
    <a href="?action=add" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Testimonial
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Company</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th>Sort Order</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($testimonials as $test): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($test['client_name']); ?></td>
                        <td><?php echo htmlspecialchars($test['client_company'] ?: '-'); ?></td>
                        <td>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star text-<?php echo $i <= $test['rating'] ? 'warning' : 'muted'; ?>"></i>
                            <?php endfor; ?>
                        </td>
                        <td>
                            <span class="badge bg-<?php echo $test['is_active'] ? 'success' : 'secondary'; ?>">
                                <?php echo $test['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                        </td>
                        <td><?php echo $test['sort_order']; ?></td>
                        <td>
                            <a href="?action=edit&id=<?php echo $test['id']; ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="?action=delete&id=<?php echo $test['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete">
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
    <h3><?php echo $action === 'add' ? 'Add New Testimonial' : 'Edit Testimonial'; ?></h3>
    <a href="testimonials.php" class="btn btn-secondary">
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
                        <label for="client_name" class="form-label">Client Name *</label>
                        <input type="text" class="form-control" id="client_name" name="client_name" 
                               value="<?php echo htmlspecialchars($testimonial['client_name'] ?? ''); ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="client_company" class="form-label">Company (Optional)</label>
                        <input type="text" class="form-control" id="client_company" name="client_company" 
                               value="<?php echo htmlspecialchars($testimonial['client_company'] ?? ''); ?>">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="content" class="form-label">Testimonial Content *</label>
                <textarea class="form-control" id="content" name="content" rows="4" required><?php echo htmlspecialchars($testimonial['content'] ?? ''); ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="rating" class="form-label">Rating</label>
                        <select class="form-control" id="rating" name="rating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <option value="<?php echo $i; ?>" <?php echo ($testimonial['rating'] ?? 5) == $i ? 'selected' : ''; ?>>
                                    <?php echo $i; ?> Star<?php echo $i > 1 ? 's' : ''; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="sort_order" class="form-label">Sort Order</label>
                        <input type="number" class="form-control" id="sort_order" name="sort_order" 
                               value="<?php echo $testimonial['sort_order'] ?? '0'; ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <div class="form-check mt-4">
                            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" 
                                   <?php echo ($testimonial['is_active'] ?? 1) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_active">
                                Active
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> <?php echo $action === 'add' ? 'Add Testimonial' : 'Update Testimonial'; ?>
            </button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>

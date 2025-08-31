<?php
$pageTitle = 'Contact Submissions';
require_once 'includes/header.php';

$db = Database::getInstance();
$message = '';
$action = $_GET['action'] ?? 'list';
$contactId = $_GET['id'] ?? null;

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update_status') {
    if (!$auth->validateCSRFToken($_POST['csrf_token'])) {
        $message = '<div class="alert alert-danger">Invalid security token. Please try again.</div>';
    } else {
        $status = $_POST['status'];
        $db->execute("UPDATE contact_submissions SET status = ? WHERE id = ?", [$status, $contactId]);
        $message = '<div class="alert alert-success">Status updated successfully!</div>';
    }
    $action = 'list';
}

// Handle delete
if ($action === 'delete' && $contactId) {
    $db->execute("DELETE FROM contact_submissions WHERE id = ?", [$contactId]);
    $message = '<div class="alert alert-success">Contact submission deleted successfully!</div>';
    $action = 'list';
}

// Get contact for viewing
$contact = null;
if ($action === 'view' && $contactId) {
    $contact = $db->fetch("SELECT * FROM contact_submissions WHERE id = ?", [$contactId]);
    if (!$contact) {
        $message = '<div class="alert alert-danger">Contact submission not found!</div>';
        $action = 'list';
    } else {
        // Mark as read if it's new
        if ($contact['status'] === 'new') {
            $db->execute("UPDATE contact_submissions SET status = 'read' WHERE id = ?", [$contactId]);
        }
    }
}

// Get all contacts for listing
$filterStatus = $_GET['filter'] ?? '';
$whereClause = '';
$params = [];

if ($filterStatus && in_array($filterStatus, ['new', 'read', 'replied', 'archived'])) {
    $whereClause = 'WHERE status = ?';
    $params[] = $filterStatus;
}

$contacts = $db->fetchAll(
    "SELECT * FROM contact_submissions $whereClause ORDER BY created_at DESC",
    $params
);
?>

<?php echo $message; ?>

<?php if ($action === 'list'): ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Contact Submissions</h3>
    <div class="btn-group">
        <a href="?" class="btn btn-outline-secondary <?php echo !$filterStatus ? 'active' : ''; ?>">All</a>
        <a href="?filter=new" class="btn btn-outline-warning <?php echo $filterStatus === 'new' ? 'active' : ''; ?>">New</a>
        <a href="?filter=read" class="btn btn-outline-info <?php echo $filterStatus === 'read' ? 'active' : ''; ?>">Read</a>
        <a href="?filter=replied" class="btn btn-outline-success <?php echo $filterStatus === 'replied' ? 'active' : ''; ?>">Replied</a>
        <a href="?filter=archived" class="btn btn-outline-secondary <?php echo $filterStatus === 'archived' ? 'active' : ''; ?>">Archived</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($contacts as $contact): ?>
                    <tr class="<?php echo $contact['status'] === 'new' ? 'table-warning' : ''; ?>">
                        <td><?php echo htmlspecialchars($contact['name']); ?></td>
                        <td><?php echo htmlspecialchars($contact['email']); ?></td>
                        <td><?php echo htmlspecialchars($contact['subject'] ?: 'No subject'); ?></td>
                        <td>
                            <span class="badge bg-<?php 
                                echo match($contact['status']) {
                                    'new' => 'warning',
                                    'read' => 'info', 
                                    'replied' => 'success',
                                    'archived' => 'secondary',
                                    default => 'secondary'
                                };
                            ?>">
                                <?php echo ucfirst($contact['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M j, Y H:i', strtotime($contact['created_at'])); ?></td>
                        <td>
                            <a href="?action=view&id=<?php echo $contact['id']; ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="?action=delete&id=<?php echo $contact['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete">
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
    <h3>View Contact Submission</h3>
    <a href="contacts.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to List
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5>Contact Details</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Name:</strong> <?php echo htmlspecialchars($contact['name']); ?></p>
                <p><strong>Email:</strong> <a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>"><?php echo htmlspecialchars($contact['email']); ?></a></p>
                <?php if ($contact['phone']): ?>
                <p><strong>Phone:</strong> <a href="tel:<?php echo htmlspecialchars($contact['phone']); ?>"><?php echo htmlspecialchars($contact['phone']); ?></a></p>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <p><strong>Subject:</strong> <?php echo htmlspecialchars($contact['subject'] ?: 'No subject'); ?></p>
                <p><strong>Date:</strong> <?php echo date('M j, Y H:i:s', strtotime($contact['created_at'])); ?></p>
                <p><strong>Status:</strong> 
                    <span class="badge bg-<?php 
                        echo match($contact['status']) {
                            'new' => 'warning',
                            'read' => 'info', 
                            'replied' => 'success',
                            'archived' => 'secondary',
                            default => 'secondary'
                        };
                    ?>">
                        <?php echo ucfirst($contact['status']); ?>
                    </span>
                </p>
            </div>
        </div>

        <hr>

        <div class="mb-3">
            <strong>Message:</strong>
            <div class="mt-2 p-3 border rounded bg-light">
                <?php echo nl2br(htmlspecialchars($contact['message'])); ?>
            </div>
        </div>

        <hr>

        <form method="POST" action="?action=update_status&id=<?php echo $contact['id']; ?>" class="d-inline">
            <input type="hidden" name="csrf_token" value="<?php echo $auth->generateCSRFToken(); ?>">
            <div class="d-flex align-items-center gap-2">
                <label for="status" class="form-label mb-0">Update Status:</label>
                <select name="status" id="status" class="form-select" style="width: auto;">
                    <option value="new" <?php echo $contact['status'] === 'new' ? 'selected' : ''; ?>>New</option>
                    <option value="read" <?php echo $contact['status'] === 'read' ? 'selected' : ''; ?>>Read</option>
                    <option value="replied" <?php echo $contact['status'] === 'replied' ? 'selected' : ''; ?>>Replied</option>
                    <option value="archived" <?php echo $contact['status'] === 'archived' ? 'selected' : ''; ?>>Archived</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Update</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>

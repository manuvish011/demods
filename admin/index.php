<?php
$pageTitle = 'Dashboard';
require_once 'includes/header.php';

$db = Database::getInstance();

// Get statistics
$stats = [
    'services' => $db->fetch("SELECT COUNT(*) as count FROM services WHERE is_active = 1")['count'],
    'testimonials' => $db->fetch("SELECT COUNT(*) as count FROM testimonials WHERE is_active = 1")['count'],
    'contacts' => $db->fetch("SELECT COUNT(*) as count FROM contact_submissions WHERE status = 'new'")['count'],
    'total_contacts' => $db->fetch("SELECT COUNT(*) as count FROM contact_submissions")['count']
];

// Get recent contact submissions
$recentContacts = $db->fetchAll(
    "SELECT name, email, subject, created_at FROM contact_submissions ORDER BY created_at DESC LIMIT 5"
);
?>

<div class="row">
    <!-- Statistics Cards -->
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title"><?php echo $stats['services']; ?></h4>
                        <p class="card-text">Active Services</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-cogs fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title"><?php echo $stats['testimonials']; ?></h4>
                        <p class="card-text">Testimonials</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-star fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title"><?php echo $stats['contacts']; ?></h4>
                        <p class="card-text">New Messages</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-envelope fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title"><?php echo $stats['total_contacts']; ?></h4>
                        <p class="card-text">Total Contacts</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Activities -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-clock"></i> Recent Contact Submissions</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recentContacts)): ?>
                    <p class="text-muted">No recent contact submissions.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Subject</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentContacts as $contact): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($contact['name']); ?></td>
                                    <td><?php echo htmlspecialchars($contact['email']); ?></td>
                                    <td><?php echo htmlspecialchars($contact['subject'] ?: 'No subject'); ?></td>
                                    <td><?php echo date('M j, Y H:i', strtotime($contact['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-end">
                        <a href="contacts.php" class="btn btn-primary btn-sm">View All Messages</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-bolt"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="services.php?action=add" class="btn btn-outline-primary">
                        <i class="fas fa-plus"></i> Add New Service
                    </a>
                    <a href="testimonials.php?action=add" class="btn btn-outline-success">
                        <i class="fas fa-star"></i> Add Testimonial
                    </a>
                    <a href="content.php" class="btn btn-outline-info">
                        <i class="fas fa-edit"></i> Edit Content
                    </a>
                    <a href="../index.html" target="_blank" class="btn btn-outline-secondary">
                        <i class="fas fa-external-link-alt"></i> Preview Website
                    </a>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5><i class="fas fa-info-circle"></i> System Info</h5>
            </div>
            <div class="card-body">
                <small class="text-muted">
                    <strong>PHP Version:</strong> <?php echo PHP_VERSION; ?><br>
                    <strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?><br>
                    <strong>Login Time:</strong> <?php echo date('M j, Y H:i'); ?>
                </small>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

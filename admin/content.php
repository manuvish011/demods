<?php
$pageTitle = 'Content Management';
require_once 'includes/header.php';

$db = Database::getInstance();
$message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$auth->validateCSRFToken($_POST['csrf_token'])) {
        $message = '<div class="alert alert-danger">Invalid security token. Please try again.</div>';
    } else {
        $section = $_POST['section'];
        $title = trim($_POST['title']);
        $content = trim($_POST['content']);
        $metaData = [];
        
        // Handle additional meta fields based on section
        if ($section === 'hero') {
            $metaData['subtitle'] = trim($_POST['subtitle'] ?? '');
            $metaData['button_text'] = trim($_POST['button_text'] ?? '');
        } elseif ($section === 'about') {
            $metaData['highlights'] = array_filter(array_map('trim', explode("\n", $_POST['highlights'] ?? '')));
        }

        // Check if content exists
        $existing = $db->fetch("SELECT id FROM site_content WHERE section = ?", [$section]);
        
        if ($existing) {
            $db->execute(
                "UPDATE site_content SET title = ?, content = ?, meta_data = ?, updated_at = CURRENT_TIMESTAMP WHERE section = ?",
                [$title, $content, json_encode($metaData), $section]
            );
        } else {
            $db->insert(
                "INSERT INTO site_content (section, title, content, meta_data, created_by) VALUES (?, ?, ?, ?, ?)",
                [$section, $title, $content, json_encode($metaData), $currentUser['id']]
            );
        }
        
        $message = '<div class="alert alert-success">Content updated successfully!</div>';
    }
}

// Get all content sections
$contentSections = [
    'hero' => 'Hero Section',
    'about' => 'About Section', 
    'services' => 'Services Section',
    'testimonials' => 'Testimonials Section',
    'contact' => 'Contact Section',
    'footer' => 'Footer Content'
];

$content = [];
foreach ($contentSections as $section => $label) {
    $content[$section] = $db->fetch("SELECT * FROM site_content WHERE section = ?", [$section]);
}
?>

<?php echo $message; ?>

<div class="row">
    <div class="col-md-12">
        <h3>Website Content Management</h3>
        <p class="text-muted">Edit the content that appears on your website sections.</p>
    </div>
</div>

<div class="accordion" id="contentAccordion">
    <?php foreach ($contentSections as $section => $label): ?>
    <div class="card">
        <div class="card-header" id="heading<?php echo ucfirst($section); ?>">
            <h2 class="mb-0">
                <button class="btn btn-link btn-block text-left" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#collapse<?php echo ucfirst($section); ?>" aria-expanded="true">
                    <i class="fas fa-edit"></i> <?php echo $label; ?>
                </button>
            </h2>
        </div>

        <div id="collapse<?php echo ucfirst($section); ?>" class="collapse <?php echo $section === 'hero' ? 'show' : ''; ?>" 
             data-bs-parent="#contentAccordion">
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $auth->generateCSRFToken(); ?>">
                    <input type="hidden" name="section" value="<?php echo $section; ?>">
                    
                    <div class="mb-3">
                        <label for="title_<?php echo $section; ?>" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title_<?php echo $section; ?>" name="title" 
                               value="<?php echo htmlspecialchars($content[$section]['title'] ?? ''); ?>">
                    </div>

                    <?php if ($section === 'hero'): ?>
                    <div class="mb-3">
                        <label for="subtitle" class="form-label">Subtitle</label>
                        <input type="text" class="form-control" id="subtitle" name="subtitle" 
                               value="<?php 
                                   $meta = $content[$section]['meta_data'] ? json_decode($content[$section]['meta_data'], true) : [];
                                   echo htmlspecialchars($meta['subtitle'] ?? '');
                               ?>">
                    </div>
                    <div class="mb-3">
                        <label for="button_text" class="form-label">Button Text</label>
                        <input type="text" class="form-control" id="button_text" name="button_text" 
                               value="<?php 
                                   $meta = $content[$section]['meta_data'] ? json_decode($content[$section]['meta_data'], true) : [];
                                   echo htmlspecialchars($meta['button_text'] ?? '');
                               ?>">
                    </div>
                    <?php elseif ($section === 'about'): ?>
                    <div class="mb-3">
                        <label for="highlights" class="form-label">Key Highlights (one per line)</label>
                        <textarea class="form-control" id="highlights" name="highlights" rows="4"><?php 
                            $meta = $content[$section]['meta_data'] ? json_decode($content[$section]['meta_data'], true) : [];
                            echo htmlspecialchars(implode("\n", $meta['highlights'] ?? []));
                        ?></textarea>
                    </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="content_<?php echo $section; ?>" class="form-label">Content</label>
                        <textarea class="form-control summernote" id="content_<?php echo $section; ?>" name="content"><?php echo htmlspecialchars($content[$section]['content'] ?? ''); ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update <?php echo $label; ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php require_once 'includes/footer.php'; ?>

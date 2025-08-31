<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../includes/db.php';

try {
    $db = Database::getInstance();
    
    $section = $_GET['section'] ?? '';
    
    if ($section) {
        // Get specific section
        $content = $db->fetch(
            "SELECT section, title, content, meta_data FROM site_content WHERE section = ? AND is_active = 1",
            [$section]
        );
        
        if ($content && $content['meta_data']) {
            $content['meta_data'] = json_decode($content['meta_data'], true);
        }
        
        echo json_encode([
            'success' => true,
            'data' => $content
        ]);
    } else {
        // Get all content sections
        $content = $db->fetchAll(
            "SELECT section, title, content, meta_data FROM site_content WHERE is_active = 1"
        );
        
        $formattedContent = [];
        foreach ($content as $item) {
            $formattedContent[$item['section']] = [
                'title' => $item['title'],
                'content' => $item['content'],
                'meta_data' => $item['meta_data'] ? json_decode($item['meta_data'], true) : []
            ];
        }
        
        echo json_encode([
            'success' => true,
            'data' => $formattedContent
        ]);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Failed to fetch content'
    ]);
}
?>

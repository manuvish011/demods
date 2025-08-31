<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../includes/db.php';

try {
    $db = Database::getInstance();
    
    $testimonials = $db->fetchAll(
        "SELECT id, client_name, client_company, content, rating, sort_order 
         FROM testimonials 
         WHERE is_active = 1 
         ORDER BY sort_order, created_at"
    );

    // Convert rating to integer
    foreach ($testimonials as &$testimonial) {
        $testimonial['rating'] = intval($testimonial['rating']);
    }

    echo json_encode([
        'success' => true,
        'data' => $testimonials
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Failed to fetch testimonials'
    ]);
}
?>

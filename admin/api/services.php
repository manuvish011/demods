<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../includes/db.php';

try {
    $db = Database::getInstance();
    
    $services = $db->fetchAll(
        "SELECT id, title, description, icon, price, features, sort_order 
         FROM services 
         WHERE is_active = 1 
         ORDER BY sort_order, created_at"
    );

    // Parse JSON features
    foreach ($services as &$service) {
        $service['features'] = json_decode($service['features'], true) ?: [];
        $service['price'] = floatval($service['price']);
    }

    echo json_encode([
        'success' => true,
        'data' => $services
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Failed to fetch services'
    ]);
}
?>

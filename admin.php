<?php
require 'config.php';
$action = isset($_GET['action']) ? $_GET['action'] : '';
checkAuth(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'all-users') {
    $stmt = $conn->query("SELECT id as _id, name, email, role, contact_number as contactNumber, address, created_at FROM users ORDER BY created_at DESC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'all-donations') {
    $stmt = $conn->query("SELECT d.id as _id, d.food_name as foodName, d.status, d.expiry_time as expiryTime, u.name as restaurant_name FROM donations d JOIN users u ON d.created_by = u.id ORDER BY d.created_at DESC");
    $donations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $formatted = array_map(function($d) {
        $d['createdBy'] = ['name' => $d['restaurant_name']];
        return $d;
    }, $donations);
    
    echo json_encode($formatted);
}
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE' && $action === 'delete-user') {
    $id = isset($_GET['id']) ? $_GET['id'] : 0;
    
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    if ($stmt->execute([$id])) {
        echo json_encode(["message" => "User deleted"]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed to delete user"]);
    }
}
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE' && $action === 'delete-donation') {
    $id = isset($_GET['id']) ? $_GET['id'] : 0;
    
    $stmt = $conn->prepare("DELETE FROM donations WHERE id = ?");
    if ($stmt->execute([$id])) {
        echo json_encode(["message" => "Donation entry deleted"]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed to delete donation"]);
    }
}
?>

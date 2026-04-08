<?php
require 'config.php';
$action = isset($_GET['action']) ? $_GET['action'] : '';
$data = json_decode(file_get_contents("php://input"));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'donate') {
    checkAuth(['restaurant']);
    
    $stmt = $conn->prepare("INSERT INTO donations (food_name, quantity, description, location, expiry_time, created_by) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$data->foodName, $data->quantity, $data->description, $data->location, $data->expiryTime, $_SESSION['user_id']])) {
        http_response_code(201);
        echo json_encode(["message" => "Donation created successfully"]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed to create donation"]);
    }
} 
elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'my-donations') {
    checkAuth(['restaurant']);
    
    $stmt = $conn->prepare("SELECT * FROM donations WHERE created_by = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $donations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format to match JS expectations _id instead of id
    $formatted = array_map(function($d) {
        $d['_id'] = $d['id'];
        $d['foodName'] = $d['food_name'];
        $d['expiryTime'] = $d['expiry_time'];
        return $d;
    }, $donations);
    
    echo json_encode($formatted);
}
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE' && $action === 'delete') {
    checkAuth(['restaurant']);
    $id = isset($_GET['id']) ? $_GET['id'] : 0;
    
    $stmt = $conn->prepare("DELETE FROM donations WHERE id = ? AND created_by = ?");
    if ($stmt->execute([$id, $_SESSION['user_id']])) {
        echo json_encode(["message" => "Donation deleted"]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed to delete"]);
    }
}
elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'available') {
    checkAuth(['ngo']);
    
    $stmt = $conn->prepare("SELECT d.*, u.name as restaurant_name, u.contact_number as restaurant_contact, u.address as restaurant_address FROM donations d JOIN users u ON d.created_by = u.id WHERE d.status = 'Pending' ORDER BY d.created_at DESC");
    $stmt->execute();
    $donations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $formatted = array_map(function($d) {
        $d['_id'] = $d['id'];
        $d['foodName'] = $d['food_name'];
        $d['expiryTime'] = $d['expiry_time'];
        $d['createdBy'] = [
            'name' => $d['restaurant_name'],
            'contactNumber' => $d['restaurant_contact'],
            'address' => $d['restaurant_address']
        ];
        return $d;
    }, $donations);
    
    echo json_encode($formatted);
}
?>

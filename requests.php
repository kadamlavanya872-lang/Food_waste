<?php
require 'config.php';
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'request') {
    checkAuth(['ngo']);
    $donation_id = isset($_GET['id']) ? $_GET['id'] : 0;
    
    $stmt = $conn->prepare("SELECT status FROM donations WHERE id = ?");
    $stmt->execute([$donation_id]);
    $donation = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$donation || $donation['status'] !== 'Pending') {
        http_response_code(400);
        echo json_encode(["message" => "Donation is not available"]);
        exit();
    }
    
    $conn->beginTransaction();
    try {
        $stmt2 = $conn->prepare("INSERT INTO requests (donation_id, ngo_id, request_status) VALUES (?, ?, 'Pending')");
        $stmt2->execute([$donation_id, $_SESSION['user_id']]);
        
        $stmt3 = $conn->prepare("UPDATE donations SET status = 'Accepted' WHERE id = ?");
        $stmt3->execute([$donation_id]);
        
        $conn->commit();
        http_response_code(201);
        echo json_encode(["message" => "Request sent successfully"]);
    } catch(Exception $e) {
        $conn->rollback();
        http_response_code(500);
        echo json_encode(["message" => "Failed to request"]);
    }
}
elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'my-requests') {
    checkAuth(['ngo']);
    
    $stmt = $conn->prepare("SELECT r.*, d.food_name as d_food_name, d.status as d_status FROM requests r JOIN donations d ON r.donation_id = d.id WHERE r.ngo_id = ? ORDER BY r.request_date DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $formatted = array_map(function($r) {
        return [
            '_id' => $r['id'],
            'requestStatus' => $r['request_status'],
            'requestDate' => $r['request_date'],
            'donationId' => [
                'foodName' => $r['d_food_name'],
                'status' => $r['d_status']
            ]
        ];
    }, $requests);
    
    echo json_encode($formatted);
}
?>

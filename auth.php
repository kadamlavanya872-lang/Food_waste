<?php
require 'config.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';
$data = json_decode(file_get_contents("php://input"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'register') {
        if (empty($data->name) || empty($data->email) || empty($data->password) || empty($data->role) || empty($data->contactNumber) || empty($data->address)) {
            http_response_code(400);
            echo json_encode(["message" => "Incomplete data"]);
            exit();
        }

        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$data->email]);
        if ($stmt->rowCount() > 0) {
            http_response_code(400);
            echo json_encode(["message" => "User already exists"]);
            exit();
        }

        $hashed_password = password_hash($data->password, PASSWORD_BCRYPT);
        
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, contact_number, address) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$data->name, $data->email, $hashed_password, $data->role, $data->contactNumber, $data->address])) {
            $user_id = $conn->lastInsertId();
            $_SESSION['user_id'] = $user_id;
            $_SESSION['name'] = $data->name;
            $_SESSION['email'] = $data->email;
            $_SESSION['role'] = $data->role;
            
            http_response_code(201);
            echo json_encode([
                "message" => "User registered successfully",
                "user" => [
                    "_id" => $user_id,
                    "name" => $data->name,
                    "email" => $data->email,
                    "role" => $data->role
                ]
            ]);
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Unable to register user"]);
        }
    } 
    elseif ($action === 'login') {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$data->email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($data->password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            echo json_encode([
                "message" => "Login successful",
                "user" => [
                    "_id" => $user['id'],
                    "name" => $user['name'],
                    "email" => $user['email'],
                    "role" => $user['role']
                ]
            ]);
        } else {
            http_response_code(401);
            echo json_encode(["message" => "Invalid email or password"]);
        }
    }
    elseif ($action === 'logout') {
        session_destroy();
        echo json_encode(["message" => "Logged out successfully"]);
    }
}
?>

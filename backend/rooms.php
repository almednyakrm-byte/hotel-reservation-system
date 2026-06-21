<?php

require_once 'db.php';

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Check if user is admin
if ($method === 'PUT' || $method === 'DELETE') {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
}

// Get the request body
$body = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($method === 'GET') {
    try {
        // Prepare the query
        $stmt = $pdo->prepare('SELECT * FROM rooms');
        $stmt->execute();
        $rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Return the rooms
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($rooms);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
}

// Handle POST request
elseif ($method === 'POST') {
    try {
        // Validate the request body
        if (!isset($body['name']) || !isset($body['capacity'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid request']);
            exit;
        }
        
        // Sanitize the request body
        $name = filter_var($body['name'], FILTER_SANITIZE_STRING);
        $capacity = filter_var($body['capacity'], FILTER_SANITIZE_NUMBER_INT);
        
        // Prepare the query
        $stmt = $pdo->prepare('INSERT INTO rooms (name, capacity) VALUES (:name, :capacity)');
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':capacity', $capacity);
        $stmt->execute();
        
        // Return the newly created room
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(['id' => $pdo->lastInsertId(), 'name' => $name, 'capacity' => $capacity]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
}

// Handle PUT request
elseif ($method === 'PUT') {
    try {
        // Validate the request body
        if (!isset($body['id']) || !isset($body['name']) || !isset($body['capacity'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid request']);
            exit;
        }
        
        // Sanitize the request body
        $id = filter_var($body['id'], FILTER_SANITIZE_NUMBER_INT);
        $name = filter_var($body['name'], FILTER_SANITIZE_STRING);
        $capacity = filter_var($body['capacity'], FILTER_SANITIZE_NUMBER_INT);
        
        // Prepare the query
        $stmt = $pdo->prepare('UPDATE rooms SET name = :name, capacity = :capacity WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':capacity', $capacity);
        $stmt->execute();
        
        // Return the updated room
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['id' => $id, 'name' => $name, 'capacity' => $capacity]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
}

// Handle DELETE request
elseif ($method === 'DELETE') {
    try {
        // Validate the request body
        if (!isset($body['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid request']);
            exit;
        }
        
        // Sanitize the request body
        $id = filter_var($body['id'], FILTER_SANITIZE_NUMBER_INT);
        
        // Prepare the query
        $stmt = $pdo->prepare('DELETE FROM rooms WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        // Return a success message
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Room deleted successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
}

// Return a 405 Method Not Allowed response if the request method is not supported
else {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
}
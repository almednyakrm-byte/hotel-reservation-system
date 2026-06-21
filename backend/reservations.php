<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data from JSON body
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get all reservations
    $stmt = $pdo->prepare('SELECT * FROM reservations');
    $stmt->execute();
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return JSON response
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($reservations);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate input data
    if (!isset($input['customer_id']) || !isset($input['room_id']) || !isset($input['start_date']) || !isset($input['end_date'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input data
    $customer_id = (int) $input['customer_id'];
    $room_id = (int) $input['room_id'];
    $start_date = date('Y-m-d', strtotime($input['start_date']));
    $end_date = date('Y-m-d', strtotime($input['end_date']));

    // Check if room is available
    $stmt = $pdo->prepare('SELECT * FROM reservations WHERE room_id = :room_id AND start_date BETWEEN :start_date AND :end_date');
    $stmt->bindParam(':room_id', $room_id);
    $stmt->bindParam(':start_date', $start_date);
    $stmt->bindParam(':end_date', $end_date);
    $stmt->execute();
    if ($stmt->fetch()) {
        http_response_code(400);
        echo json_encode(array('error' => 'Room is not available'));
        exit;
    }

    // Insert new reservation
    $stmt = $pdo->prepare('INSERT INTO reservations (customer_id, room_id, start_date, end_date) VALUES (:customer_id, :room_id, :start_date, :end_date)');
    $stmt->bindParam(':customer_id', $customer_id);
    $stmt->bindParam(':room_id', $room_id);
    $stmt->bindParam(':start_date', $start_date);
    $stmt->bindParam(':end_date', $end_date);
    $stmt->execute();

    // Return JSON response
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Reservation created successfully'));
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Validate input data
    if (!isset($input['id']) || !isset($input['customer_id']) || !isset($input['room_id']) || !isset($input['start_date']) || !isset($input['end_date'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input data
    $id = (int) $input['id'];
    $customer_id = (int) $input['customer_id'];
    $room_id = (int) $input['room_id'];
    $start_date = date('Y-m-d', strtotime($input['start_date']));
    $end_date = date('Y-m-d', strtotime($input['end_date']));

    // Check if reservation exists
    $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    if (!$reservation = $stmt->fetch()) {
        http_response_code(404);
        echo json_encode(array('error' => 'Reservation not found'));
        exit;
    }

    // Check if room is available
    $stmt = $pdo->prepare('SELECT * FROM reservations WHERE room_id = :room_id AND start_date BETWEEN :start_date AND :end_date AND id != :id');
    $stmt->bindParam(':room_id', $room_id);
    $stmt->bindParam(':start_date', $start_date);
    $stmt->bindParam(':end_date', $end_date);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    if ($stmt->fetch()) {
        http_response_code(400);
        echo json_encode(array('error' => 'Room is not available'));
        exit;
    }

    // Update reservation
    $stmt = $pdo->prepare('UPDATE reservations SET customer_id = :customer_id, room_id = :room_id, start_date = :start_date, end_date = :end_date WHERE id = :id');
    $stmt->bindParam(':customer_id', $customer_id);
    $stmt->bindParam(':room_id', $room_id);
    $stmt->bindParam(':start_date', $start_date);
    $stmt->bindParam(':end_date', $end_date);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Return JSON response
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Reservation updated successfully'));
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Validate input data
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input data
    $id = (int) $input['id'];

    // Check if reservation exists
    $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    if (!$reservation = $stmt->fetch()) {
        http_response_code(404);
        echo json_encode(array('error' => 'Reservation not found'));
        exit;
    }

    // Delete reservation
    $stmt = $pdo->prepare('DELETE FROM reservations WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Return JSON response
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Reservation deleted successfully'));
    exit;
}
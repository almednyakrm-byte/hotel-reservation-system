<?php
// Start the session to handle user authentication
session_start();

// Import the database connection
require_once 'db.php';

// Check if the request method is GET or POST
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check the current session status
    if (isset($_SESSION['user_id'])) {
        // User is logged in, return the user data
        $userData = array(
            'user_id' => $_SESSION['user_id'],
            'username' => $_SESSION['username']
        );
        echo json_encode($userData);
    } else {
        // User is not logged in, return a message
        echo json_encode(array('message' => 'Not logged in'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle login and registration
    if (isset($_POST['action'])) {
        // Check the action type
        if ($_POST['action'] === 'login') {
            // Login action
            // Check if the username and password fields are set
            if (isset($_POST['username']) && isset($_POST['password'])) {
                // Prepare the username and password for the query
                $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
                $password = $_POST['password'];

                // Check if the username and password are not empty
                if (!empty($username) && !empty($password)) {
                    // Prepare the SQL query to select the user data
                    $stmt = $conn->prepare('SELECT user_id, username, password FROM users WHERE username = ?');
                    $stmt->bind_param('s', $username);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    // Check if the user exists
                    if ($result->num_rows > 0) {
                        // Get the user data
                        $userData = $result->fetch_assoc();

                        // Verify the password
                        if (password_verify($password, $userData['password'])) {
                            // Password is correct, start a new session
                            $_SESSION['user_id'] = $userData['user_id'];
                            $_SESSION['username'] = $userData['username'];

                            // Return a success message
                            echo json_encode(array('message' => 'Logged in successfully'));
                        } else {
                            // Password is incorrect, return an error message
                            echo json_encode(array('message' => 'Incorrect password'));
                        }
                    } else {
                        // User does not exist, return an error message
                        echo json_encode(array('message' => 'User does not exist'));
                    }
                } else {
                    // Username or password is empty, return an error message
                    echo json_encode(array('message' => 'Please fill in all fields'));
                }
            } else {
                // Username or password field is not set, return an error message
                echo json_encode(array('message' => 'Please fill in all fields'));
            }
        } elseif ($_POST['action'] === 'register') {
            // Register action
            // Check if the username, email, and password fields are set
            if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
                // Prepare the username, email, and password for the query
                $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
                $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
                $password = $_POST['password'];

                // Check if the username, email, and password are not empty
                if (!empty($username) && !empty($email) && !empty($password)) {
                    // Check if the email is valid
                    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        // Prepare the SQL query to select the user data
                        $stmt = $conn->prepare('SELECT user_id FROM users WHERE username = ? OR email = ?');
                        $stmt->bind_param('ss', $username, $email);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        // Check if the user already exists
                        if ($result->num_rows === 0) {
                            // Hash the password
                            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                            // Prepare the SQL query to insert the new user
                            $stmt = $conn->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
                            $stmt->bind_param('sss', $username, $email, $hashedPassword);
                            $stmt->execute();

                            // Return a success message
                            echo json_encode(array('message' => 'Registered successfully'));
                        } else {
                            // User already exists, return an error message
                            echo json_encode(array('message' => 'User already exists'));
                        }
                    } else {
                        // Email is not valid, return an error message
                        echo json_encode(array('message' => 'Invalid email'));
                    }
                } else {
                    // Username, email, or password is empty, return an error message
                    echo json_encode(array('message' => 'Please fill in all fields'));
                }
            } else {
                // Username, email, or password field is not set, return an error message
                echo json_encode(array('message' => 'Please fill in all fields'));
            }
        } else {
            // Invalid action, return an error message
            echo json_encode(array('message' => 'Invalid action'));
        }
    } else {
        // Action field is not set, return an error message
        echo json_encode(array('message' => 'Please specify an action'));
    }
} else {
    // Invalid request method, return an error message
    echo json_encode(array('message' => 'Invalid request method'));
}

// Logout
if (isset($_GET['logout'])) {
    // Unset the session variables
    unset($_SESSION['user_id']);
    unset($_SESSION['username']);

    // Destroy the session
    session_destroy();

    // Return a success message
    echo json_encode(array('message' => 'Logged out successfully'));
}
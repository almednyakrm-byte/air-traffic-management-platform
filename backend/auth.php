<?php
// Start the session to store user data
session_start();

// Import DB connection script
require_once 'db.php';

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    // If user is logged in, send a JSON response with user data
    $user_data = array(
        'status' => 'logged_in',
        'user_id' => $_SESSION['user_id'],
        'username' => $_SESSION['username']
    );
    echo json_encode($user_data);
    exit;
}

// Handle AJAX login request
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if required fields are present
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        $response = array(
            'status' => 'error',
            'message' => 'Please enter both username and password'
        );
        echo json_encode($response);
        exit;
    }

    // Sanitize input fields
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

    // Prepare SQL query to check user credentials
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->bindParam(':username', $username);
    $stmt->execute();

    // Fetch user data
    $user = $stmt->fetch();

    // Check if user exists and password is correct
    if ($user && password_verify($password, $user['password'])) {
        // If credentials are correct, log the user in
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $response = array(
            'status' => 'logged_in',
            'user_id' => $_SESSION['user_id'],
            'username' => $_SESSION['username']
        );
        echo json_encode($response);
    } else {
        // If credentials are incorrect, send an error response
        $response = array(
            'status' => 'error',
            'message' => 'Invalid username or password'
        );
        echo json_encode($response);
    }
}

// Handle AJAX register request
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if required fields are present
    if (!isset($_POST['username']) || !isset($_POST['email']) || !isset($_POST['password']) || !isset($_POST['confirm_password'])) {
        $response = array(
            'status' => 'error',
            'message' => 'Please enter all required fields'
        );
        echo json_encode($response);
        exit;
    }

    // Sanitize input fields
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);
    $confirm_password = filter_var($_POST['confirm_password'], FILTER_SANITIZE_STRING);

    // Check if passwords match
    if ($password !== $confirm_password) {
        $response = array(
            'status' => 'error',
            'message' => 'Passwords do not match'
        );
        echo json_encode($response);
        exit;
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare SQL query to insert new user
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $hashed_password);
    $stmt->execute();

    // Send a JSON response with success message
    $response = array(
        'status' => 'success',
        'message' => 'User registered successfully'
    );
    echo json_encode($response);
}

// Handle logout request
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    $response = array(
        'status' => 'logged_out'
    );
    echo json_encode($response);
}
?>
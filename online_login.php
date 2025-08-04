<?php
session_start(); // Start the session

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set content type to JSON
header('Content-Type: application/json');

// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "barangay";

// Create connection
$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    echo json_encode([
        "status" => "error", 
        "message" => "Database connection failed: " . $conn->connect_error
    ]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Debug: Log the received data
    error_log("Login attempt - POST data: " . print_r($_POST, true));
    
    // Check if required fields are present
    if (!isset($_POST['username_email']) || !isset($_POST['password'])) {
        echo json_encode([
            "status" => "error", 
            "message" => "Username/email and password are required"
        ]);
        exit();
    }
    
    $usernameOrEmail = trim($_POST['username_email']);
    $password = $_POST['password'];
    
    // Debug: Check if values are not empty
    if (empty($usernameOrEmail) || empty($password)) {
        echo json_encode([
            "status" => "error", 
            "message" => "Username/email and password cannot be empty"
        ]);
        exit();
    }
    
    $stmt = $conn->prepare("SELECT * FROM reg_online WHERE username = ? OR email = ?");
    if (!$stmt) {
        echo json_encode([
            "status" => "error", 
            "message" => "Database prepare failed: " . $conn->error
        ]);
        exit();
    }
    
    $stmt->bind_param("ss", $usernameOrEmail, $usernameOrEmail);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        // Debug: Log found user
        error_log("User found: " . $row['username'] . " (ID: " . $row['id'] . ")");
        
        if (password_verify($password, $row['password'])) {
            // Store user data in session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['full_name'] = $row['first_name'] . ' ' . $row['last_name'];
            
            // Optional: Store profile image if exists
            if (isset($row['profile_image'])) {
                $_SESSION['profile_image'] = $row['profile_image'];
            }
            
            // Debug: Log successful login
            error_log("Login successful for user ID: " . $row['id']);
            
            echo json_encode([
                "status" => "success",
                "message" => "Login successful",
                "redirect" => "landing_acc.php"
            ]);
        } else {
            // Debug: Log password verification failure
            error_log("Password verification failed for user: " . $usernameOrEmail);
            
            echo json_encode([
                "status" => "error", 
                "message" => "Incorrect password"
            ]);
        }
    } else {
        // Debug: Log user not found
        error_log("User not found: " . $usernameOrEmail);
        
        echo json_encode([
            "status" => "error", 
            "message" => "User not found"
        ]);
    }
    
    $stmt->close();
} else {
    echo json_encode([
        "status" => "error", 
        "message" => "Invalid request method"
    ]);
}

$conn->close();
?>
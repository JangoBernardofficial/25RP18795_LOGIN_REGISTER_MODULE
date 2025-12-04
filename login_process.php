<?php
session_start();
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Basic validation
    if (empty($email) || empty($password)) {
        $_SESSION['login_error'] = "Email and password are required!";
        header("Location: login.php");
        exit();
    }
    
    // Database connection
    $conn = getDatabaseConnection();
    
    // Check user credentials
    $stmt = $conn->prepare("SELECT user_id, user_firstname, user_email, user_password FROM tbl_users WHERE user_email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($user_id, $user_firstname, $user_email, $hashed_password);
    
    if ($stmt->fetch()) {
        // Verify password
        if (password_verify($password, $hashed_password)) {
            // Set session variables
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_firstname'] = $user_firstname;
            $_SESSION['user_email'] = $user_email;
            $_SESSION['logged_in'] = true;
            
            $stmt->close();
            $conn->close();
            
            // Redirect to home page
            header("Location: home.php");
            exit();
        } else {
            $_SESSION['login_error'] = "Invalid email or password!";
        }
    } else {
        $_SESSION['login_error'] = "Invalid email or password!";
    }
    
    $stmt->close();
    $conn->close();
    header("Location: login.php");
    exit();
} else {
    header("Location: login.php");
    exit();
}
?>
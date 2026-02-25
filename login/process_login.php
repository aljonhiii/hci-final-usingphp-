<?php
session_start();

// Connect to the database using the exact path we fixed yesterday
require '../mysql-database/db_connect.php';

// Generate CSRF Token if it doesn't exist

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. CSRF Token Validation (Stops cross-site request forgery)
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Security Validation Failed. Invalid CSRF token.");
    }

    // 2. Sanitize and collect inputs
    // We sanitize the email, but we NEVER alter the password input because it will break the hash verification
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    // Basic empty check
    if (empty($email) || empty($password)) {
        $_SESSION['error_message'] = "Please fill in all fields.";
        header("Location: login.php");
        exit();
    }

    try {
        // 3. Fetch the user securely using a Prepared Statement (Stops SQL Injection)
        // We only ask for exactly what we need, nothing more.
        $stmt = $pdo->prepare("SELECT id, role_id, first_name, password FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // 4. Verify the User Exists AND the Password Matches
        // password_verify automatically checks the plain text against the securely hashed string in your DB
        if ($user && password_verify($password, $user['password'])) {
            
            // 5. CRITICAL SECURITY: Regenerate Session ID
            // This destroys the old session ID and creates a new one, preventing "Session Fixation" hijacking attacks.
            session_regenerate_id(true);

            // 6. Set our secure session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role_id'] = $user['role_id'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['logged_in'] = true;

            // 7. Role-Based Redirection
            // Assuming Role 1 = Admin, Role 2 = Official, Role 3 = Citizen
            if ($user['role_id'] == 1) { 
                header("Location: ../admin/dashboard.php");
            } elseif ($user['role_id'] == 2) {
                header("Location: ../official/dashboard.php");
            } else {
                header("Location: ../index.php"); // Normal citizen homepage
            }
            exit();

        } else {
            // 8. CRITICAL SECURITY: Generic Error Message
            // NEVER tell the user "Email not found" or "Incorrect password". 
            // That tells hackers which emails exist in your system. Always group them.
            $_SESSION['error_message'] = "Invalid email or password.";
            header("Location: login.php");
            exit();
        }

    } catch (PDOException $e) {
        // Log the real error to a file in a real app, but show a safe message to the user
        $_SESSION['error_message'] = "A system error occurred. Please try again later.";
        header("Location: login.php");
        exit();
    }
} else {
    // If someone tries to access this file directly via URL without POSTing the form, kick them back
    header("Location: login.php");
    exit();
}
?>
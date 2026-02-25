<?php
session_start();
require '../mysql-database/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. CSRF Token Validation (Crucial Security Step)
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Security Validation Failed. Invalid CSRF token.");
    }

    // Save input to session (excluding passwords) so we can "remember" it
    $_SESSION['form_data'] = [
        'first_name' => $_POST['first_name'] ?? '',
        'last_name' => $_POST['last_name'] ?? '',
        'birthday' => $_POST['birthday'] ?? '',
        'purok' => $_POST['purok'] ?? '',
        'phone_number' => $_POST['phone_number'] ?? '',
        'email' => $_POST['email'] ?? '',
        'street' => $_POST['street'] ?? '',
        'middle_name' => $_POST['middle_name'] ?? ''
    ];

    // Array to hold our validation errors
    $errors = [];

    // 2. Sanitize and deeply validate every field
    $first_name = trim($_POST['first_name']);
    if (!preg_match("/^[a-zA-Z\s\-ñÑ]+$/", $first_name)) {
        $errors[] = "First name can only contain letters and spaces.";
    }

    $last_name = trim($_POST['last_name']);
    if (!preg_match("/^[a-zA-Z\s\-ñÑ]+$/", $last_name)) {
        $errors[] = "Last name can only contain letters and spaces.";
    }

    $birthday = $_POST['birthday'];
    $dob = new DateTime($birthday);
    $now = new DateTime();
    $age = $now->diff($dob)->y;
    if ($age < 15) {
        $errors[] = "You must be at least 15 years old to register an official account.";
    }

    $allowed_puroks = ['Purok 1', 'Purok 2', 'Purok 3', 'Purok 4', 'Purok 5', 'Purok 6', 'Purok 7'];
    $purok = $_POST['purok'];
    if (!in_array($purok, $allowed_puroks)) {
        $errors[] = "Please select a valid Purok.";
    }

    $phone_number = trim($_POST['phone_number']);
    if (!preg_match("/^09\d{9}$/", $phone_number)) {
        $errors[] = "Phone number must be exactly 11 digits and start with '09'.";
    }

    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please provide a valid email address.";
    }

    $street = trim($_POST['street'] ?? '');

    $middle_name = trim($_POST['middle_name'] ?? '');






    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'] ?? '';
    
// Strong Password Enforcement: Min 8 chars, 1 Uppercase, 1 Lowercase, 1 Number
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/", $password)) {
        $errors[] = "Password must be at least 8 characters long, include an uppercase letter, a lowercase letter, and a number.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // 3. Check for errors before touching the database
    if (!empty($errors)) {
        $_SESSION['error_message'] = implode("<br>", $errors);
        header("Location: register.php");
        exit();
    }

    // 4. Database Transaction Phase
    try {
        $pdo->beginTransaction();

        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            throw new Exception("This email address is already registered.");
        }

        // Fetch Citizen Role ID
        $roleStmt = $pdo->prepare("SELECT id FROM roles WHERE name = 'Citizen' LIMIT 1");
        $roleStmt->execute();
        $role = $roleStmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$role) {
            throw new Exception("System error: Citizen role not found.");
        }

        // Hash the valid password securely
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert User
        $insertStmt = $pdo->prepare("
            INSERT INTO users (role_id, first_name, last_name, birthday, purok, phone_number, email, password, street, middle_name) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $insertStmt->execute([
            $role['id'], $first_name, $last_name, $birthday, $purok, $phone_number, $email, $hashed_password, $street, $middle_name
        ]);

        // Commit transaction
        $pdo->commit();

        // Cleanup and Redirect
        unset($_SESSION['form_data']);
        unset($_SESSION['csrf_token']); // Destroy token after successful use
        $_SESSION['success_message'] = "Account created successfully! You can now log in.";
        
        header("Location: login.php");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack(); // Rollback on failure
        $_SESSION['error_message'] = $e->getMessage();
        header("Location: register.php");
        exit();
    }
} else {
    header("Location: register.php");
    exit();
}
?>
<?php
// 1. Initialize the session.
session_start();

// 2. Unset all of the session variables.
// This clears the data out of the $_SESSION array immediately.
$_SESSION = array();

// 3. Destroy the session cookie.
// This tells the user's browser to delete the cookie that tracks their session ID.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Finally, destroy the session on the server.
// This completely wipes the session file from your server's hard drive.
session_destroy();

// 5. Redirect the user back to the login page safely.
header("Location: login.php");
exit();
?>

<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "db.php";
require_once "remember.php";

// Clear Remember Me token
clearRememberToken();

// Clear all session data
$_SESSION = [];

// Delete session cookie
if (ini_get("session.use_cookies")) {
    $cookieParams = session_get_cookie_params();

    setcookie(session_name(), "", [
        "expires" => time() - 3600,
        "path" => $cookieParams["path"],
        "domain" => $cookieParams["domain"],
        "secure" => $cookieParams["secure"],
        "httponly" => $cookieParams["httponly"],
        "samesite" => "Lax"
    ]);
}

// Destroy session
session_destroy();

// Redirect to login with logout success message
header("Location: Login.html?logout=success");
exit();

?>


<?php

if (session_status() === PHP_SESSION_NONE) {
    ini_set("session.use_strict_mode", "1");
    session_start();
}

require_once "db.php";
require_once "remember.php";

restoreRememberLogin();

$timeoutDuration = 900;

function requireLogin()
{
    global $timeoutDuration;

    if (!isset($_SESSION["user_id"])) {
        header("Location: Login.html");
        exit();
    }

    if (
        !isset($_SESSION["last_activity"]) ||
        (time() - $_SESSION["last_activity"]) > $timeoutDuration
    ) {
        clearRememberToken();

        $_SESSION = [];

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

        session_destroy();

        header("Location: Login.html?timeout=1");
        exit();
    }

    $_SESSION["last_activity"] = time();
}

function requireRole($requiredRole)
{
    global $conn;

    requireLogin();

    $userId = filter_var(
        $_SESSION["user_id"] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$userId || !in_array($requiredRole, ["admin", "student"], true)) {
        http_response_code(403);
        exit("Access Denied: Invalid account or role.");
    }

    $sql = "SELECT COALESCE(ur.role, 'student') AS role
            FROM users u
            LEFT JOIN user_roles ur ON ur.user_id = u.user_id
            WHERE u.user_id = ?
            LIMIT 1";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        error_log($conn->error);
        http_response_code(500);
        exit("Unable to verify account permissions.");
    }

    $stmt->bind_param("i", $userId);

    if (!$stmt->execute()) {
        error_log($stmt->error);
        $stmt->close();

        http_response_code(500);
        exit("Unable to verify account permissions.");
    }

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    $stmt->close();

    if (!$user) {
        http_response_code(403);
        exit("Access Denied: Account not found.");
    }

    $databaseRole = strtolower(trim($user["role"]));

    $_SESSION["role"] = $databaseRole;

    if ($databaseRole !== $requiredRole) {
        http_response_code(403);
        exit("Access Denied: Your account does not have the required role.");
    }
}

?>

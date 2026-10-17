
<?php

if (session_status() === PHP_SESSION_NONE) {
    ini_set("session.use_strict_mode", "1");
    session_start();
}

require_once "db.php";
require_once "remember.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: Login.html");
    exit();
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$selectedRole = strtolower(trim($_POST["role"] ?? ""));

if ($email === "" || $password === "") {
    header("Location: Login.html?error=empty");
    exit();
}

if (
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !in_array($selectedRole, ["student", "admin"], true)
) {
    header("Location: Login.html?error=invalid");
    exit();
}

$sql = "SELECT
            u.user_id,
            u.full_name,
            u.email,
            u.password,
            LOWER(TRIM(COALESCE(ur.role, 'student'))) AS role
        FROM users u
        LEFT JOIN user_roles ur ON ur.user_id = u.user_id
        WHERE LOWER(TRIM(u.email)) = LOWER(TRIM(?))
        LIMIT 1";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    error_log($conn->error);
    http_response_code(500);
    exit("Unable to process login right now.");
}

$stmt->bind_param("s", $email);

if (!$stmt->execute()) {
    error_log($stmt->error);
    $stmt->close();

    http_response_code(500);
    exit("Unable to process login right now.");
}

$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user || !password_verify($password, $user["password"])) {
    header("Location: Login.html?error=invalid");
    exit();
}

$databaseRole = strtolower(trim($user["role"]));

if ($databaseRole !== $selectedRole) {
    header("Location: Login.html?error=access_denied");
    exit();
}

session_regenerate_id(true);

$_SESSION["user_id"] = (int)$user["user_id"];
$_SESSION["full_name"] = $user["full_name"];
$_SESSION["email"] = $user["email"];
$_SESSION["role"] = $databaseRole;
$_SESSION["last_activity"] = time();

if (
    isset($_POST["rememberMe"]) ||
    isset($_POST["remember_me"])
) {
    createRememberToken((int)$user["user_id"]);
}

if ($databaseRole === "admin") {
    header("Location: admin_dashboard.php");
    exit();
}

header("Location: Home.html");
exit();

?>


<?php

if (session_status() === PHP_SESSION_NONE) {
    ini_set("session.use_strict_mode", "1");
    session_start();
}

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "<h2>Invalid Request</h2>";
    echo "<p>Please submit the login form.</p>";
    echo '<a href="Login.html">Go to Login</a>';
    exit();
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$selectedRole = strtolower(trim($_POST["role"] ?? ""));

$errors = [];

if ($email === "") {
    $errors[] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Enter a valid email address.";
}

if ($password === "") {
    $errors[] = "Password is required.";
}

if (!in_array($selectedRole, ["admin", "student"], true)) {
    $errors[] = "Please select a valid role.";
}

if (!empty($errors)) {
    echo "<h2>Login Failed</h2>";

    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error, ENT_QUOTES, "UTF-8") . "</p>";
    }

    echo '<a href="Login.html">Go Back to Login</a>';
    exit();
}

$sql = "SELECT u.user_id, u.full_name, u.email, u.password,
               COALESCE(ur.role, 'student') AS role
        FROM users u
        LEFT JOIN user_roles ur ON ur.user_id = u.user_id
        WHERE u.email = ?
        LIMIT 1";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    error_log($conn->error);
    http_response_code(500);
    exit("Unable to process login. Please try again later.");
}

$stmt->bind_param("s", $email);

if (!$stmt->execute()) {
    error_log($stmt->error);
    $stmt->close();
    http_response_code(500);
    exit("Unable to process login. Please try again later.");
}

$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user || !password_verify($password, $user["password"])) {
    echo "<h2>Login Failed</h2>";
    echo "<p>Invalid email or password.</p>";
    echo '<a href="Login.html">Try Again</a>';
    exit();
}

$databaseRole = strtolower(trim($user["role"]));

if ($databaseRole !== $selectedRole) {
    echo "<h2>Access Denied!</h2>";
    echo "<p>The selected role does not match your account.</p>";
    echo '<a href="Login.html">Back to Login</a>';
    exit();
}

session_regenerate_id(true);

$_SESSION["user_id"] = (int)$user["user_id"];
$_SESSION["full_name"] = $user["full_name"];
$_SESSION["email"] = $user["email"];
$_SESSION["role"] = $databaseRole;
$_SESSION["last_activity"] = time();

if ($databaseRole === "admin") {
    header("Location: admin_dashboard.php");
    exit();
}

header("Location: Home.html");
exit();

?>
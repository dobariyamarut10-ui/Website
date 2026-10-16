
<?php
require_once "auth.php";

requireLogin();

$fullName = htmlspecialchars(
    $_SESSION["full_name"] ?? "Student",
    ENT_QUOTES,
    "UTF-8"
);

$email = htmlspecialchars(
    $_SESSION["email"] ?? "",
    ENT_QUOTES,
    "UTF-8"
);

$role = htmlspecialchars(
    $_SESSION["role"] ?? "student",
    ENT_QUOTES,
    "UTF-8"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Welcome, <?php echo $fullName; ?>!</h1>

    <p>Email: <?php echo $email; ?></p>

    <p>Role: <?php echo ucfirst($role); ?></p>

    <h2>Student Dashboard</h2>

    <p>You have successfully logged in.</p>

    <a href="Home.html">Go to Home</a>

    <br><br>

    <a href="logout.php">Logout</a>

</body>

</html>

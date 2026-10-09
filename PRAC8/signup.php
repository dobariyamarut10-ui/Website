
<?php
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    echo "<h2>Invalid Request</h2>";
    echo "<p>Please submit the signup form.</p>";
    exit();
}

$fullName = trim($_POST["fullName"] ?? "");
$email = trim($_POST["email"] ?? "");
$mobile = trim($_POST["mobile"] ?? "");
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirmPassword"] ?? "";
$course = trim($_POST["course"] ?? "");
$year = trim($_POST["year"] ?? "");
$gender = trim($_POST["gender"] ?? "");
$terms = $_POST["terms"] ?? "";

$email = filter_var($email, FILTER_SANITIZE_EMAIL);
$errors = [];

if ($fullName == "") {
    $errors[] = "Full name is required.";
} elseif (!preg_match("/^[a-zA-Z ]+$/", $fullName)) {
    $errors[] = "Full name can contain only letters and spaces.";
}

if ($email == "") {
    $errors[] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Enter a valid email address.";
}

if ($mobile == "") {
    $errors[] = "Mobile number is required.";
} elseif (!preg_match("/^[0-9]{10}$/", $mobile)) {
    $errors[] = "Mobile number must contain exactly 10 digits.";
}

if ($password == "") {
    $errors[] = "Password is required.";
} elseif (strlen($password) < 6) {
    $errors[] = "Password must contain at least 6 characters.";
}

if ($confirmPassword == "") {
    $errors[] = "Confirm password is required.";
} elseif ($password != $confirmPassword) {
    $errors[] = "Passwords do not match.";
}

$allowedCourses = [
    "B.Tech IT",
    "B.Tech CSE",
    "BCA",
    "MCA"
];

if (!in_array($course, $allowedCourses, true)) {
    $errors[] = "Please select a valid course.";
}

if ($year == "") {
    $errors[] = "Year is required.";
} elseif (!ctype_digit($year) || (int)$year < 1 || (int)$year > 4) {
    $errors[] = "Year must be between 1 and 4.";
}

$allowedGender = [
    "Male",
    "Female",
    "Other"
];

if (!in_array($gender, $allowedGender, true)) {
    $errors[] = "Please select a valid gender.";
}

if ($terms != "Accepted") {
    $errors[] = "You must accept the Terms & Conditions.";
}

if (count($errors) > 0) {
    echo "<h2>Signup Failed</h2>";

    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error, ENT_QUOTES, "UTF-8") . "</p>";
    }

    echo '<br><a href="Signup.html">Go Back to Signup</a>';
    exit();
}

$dataFolder = __DIR__ . "/data";

if (!is_dir($dataFolder)) {
    if (!mkdir($dataFolder, 0775, true) && !is_dir($dataFolder)) {
        echo "<h2>Signup Failed</h2>";
        echo "<p>Unable to create the data folder.</p>";
        exit();
    }
}

$file = $dataFolder . "/users.csv";
$fileHandle = fopen($file, "c+");

if ($fileHandle === false) {
    echo "<h2>Signup Failed</h2>";
    echo "<p>Unable to open the CSV file for writing.</p>";
    exit();
}

if (!flock($fileHandle, LOCK_EX)) {
    fclose($fileHandle);
    echo "<h2>Signup Failed</h2>";
    echo "<p>Unable to lock the CSV file.</p>";
    exit();
}

if (fseek($fileHandle, 0, SEEK_END) !== 0) {
    flock($fileHandle, LOCK_UN);
    fclose($fileHandle);
    echo "<h2>Signup Failed</h2>";
    echo "<p>Unable to access the CSV file.</p>";
    exit();
}

if (ftell($fileHandle) === 0) {
    $headerResult = fputcsv($fileHandle, [
        "Full Name",
        "Email",
        "Mobile",
        "Password",
        "Course",
        "Year",
        "Gender"
    ]);

    if ($headerResult === false) {
        flock($fileHandle, LOCK_UN);
        fclose($fileHandle);
        echo "<h2>Signup Failed</h2>";
        echo "<p>Unable to write the CSV header.</p>";
        exit();
    }
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$writeResult = fputcsv($fileHandle, [
    $fullName,
    $email,
    $mobile,
    $passwordHash,
    $course,
    $year,
    $gender
]);

fflush($fileHandle);
flock($fileHandle, LOCK_UN);
fclose($fileHandle);

if ($writeResult === false) {
    echo "<h2>Signup Failed</h2>";
    echo "<p>Unable to save registration data.</p>";
    echo '<a href="Signup.html">Go Back to Signup</a>';
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #eef8ef;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .success-card {
            background: white;
            padding: 35px 45px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.12);
            text-align: center;
            max-width: 450px;
            width: 90%;
        }

        h2 {
            color: #168b2e;
            margin-bottom: 15px;
        }

        p {
            color: #333;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .home-button {
            display: inline-block;
            margin-top: 12px;
            padding: 10px 20px;
            background: #00c853;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }

        .home-button:hover {
            background: #009624;
        }
    </style>
</head>
<body>
    <div class="success-card">
        <h2>Registration Successful!</h2>
        <p>Welcome to Student Portal!</p>
        <p>Your registration has been saved successfully.</p>
        <a href="Home.html" class="home-button">Go to Home</a>
    </div>

    <script>
        alert("Signup Successful!");
        window.location.href = "Home.html";
    </script>
</body>
</html>

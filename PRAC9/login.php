<?php

if ($_SERVER["REQUEST_METHOD"] != "POST") {

    echo "<h2>Invalid Request</h2>";
    echo "<p>Please submit the login form.</p>";
    echo '<a href="Login.html">Go to Login</a>';

    exit();

}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

$email = filter_var($email, FILTER_SANITIZE_EMAIL);

$errors = [];

if ($email == "") {

    $errors[] = "Email is required.";

}

elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $errors[] = "Enter a valid email address.";

}


if ($password == "") {

    $errors[] = "Password is required.";

}


if (count($errors) > 0) {

    echo "<h2>Login Failed</h2>";

    foreach ($errors as $error) {

        echo "<p>$error</p>";

    }

    echo '<br>';
    echo '<a href="Login.html">Go Back to Login</a>';

    exit();

}


$file = "data/users.csv";


if (!file_exists($file)) {

    echo "<h2>Login Failed</h2>";

    echo "<p>No registered users found. Please create an account first.</p>";

    echo '<br>';
    echo '<a href="Signup.html">Create Account</a>';

    exit();

}


$fileHandle = fopen($file, "r");

$loginSuccess = false;

$studentName = "";


fgetcsv($fileHandle);


while (($data = fgetcsv($fileHandle)) !== false) {

    $storedName = $data[0];

    $storedEmail = $data[1];

    $storedPassword = $data[3];


    if ($email == $storedEmail) {

        if (password_verify($password, $storedPassword)) {

            $loginSuccess = true;

            $studentName = $storedName;

            break;

        }

    }

}


fclose($fileHandle);


if ($loginSuccess) {

    header("Location: Home.html");
    exit();

}

else {

    echo "<h2>Login Failed</h2>";

    echo "<p>Invalid email or password.</p>";

    echo '<br>';

    echo '<a href="Login.html">Try Again</a>';

}

?>
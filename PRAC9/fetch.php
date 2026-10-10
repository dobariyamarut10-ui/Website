
<?php
require_once "db.php";

$sql = "SELECT student_id, full_name, email, mobile FROM students";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$students = $stmt->fetchAll();

echo "<h2>Student Details</h2>";

foreach ($students as $student) {
    echo "ID: " . htmlspecialchars((string)$student["student_id"]) . "<br>";
    echo "Name: " . htmlspecialchars($student["full_name"]) . "<br>";
    echo "Email: " . htmlspecialchars($student["email"]) . "<br>";
    echo "Mobile: " . htmlspecialchars($student["mobile"]) . "<br><hr>";
}
?>

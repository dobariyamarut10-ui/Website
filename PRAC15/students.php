
<?php
require_once "auth.php";
requireRole("admin");
require_once "db.php";

mysqli_report(MYSQLI_REPORT_OFF);

$message = "";
$messageType = "";
$editStudent = null;
$students = [];

function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $studentId = (int)($_POST["student_id"] ?? 0);

    if ($action === "delete") {
        if ($studentId <= 0) {
            $message = "Invalid user ID.";
            $messageType = "error";
        } elseif ($studentId === (int)($_SESSION["user_id"] ?? 0)) {
            $message = "You cannot delete your own account.";
            $messageType = "error";
        } else {
            $check = $conn->prepare(
                "SELECT u.user_id, COALESCE(ur.role, 'student') AS role
                 FROM users u
                 LEFT JOIN user_roles ur ON ur.user_id = u.user_id
                 WHERE u.user_id = ?"
            );

            if ($check) {
                $check->bind_param("i", $studentId);
                $check->execute();
                $target = $check->get_result()->fetch_assoc();
                $check->close();

                if (!$target) {
                    $message = "Account not found.";
                    $messageType = "error";
                } elseif ($target["role"] === "admin") {
                    $message = "Admin accounts cannot be deleted from this page.";
                    $messageType = "error";
                } else {
                    $delete = $conn->prepare(
                        "DELETE FROM users WHERE user_id = ?"
                    );

                    if ($delete) {
                        $delete->bind_param("i", $studentId);

                        if ($delete->execute() && $delete->affected_rows === 1) {
                            $message = "Student account deleted successfully.";
                            $messageType = "success";

                            $logAction = "Deleted Student Account";
                            $logDetails = "Admin deleted student user ID " . $studentId;
                            $adminId = (int)($_SESSION["user_id"] ?? 0);
                            $adminName = $_SESSION["full_name"] ?? "Admin";
                            $ipAddress = $_SERVER["REMOTE_ADDR"] ?? "";

                            $log = $conn->prepare(
                                "INSERT INTO audit_logs
                                 (user_id, user_name, action, details, ip_address)
                                 VALUES (?, ?, ?, ?, ?)"
                            );

                            if ($log) {
                                $log->bind_param(
                                    "issss",
                                    $adminId,
                                    $adminName,
                                    $logAction,
                                    $logDetails,
                                    $ipAddress
                                );
                                $log->execute();
                                $log->close();
                            }
                        } else {
                            $message = "Unable to delete the student account.";
                            $messageType = "error";
                        }

                        $delete->close();
                    } else {
                        $message = "Unable to prepare the delete query.";
                        $messageType = "error";
                    }
                }
            } else {
                $message = "Unable to check the account.";
                $messageType = "error";
            }
        }
    } elseif ($action === "update") {
        $message = "Student profile editing is not available here. Use the account details page to review the profile.";
        $messageType = "error";
    } elseif ($action === "add") {
        $message = "Student accounts must register through the StudentHub signup page.";
        $messageType = "error";
    }
}

$search = trim($_GET["search"] ?? "");
$filter = $_GET["filter"] ?? "all";

$allowedFilters = ["all", "name", "email", "mobile", "course"];

if (!in_array($filter, $allowedFilters, true)) {
    $filter = "all";
}

$searchTerm = "%" . $search . "%";

$sql = "SELECT u.user_id, u.full_name, u.email, u.mobile,
               u.course, u.year, u.gender, u.created_at,
               COALESCE(ur.role, 'student') AS role
        FROM users u
        LEFT JOIN user_roles ur ON ur.user_id = u.user_id
        WHERE COALESCE(ur.role, 'student') = 'student'";

if ($filter === "name") {
    $sql .= " AND u.full_name LIKE ?";
} elseif ($filter === "email") {
    $sql .= " AND u.email LIKE ?";
} elseif ($filter === "mobile") {
    $sql .= " AND u.mobile LIKE ?";
} elseif ($filter === "course") {
    $sql .= " AND u.course LIKE ?";
} else {
    $sql .= " AND (
        u.full_name LIKE ?
        OR u.email LIKE ?
        OR u.mobile LIKE ?
        OR u.course LIKE ?
    )";
}

$sql .= " ORDER BY u.user_id DESC";

$stmt = $conn->prepare($sql);

if ($stmt) {
    if ($filter === "all") {
        $stmt->bind_param(
            "ssss",
            $searchTerm,
            $searchTerm,
            $searchTerm,
            $searchTerm
        );
    } else {
        $stmt->bind_param("s", $searchTerm);
    }

    if ($stmt->execute()) {
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
    } else {
        $message = "Unable to retrieve student records.";
        $messageType = "error";
        error_log($stmt->error);
    }

    $stmt->close();
} else {
    $message = "Unable to prepare the search query.";
    $messageType = "error";
    error_log($conn->error);
}

$totalStudents = count($students);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students | StudentHub</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 25px 15px;
            color: #1e293b;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        header {
            background: #2563eb;
            color: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 22px;
        }

        header h1 {
            margin: 0 0 8px;
        }

        header p {
            margin: 0;
        }

        .top-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .button,
        button {
            display: inline-block;
            padding: 11px 15px;
            border: none;
            border-radius: 7px;
            background: #2563eb;
            color: white;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
        }

        .button:hover,
        button:hover {
            opacity: .88;
        }

        .secondary {
            background: #475569;
        }

        .danger {
            background: #dc2626;
        }

        .card {
            background: white;
            padding: 22px;
            margin-bottom: 22px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .06);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .06);
        }

        .stat-card p {
            color: #64748b;
            margin: 0 0 10px;
        }

        .stat-card h2 {
            color: #2563eb;
            margin: 0;
            font-size: 30px;
        }

        .search-form {
            display: grid;
            grid-template-columns: 2fr 1fr auto auto;
            gap: 12px;
            align-items: end;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
            background: white;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th,
        td {
            padding: 13px 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #eff6ff;
            color: #1e40af;
        }

        .message {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .role-badge {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            border-radius: 20px;
            padding: 5px 10px;
            font-size: 12px;
            font-weight: bold;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .actions form {
            margin: 0;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        footer {
            text-align: center;
            color: #64748b;
            padding: 15px;
        }

        @media (max-width: 750px) {
            .search-form {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 16px;
            }

            .actions {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <header>
        <h1>Student Management System</h1>
        <p>Manage registered StudentHub student accounts.</p>
    </header>

    <div class="top-actions">
        <a href="admin_dashboard.php" class="button">
            &#8592; Back to Admin Dashboard
        </a>

        <a href="Home.html" class="button secondary">
            Home
        </a>
    </div>

    <?php if ($message !== ""): ?>
        <div class="message <?= e($messageType) ?>">
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <div class="stats">
        <div class="stat-card">
            <p>Total Registered Students</p>
            <h2><?= $totalStudents ?></h2>
        </div>
    </div>

    <section class="card">
        <h2>Search Students</h2>

        <form method="GET" action="students.php" class="search-form">
            <div>
                <label for="search">Search</label>
                <input
                    type="search"
                    id="search"
                    name="search"
                    placeholder="Name, email, mobile or course"
                    value="<?= e($search) ?>"
                >
            </div>

            <div>
                <label for="filter">Search By</label>
                <select id="filter" name="filter">
                    <option value="all" <?= $filter === "all" ? "selected" : "" ?>>All Fields</option>
                    <option value="name" <?= $filter === "name" ? "selected" : "" ?>>Name</option>
                    <option value="email" <?= $filter === "email" ? "selected" : "" ?>>Email</option>
                    <option value="mobile" <?= $filter === "mobile" ? "selected" : "" ?>>Mobile</option>
                    <option value="course" <?= $filter === "course" ? "selected" : "" ?>>Course</option>
                </select>
            </div>

            <button type="submit">Search</button>

            <a href="students.php" class="button secondary">Reset</a>
        </form>
    </section>

    <section class="card">
        <h2>Student Records</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Role</th>
                        <th>Registered At</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (count($students) > 0): ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?= (int)$student["user_id"] ?></td>
                            <td><?= e($student["full_name"]) ?></td>
                            <td><?= e($student["email"]) ?></td>
                            <td><?= e($student["mobile"]) ?></td>
                            <td><?= e($student["course"]) ?></td>
                            <td><?= e($student["year"]) ?></td>
                            <td><span class="role-badge">Student</span></td>
                            <td><?= e($student["created_at"]) ?></td>
                            <td>
                                <div class="actions">
                                    <a
                                        class="button"
                                        href="admin_dashboard.php"
                                        title="Open dashboard to view full account details"
                                    >
                                        View
                                    </a>

                                    <form
                                        method="POST"
                                        action="students.php"
                                        onsubmit="return confirm('Delete this student account? This action cannot be undone.');"
                                    >
                                        <input type="hidden" name="action" value="delete">
                                        <input
                                            type="hidden"
                                            name="student_id"
                                            value="<?= (int)$student["user_id"] ?>"
                                        >
                                        <button type="submit" class="danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="empty">
                            No student accounts found.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</div>

<footer>
    &copy; 2026 StudentHub | Practical 14
</footer>

</body>
</html>

<?php
$conn->close();
?>

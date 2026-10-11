
<?php
require_once "auth.php";
requireRole("admin");
require_once "db.php";

$fullName = htmlspecialchars(
    $_SESSION["full_name"] ?? "Admin",
    ENT_QUOTES,
    "UTF-8"
);

$students = [];
$error = "";

$sql = "
    SELECT
        u.user_id,
        u.full_name,
        u.email,
        u.mobile,
        u.course,
        u.year,
        u.gender,
        u.created_at,
        COALESCE(ur.role, 'student') AS role
    FROM users u
    LEFT JOIN user_roles ur ON ur.user_id = u.user_id
    ORDER BY u.user_id DESC
";

$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
} else {
    error_log($conn->error);
    $error = "Unable to load account records.";
}

function e($value) {
    return htmlspecialchars(
        (string)($value ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | StudentHub</title>
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            margin: 0;
            background: #f8f9fa;
            color: #1e293b;
            font-family: Arial, sans-serif;
        }

        .admin-header {
            background: #2563eb;
            color: white;
            padding: 22px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .admin-header h1 {
            margin: 0;
            font-size: 25px;
        }

        .admin-header p {
            margin: 7px 0 0;
            color: white;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            border: 0;
            border-radius: 8px;
            padding: 11px 16px;
            text-decoration: none;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            font-family: inherit;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-light {
            background: white;
            color: #2563eb;
        }

        .btn-light:hover {
            background: #eff6ff;
        }

        .btn-danger {
            background: #dc2626;
            color: white;
        }

        .btn-danger:hover {
            background: #b91c1c;
        }

        .admin-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(190px, 1fr)
            );
            gap: 18px;
            margin-bottom: 24px;
        }

        .stat-card,
        .records-card {
            background: white;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, .07);
        }

        .stat-card p {
            color: #64748b;
            margin: 0 0 8px;
        }

        .stat-card h2 {
            margin: 0;
            font-size: 30px;
        }

        .records-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .records-heading h2 {
            margin: 0;
        }

        .search-box {
            width: 300px;
            max-width: 100%;
            padding: 11px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .table-wrap {
            overflow-x: auto;
            margin-top: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #eff6ff;
            color: #1e40af;
            font-size: 13px;
        }

        td {
            font-size: 14px;
        }

        .role-badge {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            border-radius: 20px;
            padding: 5px 9px;
            font-size: 12px;
            font-weight: bold;
        }

        .empty-message {
            padding: 20px;
            color: #64748b;
        }

        /* Fix: hidden modal must not be displayed by CSS. */
        .modal[hidden] {
            display: none !important;
        }

        .modal {
            position: fixed;
            inset: 0;
            z-index: 1000;
            background: rgba(15, 23, 42, .65);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 18px;
            box-sizing: border-box;
        }

        .modal-content {
            background: white;
            width: 100%;
            max-width: 850px;
            max-height: 85vh;
            overflow-y: auto;
            border-radius: 16px;
            padding: 25px;
            box-sizing: border-box;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .25);
        }

        .modal-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
        }

        .modal-top h2 {
            margin: 0;
            color: #2563eb;
        }

        .close-btn {
            border: 0;
            background: #eff6ff;
            color: #1e293b;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 20px;
            cursor: pointer;
        }

        .close-btn:hover {
            background: #dbeafe;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(210px, 1fr)
            );
            gap: 14px;
            margin: 22px 0;
        }

        .detail-item {
            background: #f8f9fa;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 13px;
            overflow-wrap: anywhere;
        }

        .detail-item small {
            display: block;
            color: #64748b;
            margin-bottom: 7px;
        }

        .detail-item strong {
            overflow-wrap: anywhere;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        body.modal-open {
            overflow: hidden;
        }

        @media (max-width: 600px) {
            .admin-header {
                padding: 20px;
            }

            .admin-container {
                padding: 0 12px;
            }

            .records-card,
            .stat-card {
                padding: 16px;
            }

            .search-box {
                width: 100%;
            }

            .modal-content {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

<header class="admin-header">
    <div>
        <h1>StudentHub Admin</h1>
        <p>Welcome, Admin <?php echo $fullName; ?>!</p>
    </div>

    <div class="header-actions">
        <button type="button" class="btn btn-light" id="openStudents">
            View Student Records
        </button>

        <a href="Home.html" class="btn btn-light">Home</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</header>

<main class="admin-container">

    <div class="stats">
        <section class="stat-card">
            <p>Total Accounts</p>
            <h2><?php echo count($students); ?></h2>
        </section>

        <section class="stat-card">
            <p>Student Accounts</p>
            <h2>
                <?php
                echo count(array_filter(
                    $students,
                    fn($s) => $s["role"] === "student"
                ));
                ?>
            </h2>
        </section>

        <section class="stat-card">
            <p>Admin Accounts</p>
            <h2>
                <?php
                echo count(array_filter(
                    $students,
                    fn($s) => $s["role"] === "admin"
                ));
                ?>
            </h2>
        </section>
    </div>

    <section class="records-card">
        <div class="records-heading">
            <div>
                <h2>Account Overview</h2>
                <p>View registered student and account details.</p>
            </div>

            <button type="button"
                    class="btn btn-primary"
                    id="openStudents2">
                Open Records
            </button>
        </div>

        <p>
            Open the records popup to search accounts and view individual profiles.
        </p>
    </section>

</main>

<!-- Student records popup -->
<div class="modal"
     id="studentsModal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modalTitle"
     hidden>

    <div class="modal-content">
        <div class="modal-top">
            <h2 id="modalTitle">Student &amp; User Records</h2>

            <button type="button"
                    class="close-btn"
                    id="closeStudents"
                    aria-label="Close popup">&times;</button>
        </div>

        <p>Search an account and select View Details to see its profile.</p>

        <input type="search"
               class="search-box"
               id="studentSearch"
               placeholder="Search name, email, course or role..."
               aria-label="Search accounts">

        <?php if ($error !== ""): ?>

            <p><?php echo e($error); ?></p>

        <?php else: ?>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody id="studentRows">
                    <?php foreach ($students as $student): ?>

                        <tr data-search="<?php echo e(strtolower(
                            $student["full_name"] . " " .
                            $student["email"] . " " .
                            $student["course"] . " " .
                            $student["role"]
                        )); ?>">

                            <td><?php echo e($student["full_name"]); ?></td>
                            <td><?php echo e($student["email"]); ?></td>
                            <td><?php echo e($student["course"]); ?></td>

                            <td>
                                <span class="role-badge">
                                    <?php echo e(ucfirst($student["role"])); ?>
                                </span>
                            </td>

                            <td>
                                <button
                                    type="button"
                                    class="btn btn-primary view-details"
                                    data-details="<?php
                                        echo e(json_encode([
                                            "id" => $student["user_id"],
                                            "name" => $student["full_name"],
                                            "email" => $student["email"],
                                            "mobile" => $student["mobile"],
                                            "course" => $student["course"],
                                            "year" => $student["year"],
                                            "gender" => $student["gender"],
                                            "created" => $student["created_at"],
                                            "role" => $student["role"]
                                        ], JSON_HEX_APOS |
                                           JSON_HEX_QUOT |
                                           JSON_HEX_TAG |
                                           JSON_HEX_AMP));
                                    ?>">
                                    View Details
                                </button>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                    </tbody>
                </table>

                <?php if (count($students) === 0): ?>
                    <p class="empty-message">No account records found.</p>
                <?php endif; ?>
            </div>

        <?php endif; ?>

        <div class="modal-footer">
            <button type="button"
                    class="btn btn-light"
                    id="closeStudentsBottom">
                Close
            </button>
        </div>
    </div>
</div>

<!-- Individual account details popup -->
<div class="modal"
     id="detailsModal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="detailsTitle"
     hidden>

    <div class="modal-content">
        <div class="modal-top">
            <h2 id="detailsTitle">Account Details</h2>

            <button type="button"
                    class="close-btn"
                    id="closeDetails"
                    aria-label="Close popup">&times;</button>
        </div>

        <div class="detail-grid" id="detailsGrid"></div>

        <div class="modal-footer">
            <button type="button"
                    class="btn btn-primary"
                    id="backToRecords">
                Back to Records
            </button>
        </div>
    </div>
</div>

<script>
"use strict";

const studentsModal = document.getElementById("studentsModal");
const detailsModal = document.getElementById("detailsModal");

function showModal(modal) {
    modal.hidden = false;
    document.body.classList.add("modal-open");
}

function hideModal(modal) {
    modal.hidden = true;

    if (studentsModal.hidden && detailsModal.hidden) {
        document.body.classList.remove("modal-open");
    }
}

function openRecords() {
    showModal(studentsModal);
}

document.getElementById("openStudents")
    .addEventListener("click", openRecords);

document.getElementById("openStudents2")
    .addEventListener("click", openRecords);

document.getElementById("closeStudents")
    .addEventListener("click", () => hideModal(studentsModal));

document.getElementById("closeStudentsBottom")
    .addEventListener("click", () => hideModal(studentsModal));

function returnToRecords() {
    hideModal(detailsModal);
    showModal(studentsModal);
}

document.getElementById("closeDetails")
    .addEventListener("click", returnToRecords);

document.getElementById("backToRecords")
    .addEventListener("click", returnToRecords);

document.getElementById("studentSearch")
    .addEventListener("input", function () {
        const query = this.value.toLowerCase().trim();

        document.querySelectorAll("#studentRows tr").forEach(row => {
            row.hidden = !row.dataset.search.includes(query);
        });
    });

document.querySelectorAll(".view-details").forEach(button => {
    button.addEventListener("click", () => {
        let data;

        try {
            data = JSON.parse(button.getAttribute("data-details"));
        } catch (error) {
            alert("Unable to read this account's details.");
            return;
        }

        const fields = [
            ["User ID", data.id],
            ["Full Name", data.name],
            ["Email", data.email],
            ["Mobile", data.mobile],
            ["Course", data.course],
            ["Year", data.year],
            ["Gender", data.gender],
            ["Account Created", data.created],
            ["Role", data.role]
        ];

        const grid = document.getElementById("detailsGrid");
        grid.replaceChildren();

        fields.forEach(([label, value]) => {
            const item = document.createElement("div");
            item.className = "detail-item";

            const small = document.createElement("small");
            small.textContent = label;

            const strong = document.createElement("strong");
            strong.textContent =
                value === null || value === ""
                    ? "Not provided"
                    : String(value);

            item.append(small, strong);
            grid.appendChild(item);
        });

        hideModal(studentsModal);
        showModal(detailsModal);
    });
});

document.addEventListener("keydown", event => {
    if (event.key === "Escape") {
        if (!detailsModal.hidden) {
            returnToRecords();
        } else if (!studentsModal.hidden) {
            hideModal(studentsModal);
        }
    }
});

// Open student records automatically after admin login.
openRecords();
</script>

</body>
</html>

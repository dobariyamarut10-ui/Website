<?php
/**
 * Practical 13: PHP JSON API Endpoint for Events and Students
 * Provides RESTful CRUD operations (GET, POST, PUT, DELETE) returning JSON.
 */

// Enable error logging while ensuring clean JSON output
error_reporting(E_ALL);
ini_set('display_errors', '0');

// Set JSON headers and CORS headers
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle preflight OPTIONS request
if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

require_once "db.php";

/**
 * Helper to send JSON responses and terminate
 */
function sendJsonResponse(int $statusCode, bool $success, string $message, $data = null)
{
    http_response_code($statusCode);
    $response = [
        "success" => $success,
        "message" => $message
    ];
    if ($data !== null) {
        $response["data"] = $data;
    }
    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// Determine HTTP method (supporting overrides via header or query/body param)
$method = $_SERVER["REQUEST_METHOD"];
if (isset($_SERVER["HTTP_X_HTTP_METHOD_OVERRIDE"])) {
    $method = strtoupper($_SERVER["HTTP_X_HTTP_METHOD_OVERRIDE"]);
}

// Parse request payload
$rawInput = file_get_contents("php://input");
$inputData = [];
if (!empty($rawInput)) {
    $decoded = json_decode($rawInput, true);
    if (is_array($decoded)) {
        $inputData = $decoded;
    }
}
// Merge with $_POST for form-data / x-www-form-urlencoded
if (!empty($_POST)) {
    $inputData = array_merge($inputData, $_POST);
}

// Allow method override via _method or action parameter
if (isset($inputData["_method"])) {
    $method = strtoupper($inputData["_method"]);
} elseif (isset($_GET["_method"])) {
    $method = strtoupper($_GET["_method"]);
} elseif (isset($inputData["action"])) {
    if (strtolower($inputData["action"]) === "update") {
        $method = "PUT";
    } elseif (strtolower($inputData["action"]) === "delete") {
        $method = "DELETE";
    }
}

// Determine entity: default is "events", can also be "students"
$entity = "events";
if (isset($_GET["entity"]) && strtolower($_GET["entity"]) === "students") {
    $entity = "students";
} elseif (isset($inputData["entity"]) && strtolower($inputData["entity"]) === "students") {
    $entity = "students";
}

// Route request to appropriate entity handler
if ($entity === "students") {
    handleStudentsApi($conn, $method, $inputData);
} else {
    handleEventsApi($conn, $method, $inputData);
}

/* =========================================================================
   EVENTS API HANDLER (CRUD)
   ========================================================================= */
function handleEventsApi($conn, string $method, array $inputData)
{
    switch ($method) {
        case "GET":
            // Check if requesting single event
            $id = isset($_GET["id"]) ? (int)$_GET["id"] : (isset($inputData["event_id"]) ? (int)$inputData["event_id"] : 0);

            if ($id > 0) {
                $stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $result = $stmt->get_result();
                $event = $result->fetch_assoc();
                $stmt->close();

                if ($event) {
                    // Normalize venue field
                    if (empty($event["event_venue"]) && !empty($event["venue"])) {
                        $event["event_venue"] = $event["venue"];
                    }
                    sendJsonResponse(200, true, "Event fetched successfully.", $event);
                } else {
                    sendJsonResponse(404, false, "Event not found with ID " . $id);
                }
            } else {
                // Fetch all events, with optional search filter
                $search = trim($_GET["search"] ?? "");
                if ($search !== "") {
                    $like = "%" . $search . "%";
                    $stmt = $conn->prepare("SELECT * FROM events WHERE event_name LIKE ? OR event_venue LIKE ? OR venue LIKE ? OR event_description LIKE ? ORDER BY event_id DESC");
                    $stmt->bind_param("ssss", $like, $like, $like, $like);
                    $stmt->execute();
                    $result = $stmt->get_result();
                } else {
                    $sql = "SELECT * FROM events ORDER BY event_id DESC";
                    $result = $conn->query($sql);
                }

                if (!$result) {
                    sendJsonResponse(500, false, "Failed to retrieve events from database: " . $conn->error);
                }

                $events = [];
                while ($row = $result->fetch_assoc()) {
                    if (empty($row["event_venue"]) && !empty($row["venue"])) {
                        $row["event_venue"] = $row["venue"];
                    }
                    $events[] = $row;
                }

                if (isset($stmt)) {
                    $stmt->close();
                }

                sendJsonResponse(200, true, "Events retrieved successfully.", $events);
            }
            break;

        case "POST":
            // CREATE a new event
            $name = trim($inputData["event_name"] ?? "");
            $date = trim($inputData["event_date"] ?? "");
            $time = trim($inputData["event_time"] ?? "");
            $venue = trim($inputData["event_venue"] ?? ($inputData["venue"] ?? ""));
            $description = trim($inputData["event_description"] ?? "");

            // Validation
            if (empty($name)) {
                sendJsonResponse(400, false, "Event name is required.");
            }
            if (empty($date)) {
                sendJsonResponse(400, false, "Event date is required.");
            }
            if (empty($venue)) {
                sendJsonResponse(400, false, "Event venue is required.");
            }

            // Standardize empty time to NULL if needed, or format
            $timeVal = !empty($time) ? $time : null;
            $descVal = !empty($description) ? $description : null;

            $stmt = $conn->prepare(
                "INSERT INTO events (event_name, event_date, event_time, event_venue, venue, event_description) VALUES (?, ?, ?, ?, ?, ?)"
            );
            if (!$stmt) {
                sendJsonResponse(500, false, "Failed to prepare insert query: " . $conn->error);
            }

            $stmt->bind_param("ssssss", $name, $date, $timeVal, $venue, $venue, $descVal);

            if ($stmt->execute()) {
                $newId = $stmt->insert_id;
                $stmt->close();

                sendJsonResponse(201, true, "Event created successfully.", [
                    "event_id" => $newId,
                    "event_name" => $name,
                    "event_date" => $date,
                    "event_time" => $timeVal,
                    "event_venue" => $venue,
                    "venue" => $venue,
                    "event_description" => $descVal
                ]);
            } else {
                $errorMsg = $stmt->error;
                $stmt->close();
                sendJsonResponse(500, false, "Failed to create event: " . $errorMsg);
            }
            break;

        case "PUT":
            // UPDATE an existing event
            $eventId = isset($inputData["event_id"]) ? (int)$inputData["event_id"] : (isset($_GET["id"]) ? (int)$_GET["id"] : 0);
            $name = trim($inputData["event_name"] ?? "");
            $date = trim($inputData["event_date"] ?? "");
            $time = trim($inputData["event_time"] ?? "");
            $venue = trim($inputData["event_venue"] ?? ($inputData["venue"] ?? ""));
            $description = trim($inputData["event_description"] ?? "");

            if ($eventId <= 0) {
                sendJsonResponse(400, false, "Valid event_id is required for update.");
            }
            if (empty($name)) {
                sendJsonResponse(400, false, "Event name is required.");
            }
            if (empty($date)) {
                sendJsonResponse(400, false, "Event date is required.");
            }
            if (empty($venue)) {
                sendJsonResponse(400, false, "Event venue is required.");
            }

            // Check if record exists
            $checkStmt = $conn->prepare("SELECT event_id FROM events WHERE event_id = ?");
            $checkStmt->bind_param("i", $eventId);
            $checkStmt->execute();
            $exists = $checkStmt->get_result()->fetch_assoc();
            $checkStmt->close();

            if (!$exists) {
                sendJsonResponse(404, false, "Event with ID " . $eventId . " does not exist.");
            }

            $timeVal = !empty($time) ? $time : null;
            $descVal = !empty($description) ? $description : null;

            $stmt = $conn->prepare(
                "UPDATE events SET event_name = ?, event_date = ?, event_time = ?, event_venue = ?, venue = ?, event_description = ? WHERE event_id = ?"
            );
            if (!$stmt) {
                sendJsonResponse(500, false, "Failed to prepare update statement: " . $conn->error);
            }

            $stmt->bind_param("ssssssi", $name, $date, $timeVal, $venue, $venue, $descVal, $eventId);

            if ($stmt->execute()) {
                $stmt->close();
                sendJsonResponse(200, true, "Event updated successfully.", [
                    "event_id" => $eventId,
                    "event_name" => $name,
                    "event_date" => $date,
                    "event_time" => $timeVal,
                    "event_venue" => $venue,
                    "venue" => $venue,
                    "event_description" => $descVal
                ]);
            } else {
                $errorMsg = $stmt->error;
                $stmt->close();
                sendJsonResponse(500, false, "Failed to update event: " . $errorMsg);
            }
            break;

        case "DELETE":
            // DELETE an event
            $eventId = isset($_GET["id"]) ? (int)$_GET["id"] : (isset($inputData["event_id"]) ? (int)$inputData["event_id"] : (isset($inputData["id"]) ? (int)$inputData["id"] : 0));

            if ($eventId <= 0) {
                sendJsonResponse(400, false, "Valid event ID is required for deletion.");
            }

            // Verify existence
            $checkStmt = $conn->prepare("SELECT event_name FROM events WHERE event_id = ?");
            $checkStmt->bind_param("i", $eventId);
            $checkStmt->execute();
            $existing = $checkStmt->get_result()->fetch_assoc();
            $checkStmt->close();

            if (!$existing) {
                sendJsonResponse(404, false, "Event not found with ID " . $eventId);
            }

            // Use transaction to delete dependent registrations first to satisfy foreign key constraints
            $conn->begin_transaction();
            try {
                $delReg = $conn->prepare("DELETE FROM registrations WHERE event_id = ?");
                $delReg->bind_param("i", $eventId);
                $delReg->execute();
                $delReg->close();

                $delEvent = $conn->prepare("DELETE FROM events WHERE event_id = ?");
                $delEvent->bind_param("i", $eventId);
                $delEvent->execute();
                $affected = $delEvent->affected_rows;
                $delEvent->close();

                $conn->commit();

                if ($affected > 0) {
                    sendJsonResponse(200, true, "Event '" . $existing["event_name"] . "' deleted successfully.", [
                        "deleted_id" => $eventId
                    ]);
                } else {
                    sendJsonResponse(500, false, "Event could not be deleted.");
                }
            } catch (Exception $e) {
                $conn->rollback();
                sendJsonResponse(500, false, "Database error during deletion: " . $e->getMessage());
            }
            break;

        default:
            sendJsonResponse(405, false, "Method " . $method . " not allowed.");
            break;
    }
}

/* =========================================================================
   STUDENTS API HANDLER (CRUD)
   ========================================================================= */
function handleStudentsApi($conn, string $method, array $inputData)
{
    switch ($method) {
        case "GET":
            $id = isset($_GET["id"]) ? (int)$_GET["id"] : (isset($inputData["student_id"]) ? (int)$inputData["student_id"] : 0);

            if ($id > 0) {
                $stmt = $conn->prepare("SELECT student_id, full_name, email, mobile FROM students WHERE student_id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $student = $stmt->get_result()->fetch_assoc();
                $stmt->close();

                if ($student) {
                    sendJsonResponse(200, true, "Student details retrieved.", $student);
                } else {
                    sendJsonResponse(404, false, "Student not found with ID " . $id);
                }
            } else {
                $search = trim($_GET["search"] ?? "");
                if ($search !== "") {
                    $like = "%" . $search . "%";
                    $stmt = $conn->prepare("SELECT student_id, full_name, email, mobile FROM students WHERE full_name LIKE ? OR email LIKE ? OR mobile LIKE ? ORDER BY student_id DESC");
                    $stmt->bind_param("sss", $like, $like, $like);
                    $stmt->execute();
                    $result = $stmt->get_result();
                } else {
                    $result = $conn->query("SELECT student_id, full_name, email, mobile FROM students ORDER BY student_id DESC");
                }

                if (!$result) {
                    sendJsonResponse(500, false, "Failed to retrieve students: " . $conn->error);
                }

                $students = [];
                while ($row = $result->fetch_assoc()) {
                    $students[] = $row;
                }

                if (isset($stmt)) {
                    $stmt->close();
                }

                sendJsonResponse(200, true, "Students list retrieved.", $students);
            }
            break;

        case "POST":
            $fullName = trim($inputData["full_name"] ?? "");
            $email = trim($inputData["email"] ?? "");
            $mobile = trim($inputData["mobile"] ?? "");

            if (empty($fullName) || empty($email) || empty($mobile)) {
                sendJsonResponse(400, false, "All fields (full_name, email, mobile) are required.");
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                sendJsonResponse(400, false, "Please enter a valid email address.");
            }
            if (!preg_match('/^[0-9]{10}$/', $mobile)) {
                sendJsonResponse(400, false, "Mobile number must be exactly 10 digits.");
            }

            $stmt = $conn->prepare("INSERT INTO students (full_name, email, mobile) VALUES (?, ?, ?)");
            if (!$stmt) {
                sendJsonResponse(500, false, "Database error: " . $conn->error);
            }
            $stmt->bind_param("sss", $fullName, $email, $mobile);

            if ($stmt->execute()) {
                $newId = $stmt->insert_id;
                $stmt->close();
                sendJsonResponse(201, true, "Student added successfully.", [
                    "student_id" => $newId,
                    "full_name" => $fullName,
                    "email" => $email,
                    "mobile" => $mobile
                ]);
            } else {
                $err = $stmt->error;
                $errno = $stmt->errno;
                $stmt->close();
                if ($errno === 1062) {
                    sendJsonResponse(409, false, "A student with this email already exists.");
                } else {
                    sendJsonResponse(500, false, "Failed to add student: " . $err);
                }
            }
            break;

        case "PUT":
            $studentId = isset($inputData["student_id"]) ? (int)$inputData["student_id"] : (isset($_GET["id"]) ? (int)$_GET["id"] : 0);
            $fullName = trim($inputData["full_name"] ?? "");
            $email = trim($inputData["email"] ?? "");
            $mobile = trim($inputData["mobile"] ?? "");

            if ($studentId <= 0) {
                sendJsonResponse(400, false, "Valid student_id is required for update.");
            }
            if (empty($fullName) || empty($email) || empty($mobile)) {
                sendJsonResponse(400, false, "All fields (full_name, email, mobile) are required.");
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                sendJsonResponse(400, false, "Please enter a valid email address.");
            }
            if (!preg_match('/^[0-9]{10}$/', $mobile)) {
                sendJsonResponse(400, false, "Mobile number must be exactly 10 digits.");
            }

            // Check existence
            $chk = $conn->prepare("SELECT student_id FROM students WHERE student_id = ?");
            $chk->bind_param("i", $studentId);
            $chk->execute();
            $exists = $chk->get_result()->fetch_assoc();
            $chk->close();

            if (!$exists) {
                sendJsonResponse(404, false, "Student with ID " . $studentId . " not found.");
            }

            $stmt = $conn->prepare("UPDATE students SET full_name = ?, email = ?, mobile = ? WHERE student_id = ?");
            $stmt->bind_param("sssi", $fullName, $email, $mobile, $studentId);

            if ($stmt->execute()) {
                $stmt->close();
                sendJsonResponse(200, true, "Student updated successfully.", [
                    "student_id" => $studentId,
                    "full_name" => $fullName,
                    "email" => $email,
                    "mobile" => $mobile
                ]);
            } else {
                $err = $stmt->error;
                $errno = $stmt->errno;
                $stmt->close();
                if ($errno === 1062) {
                    sendJsonResponse(409, false, "Another student is already using this email.");
                } else {
                    sendJsonResponse(500, false, "Failed to update student: " . $err);
                }
            }
            break;

        case "DELETE":
            $studentId = isset($_GET["id"]) ? (int)$_GET["id"] : (isset($inputData["student_id"]) ? (int)$inputData["student_id"] : (isset($inputData["id"]) ? (int)$inputData["id"] : 0));

            if ($studentId <= 0) {
                sendJsonResponse(400, false, "Valid student ID is required for deletion.");
            }

            $chk = $conn->prepare("SELECT full_name FROM students WHERE student_id = ?");
            $chk->bind_param("i", $studentId);
            $chk->execute();
            $existing = $chk->get_result()->fetch_assoc();
            $chk->close();

            if (!$existing) {
                sendJsonResponse(404, false, "Student with ID " . $studentId . " not found.");
            }

            $conn->begin_transaction();
            try {
                // Delete dependent registrations first
                $delReg = $conn->prepare("DELETE FROM registrations WHERE student_id = ?");
                $delReg->bind_param("i", $studentId);
                $delReg->execute();
                $delReg->close();

                $delStd = $conn->prepare("DELETE FROM students WHERE student_id = ?");
                $delStd->bind_param("i", $studentId);
                $delStd->execute();
                $affected = $delStd->affected_rows;
                $delStd->close();

                $conn->commit();

                if ($affected > 0) {
                    sendJsonResponse(200, true, "Student '" . $existing["full_name"] . "' deleted successfully.", [
                        "deleted_id" => $studentId
                    ]);
                } else {
                    sendJsonResponse(500, false, "Student could not be deleted.");
                }
            } catch (Exception $e) {
                $conn->rollback();
                sendJsonResponse(500, false, "Database error during deletion: " . $e->getMessage());
            }
            break;

        default:
            sendJsonResponse(405, false, "Method " . $method . " not allowed.");
            break;
    }
}
?>

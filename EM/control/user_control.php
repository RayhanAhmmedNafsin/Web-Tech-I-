<?php
/**
 * User Portal Controller
 * Features: Profile completion check, Submit employee registration request,
 *           Track approval status, Contact administrator.
 */

require_once __DIR__ . "/../model/db.php";
require_once __DIR__ . "/helpers.php";

requireUser();

$userId = (int) $_SESSION["user_id"];
$mydb = new mydb();
$user = null;
$departments = [];
$requests = [];
$messages = [];
$reqErrors = [];
$msgErrors = [];
$dbError = "";

$conn = null;
try {
    $conn = $mydb->openConn();
    $user = $mydb->getUserById($conn, $userId);
    $departments = $mydb->getAllDepartments($conn);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (!verifyCsrf()) {
            flashSet("error", "Invalid security token. Please try again.");
            header("Location: ../view/user_dashboard.php");
            exit;
        }

        $action = $_POST["action"] ?? "";

        // Submit employee registration request
        if ($action === "submit_request") {
            $deptIdRaw = trim($_POST["department_id"] ?? "");
            $designation = trim($_POST["designation"] ?? "");
            $experience = trim($_POST["experience"] ?? "");
            $reason = trim($_POST["reason"] ?? "");

            if ($designation === "") {
                $reqErrors["designation"] = "Please enter the desired designation / position.";
            }
            if ($reason === "" || strlen($reason) < 10) {
                $reqErrors["reason"] = "Please provide a brief note (at least 10 characters).";
            }

            if (empty($reqErrors)) {
                $deptInt = ($deptIdRaw !== "" && ctype_digit($deptIdRaw)) ? (int) $deptIdRaw : null;
                $mydb->createEmployeeRequest($conn, $userId, $deptInt, $designation, $experience, $reason);
                $mydb->logActivity($conn, $userId, "Employee Request", "Submitted employee registration request for " . $designation . ".");
                flashSet("success", "Your employee registration request has been submitted for Admin approval.");
                header("Location: ../view/user_dashboard.php#requests");
                exit;
            }
        }

        // Contact Administrator
        if ($action === "contact_admin") {
            $subject = trim($_POST["subject"] ?? "");
            $body = trim($_POST["message"] ?? "");

            if ($subject === "" || strlen($subject) < 3) {
                $msgErrors["subject"] = "Subject must be at least 3 characters.";
            }
            if ($body === "" || strlen($body) < 10) {
                $msgErrors["message"] = "Message must be at least 10 characters.";
            }

            if (empty($msgErrors)) {
                $mydb->createContactMessage($conn, $userId, $subject, $body);
                $mydb->logActivity($conn, $userId, "Contact Admin", "Sent message to admin: " . $subject);
                flashSet("success", "Your message has been sent to the Administrator.");
                header("Location: ../view/user_dashboard.php#contact");
                exit;
            }
        }
    }

    $requests = $mydb->getEmployeeRequestsByUser($conn, $userId);
    $messages = $mydb->getContactMessagesByUser($conn, $userId);
} catch (Throwable $ex) {
    $msg = $ex->getMessage();
    if (stripos($msg, "doesn't exist") !== false) {
        $dbError = "New tables are missing. Please visit http://localhost/EM/setup_db.php once to update your database.";
    } else {
        $dbError = "Unable to load user data. Verify MySQL is running.";
    }
} finally {
    $mydb->closeConn($conn);
}

// Compute profile completeness percentage
$profileChecks = [
    !empty($user["name"]),
    !empty($user["email"]),
    !empty($user["phone"]),
    !empty($user["gender"]),
    !empty($user["designation"]),
    !empty($user["filename"]),
];
$profilePct = (int) round((count(array_filter($profileChecks)) / count($profileChecks)) * 100);

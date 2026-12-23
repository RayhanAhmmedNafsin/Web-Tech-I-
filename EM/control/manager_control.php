<?php
/**
 * Manager Portal Controller (Department-Scoped Dashboard, Team & Task CRUD)
 */

require_once __DIR__ . "/../model/db.php";
require_once __DIR__ . "/helpers.php";

requireManager();

$managerId = (int) $_SESSION["user_id"];
$deptId = (int) ($_SESSION["department_id"] ?? 0);
$deptName = $_SESSION["department_name"] ?? "Unassigned";

$mydb = new mydb();
$teamMembers = [];
$tasks = [];
$taskStats = ["total" => 0, "pending" => 0, "in_progress" => 0, "completed" => 0];
$filterStatus = trim($_GET["status"] ?? "");
if ($filterStatus !== "" && !in_array($filterStatus, EMS_TASK_STATUSES, true)) {
    $filterStatus = "";
}
$errors = [];

$conn = null;
try {
    $conn = $mydb->openConn();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (!verifyCsrf()) {
            flashSet("error", "Invalid security token. Please try again.");
            header("Location: ../view/manager_tasks.php");
            exit;
        }

        $action = $_POST["action"] ?? "";

        if ($action === "create_task") {
            $title = trim($_POST["title"] ?? "");
            $description = trim($_POST["description"] ?? "");
            $assignedTo = (int) ($_POST["assigned_to"] ?? 0);
            $priority = trim($_POST["priority"] ?? "medium");
            $dueDate = trim($_POST["due_date"] ?? "");

            if ($title === "" || strlen($title) < 3) {
                $errors["title"] = "Task title must be at least 3 characters.";
            }
            if (!in_array($priority, EMS_TASK_PRIORITIES, true)) {
                $priority = "medium";
            }
            if ($dueDate !== "" && !preg_match("/^\d{4}-\d{2}-\d{2}$/", $dueDate)) {
                $errors["due_date"] = "Use valid date format (YYYY-MM-DD).";
            }

            if (empty($errors) && $deptId > 0) {
                $assigneeVal = $assignedTo > 0 ? $assignedTo : null;
                $dueVal = $dueDate !== "" ? $dueDate : null;
                $mydb->createTask($conn, $title, $description, $assigneeVal, $managerId, $deptId, $priority, $dueVal);
                $mydb->logActivity($conn, $managerId, "Task Created", "Created task \"" . $title . "\" in " . $deptName . ".");
                flashSet("success", "Task \"" . $title . "\" assigned successfully.");
                header("Location: ../view/manager_tasks.php");
                exit;
            }
        }

        if ($action === "update_status") {
            $taskId = (int) ($_POST["task_id"] ?? 0);
            $newStatus = trim($_POST["status"] ?? "");
            if ($taskId > 0 && in_array($newStatus, EMS_TASK_STATUSES, true)) {
                $mydb->updateTaskStatus($conn, $taskId, $deptId, $newStatus);
                $mydb->logActivity($conn, $managerId, "Task Updated", "Changed task #" . $taskId . " status to " . $newStatus . ".");
                flashSet("success", "Task status updated.");
            }
            header("Location: ../view/manager_tasks.php");
            exit;
        }

        if ($action === "delete_task") {
            $taskId = (int) ($_POST["task_id"] ?? 0);
            if ($taskId > 0) {
                $mydb->deleteTask($conn, $taskId, $deptId);
                $mydb->logActivity($conn, $managerId, "Task Deleted", "Deleted task #" . $taskId . ".");
                flashSet("success", "Task deleted.");
            }
            header("Location: ../view/manager_tasks.php");
            exit;
        }
    }

    if ($deptId > 0) {
        $teamMembers = $mydb->getAllUsers($conn, "", "", $deptId, "");
        $tasks = $mydb->getTasksByDepartment($conn, $deptId, $filterStatus);
        $taskStats = $mydb->getTaskStatsByDepartment($conn, $deptId);
    }
} catch (Throwable $ex) {
    $msg = $ex->getMessage();
    if (stripos($msg, "tasks") !== false && stripos($msg, "doesn't exist") !== false) {
        $errors["general"] = "The \"tasks\" table is missing. Please re-import database.sql in phpMyAdmin.";
    } else {
        $errors["general"] = "Database error occurred. Please check MySQL.";
    }
} finally {
    $mydb->closeConn($conn);
}

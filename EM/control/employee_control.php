<?php
/**
 * Employee Portal Controller (Dashboard & Assigned Tasks)
 */

require_once __DIR__ . "/../model/db.php";
require_once __DIR__ . "/helpers.php";

requireEmployee();

$employeeId = (int) $_SESSION["user_id"];
$mydb = new mydb();
$employee = null;
$tasks = [];
$taskStats = ["total" => 0, "pending" => 0, "in_progress" => 0, "completed" => 0];
$filterStatus = trim($_GET["status"] ?? "");
if ($filterStatus !== "" && !in_array($filterStatus, EMS_TASK_STATUSES, true)) {
    $filterStatus = "";
}
$dbError = "";

$conn = null;
try {
    $conn = $mydb->openConn();

    if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "update_status") {
        if (!verifyCsrf()) {
            flashSet("error", "Invalid security token. Please try again.");
            header("Location: ../view/employee_dashboard.php");
            exit;
        }
        $taskId = (int) ($_POST["task_id"] ?? 0);
        $newStatus = trim($_POST["status"] ?? "");
        if ($taskId > 0 && in_array($newStatus, EMS_TASK_STATUSES, true)) {
            $mydb->updateTaskStatusByAssignee($conn, $taskId, $employeeId, $newStatus);
            $mydb->logActivity($conn, $employeeId, "Task Progress", "Updated task #" . $taskId . " to " . $newStatus . ".");
            flashSet("success", "Task status updated to " . str_replace("_", " ", $newStatus) . ".");
        }
        header("Location: ../view/employee_dashboard.php");
        exit;
    }

    $employee = $mydb->getUserById($conn, $employeeId);
    $allMyTasks = $mydb->getTasksByAssignee($conn, $employeeId);
    foreach ($allMyTasks as $t) {
        $taskStats["total"]++;
        if (isset($taskStats[$t["status"]])) {
            $taskStats[$t["status"]]++;
        }
    }
    $tasks = $filterStatus !== "" ? $mydb->getTasksByAssignee($conn, $employeeId, $filterStatus) : $allMyTasks;
} catch (Throwable $ex) {
    $msg = $ex->getMessage();
    if (stripos($msg, "tasks") !== false && stripos($msg, "doesn't exist") !== false) {
        $dbError = "The \"tasks\" table is missing. Please re-import database.sql in phpMyAdmin.";
    } else {
        $dbError = "Unable to load employee data. Verify MySQL is running.";
    }
} finally {
    $mydb->closeConn($conn);
}

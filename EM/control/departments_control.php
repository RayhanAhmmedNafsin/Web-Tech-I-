<?php
/**
 * Department CRUD Controller (Admin Role)
 */

require_once __DIR__ . "/../model/db.php";
require_once __DIR__ . "/helpers.php";

requireAdmin();

$mydb = new mydb();
$departments = [];
$editingDept = null;
$errors = [];

$formCode = "";
$formName = "";
$formDesc = "";
$editId = (int) ($_GET["edit"] ?? 0);

$conn = null;
try {
    $conn = $mydb->openConn();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (!verifyCsrf()) {
            flashSet("error", "Invalid security token. Please try again.");
            header("Location: ../view/departments.php");
            exit;
        }

        $action = $_POST["action"] ?? "";

        if ($action === "delete") {
            $deptId = (int) ($_POST["dept_id"] ?? 0);
            $dept = $mydb->getDepartmentById($conn, $deptId);
            if (!$dept) {
                flashSet("error", "Department not found.");
            } else {
                $empCount = $mydb->countEmployeesInDepartment($conn, $deptId);
                if ($empCount > 0) {
                    flashSet("error", "Cannot delete \"" . $dept["name"] . "\" because " . $empCount . " employee(s) are assigned to it.");
                } else {
                    $mydb->deleteDepartment($conn, $deptId);
                    $mydb->logActivity($conn, (int) $_SESSION["user_id"], "Department Deleted", "Deleted department " . $dept["name"] . " (" . $dept["code"] . ").");
                    flashSet("success", "Department \"" . $dept["name"] . "\" deleted.");
                }
            }
            header("Location: ../view/departments.php");
            exit;
        }

        if ($action === "save") {
            $editId = (int) ($_POST["dept_id"] ?? 0);
            $formCode = strtoupper(trim($_POST["code"] ?? ""));
            $formName = trim($_POST["name"] ?? "");
            $formDesc = trim($_POST["description"] ?? "");

            if ($formCode === "") {
                $errors["code"] = "Department code is required.";
            } elseif (!preg_match("/^[A-Z0-9_-]{2,15}$/", $formCode)) {
                $errors["code"] = "Code must be 2–15 uppercase letters/numbers.";
            }

            if ($formName === "") {
                $errors["name"] = "Department name is required.";
            } elseif (strlen($formName) < 2 || strlen($formName) > 100) {
                $errors["name"] = "Name must be between 2 and 100 characters.";
            }

            if (empty($errors) && $mydb->departmentExists($conn, $formCode, $formName, $editId)) {
                $errors["code"] = "A department with this code or name already exists.";
            }

            if (empty($errors)) {
                if ($editId > 0) {
                    $mydb->updateDepartment($conn, $editId, $formCode, $formName, $formDesc);
                    $mydb->logActivity($conn, (int) $_SESSION["user_id"], "Department Updated", "Updated department " . $formName . " (" . $formCode . ").");
                    flashSet("success", "Department \"" . $formName . "\" updated.");
                } else {
                    $mydb->createDepartment($conn, $formCode, $formName, $formDesc);
                    $mydb->logActivity($conn, (int) $_SESSION["user_id"], "Department Added", "Added department " . $formName . " (" . $formCode . ").");
                    flashSet("success", "Department \"" . $formName . "\" added.");
                }
                header("Location: ../view/departments.php");
                exit;
            }
        }
    }

    if ($editId > 0 && empty($errors)) {
        $editingDept = $mydb->getDepartmentById($conn, $editId);
        if ($editingDept) {
            $formCode = $editingDept["code"];
            $formName = $editingDept["name"];
            $formDesc = $editingDept["description"];
        }
    } elseif ($editId > 0) {
        $editingDept = ["id" => $editId];
    }

    $departments = $mydb->getAllDepartments($conn);
} catch (Throwable $ex) {
    $errors["general"] = "Database error occurred. Please check your MySQL connection.";
} finally {
    $mydb->closeConn($conn);
}

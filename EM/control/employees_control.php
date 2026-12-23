<?php
/**
 * Employee CRUD Controller (Admin Role)
 */

require_once __DIR__ . "/../model/db.php";
require_once __DIR__ . "/helpers.php";

requireAdmin();

$mydb = new mydb();

// ------------------------------------------------------------------
// Handle POST actions (Delete, Toggle Status, Create, Update)
// ------------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "delete" || $action === "toggle_status") {
        if (!verifyCsrf()) {
            flashSet("error", "Invalid security token. Please try again.");
            header("Location: ../view/employees.php");
            exit;
        }

        $targetId = (int) ($_POST["user_id"] ?? 0);
        if ($targetId <= 0) {
            flashSet("error", "Invalid employee selected.");
            header("Location: ../view/employees.php");
            exit;
        }

        $conn = null;
        try {
            $conn = $mydb->openConn();
            $target = $mydb->getUserById($conn, $targetId);
            if (!$target) {
                flashSet("error", "Employee record not found.");
            } elseif ($action === "delete") {
                if ($targetId === (int) $_SESSION["user_id"]) {
                    flashSet("error", "You cannot delete your own active Admin account.");
                } else {
                    deleteUploadedPhoto($target["filename"]);
                    $mydb->deleteUserById($conn, $targetId);
                    $mydb->logActivity($conn, (int) $_SESSION["user_id"], "Employee Deleted", "Deleted " . $target["name"] . " (" . $target["emp_id"] . ").");
                    flashSet("success", "Employee " . $target["name"] . " has been deleted.");
                }
            } elseif ($action === "toggle_status") {
                if ($targetId === (int) $_SESSION["user_id"]) {
                    flashSet("error", "You cannot deactivate your own active Admin account.");
                } else {
                    $newStatus = $target["status"] === "active" ? "inactive" : "active";
                    $mydb->toggleUserStatus($conn, $targetId, $newStatus);
                    $mydb->logActivity($conn, (int) $_SESSION["user_id"], "Status Updated", "Changed " . $target["name"] . " (" . $target["emp_id"] . ") to " . $newStatus . ".");
                    flashSet("success", $target["name"] . " is now " . $newStatus . ".");
                }
            }
        } catch (Throwable $ex) {
            flashSet("error", "Action failed due to a database error.");
        } finally {
            $mydb->closeConn($conn);
        }

        header("Location: ../view/employees.php");
        exit;
    }
}

// ------------------------------------------------------------------
// Shared list & form state
// ------------------------------------------------------------------
$departments = [];
$employees = [];
$search = trim($_GET["q"] ?? "");
$filterRole = trim($_GET["role"] ?? "");
$filterDept = (int) ($_GET["department_id"] ?? 0);
$filterStatus = trim($_GET["status"] ?? "");

if ($filterRole !== "" && !in_array($filterRole, EMS_ROLES, true)) {
    $filterRole = "";
}
if ($filterStatus !== "" && !in_array($filterStatus, EMS_STATUSES, true)) {
    $filterStatus = "";
}

// Form defaults for employee_form.php
$isEdit = false;
$editId = (int) ($_GET["id"] ?? $_POST["id"] ?? 0);
$formData = [
    "id" => 0,
    "emp_id" => "",
    "name" => "",
    "email" => "",
    "phone" => "",
    "gender" => "Male",
    "role" => "employee",
    "department_id" => "",
    "designation" => "",
    "salary" => "0.00",
    "join_date" => date("Y-m-d"),
    "status" => "active",
    "filename" => "",
];
$errors = [];

$conn = null;
try {
    $conn = $mydb->openConn();
    $departments = $mydb->getAllDepartments($conn);

    // Determine whether we are on the form page or list page
    $currentScript = basename($_SERVER["PHP_SELF"] ?? "");

    if ($currentScript === "employee_form.php") {
        if ($editId > 0) {
            $existing = $mydb->getUserById($conn, $editId);
            if (!$existing) {
                flashSet("error", "Employee not found.");
                header("Location: ../view/employees.php");
                exit;
            }
            $isEdit = true;
            $formData = [
                "id" => (int) $existing["id"],
                "emp_id" => $existing["emp_id"],
                "name" => $existing["name"],
                "email" => $existing["email"],
                "phone" => $existing["phone"],
                "gender" => $existing["gender"],
                "role" => $existing["role"],
                "department_id" => (string) ($existing["department_id"] ?? ""),
                "designation" => $existing["designation"],
                "salary" => number_format((float) $existing["salary"], 2, ".", ""),
                "join_date" => $existing["join_date"] ?? "",
                "status" => $existing["status"],
                "filename" => $existing["filename"],
            ];
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["save_employee"])) {
            $oldFilename = $formData["filename"];

            $formData["emp_id"] = strtoupper(trim($_POST["emp_id"] ?? ""));
            $formData["name"] = trim($_POST["name"] ?? "");
            $formData["email"] = trim($_POST["email"] ?? "");
            $formData["phone"] = trim($_POST["phone"] ?? "");
            $formData["gender"] = trim($_POST["gender"] ?? "");
            $formData["role"] = trim($_POST["role"] ?? "");
            $formData["department_id"] = trim($_POST["department_id"] ?? "");
            $formData["designation"] = trim($_POST["designation"] ?? "");
            $formData["salary"] = trim($_POST["salary"] ?? "0");
            $formData["join_date"] = trim($_POST["join_date"] ?? "");
            $formData["status"] = trim($_POST["status"] ?? "active");

            $password = $_POST["password"] ?? "";

            if (!verifyCsrf()) {
                $errors["general"] = "Invalid security token. Please refresh and try again.";
            }

            if ($formData["emp_id"] === "") {
                $errors["emp_id"] = "Employee ID is required.";
            } elseif (!isValidEmpId($formData["emp_id"])) {
                $errors["emp_id"] = "Use format EMP-1234, ADM-1234, or 23-12345-1.";
            } elseif ($mydb->empIdExistsExcept($conn, $formData["emp_id"], $editId)) {
                $errors["emp_id"] = "This Employee ID already exists.";
            }

            if ($formData["name"] === "") {
                $errors["name"] = "Full name is required.";
            } elseif (!preg_match("/^[a-zA-Z ]{3,100}$/", $formData["name"])) {
                $errors["name"] = "Name must contain only letters and spaces (3–100 chars).";
            }

            if ($formData["email"] === "") {
                $errors["email"] = "Email is required.";
            } elseif (!filter_var($formData["email"], FILTER_VALIDATE_EMAIL)) {
                $errors["email"] = "Enter a valid email address.";
            } elseif ($mydb->emailExistsExcept($conn, $formData["email"], $editId)) {
                $errors["email"] = "This email is already in use.";
            }

            if ($formData["phone"] === "") {
                $errors["phone"] = "Phone number is required.";
            } elseif (!isValidPhone($formData["phone"])) {
                $errors["phone"] = "Enter a valid 11-digit BD number (e.g., 01712345678).";
            }

            if (!in_array($formData["gender"], EMS_GENDERS, true)) {
                $errors["gender"] = "Select a valid gender.";
            }

            if (!in_array($formData["role"], EMS_ROLES, true)) {
                $errors["role"] = "Select a valid role.";
            }

            $deptInt = null;
            if ($formData["department_id"] !== "") {
                if (!ctype_digit($formData["department_id"])) {
                    $errors["department_id"] = "Invalid department selected.";
                } else {
                    $deptInt = (int) $formData["department_id"];
                }
            }

            if ($formData["designation"] === "") {
                $errors["designation"] = "Designation is required.";
            }

            if ($formData["salary"] === "" || !is_numeric($formData["salary"]) || (float) $formData["salary"] < 0) {
                $errors["salary"] = "Enter a valid non-negative salary.";
            }

            if ($formData["join_date"] !== "" && !preg_match("/^\d{4}-\d{2}-\d{2}$/", $formData["join_date"])) {
                $errors["join_date"] = "Use valid date format (YYYY-MM-DD).";
            }

            if (!in_array($formData["status"], EMS_STATUSES, true)) {
                $errors["status"] = "Select a valid status.";
            }

            if (!$isEdit) {
                if ($password === "") {
                    $errors["password"] = "Password is required for a new employee.";
                } elseif (!isStrongPassword($password)) {
                    $errors["password"] = "At least 8 chars with 1 uppercase letter and 1 number.";
                }
            } elseif ($password !== "" && !isStrongPassword($password)) {
                $errors["password"] = "New password needs 8+ chars, 1 uppercase letter, and 1 number.";
            }

            $upload = ["path" => $oldFilename, "error" => ""];
            if (empty($errors) && !empty($_FILES["myfile"]["name"])) {
                $upload = handlePhotoUpload($_FILES["myfile"], false, $oldFilename);
                if ($upload["error"] !== "") {
                    $errors["myfile"] = $upload["error"];
                }
            }

            if (empty($errors)) {
                $salaryFloat = (float) $formData["salary"];
                $joinDateVal = $formData["join_date"] !== "" ? $formData["join_date"] : null;

                if ($isEdit) {
                    $mydb->updateUserByAdmin(
                        $conn,
                        $editId,
                        $formData["emp_id"],
                        $formData["name"],
                        $formData["email"],
                        $formData["phone"],
                        $formData["gender"],
                        $formData["role"],
                        $deptInt,
                        $formData["designation"],
                        $salaryFloat,
                        $joinDateVal,
                        $formData["status"],
                        $upload["path"]
                    );
                    if ($password !== "") {
                        $mydb->updatePassword($conn, $editId, password_hash($password, PASSWORD_DEFAULT));
                    }
                    if ($editId === (int) $_SESSION["user_id"]) {
                        $_SESSION["name"] = $formData["name"];
                        $_SESSION["email"] = $formData["email"];
                        $_SESSION["filename"] = $upload["path"];
                    }
                    $mydb->logActivity($conn, (int) $_SESSION["user_id"], "Employee Updated", "Updated " . $formData["name"] . " (" . $formData["emp_id"] . ").");
                    flashSet("success", "Employee " . $formData["name"] . " updated successfully.");
                } else {
                    $mydb->createUser(
                        $conn,
                        $formData["emp_id"],
                        $formData["name"],
                        $formData["email"],
                        password_hash($password, PASSWORD_DEFAULT),
                        $formData["phone"],
                        $formData["gender"],
                        $formData["role"],
                        $deptInt,
                        $formData["designation"],
                        $salaryFloat,
                        $joinDateVal,
                        $formData["status"],
                        $upload["path"]
                    );
                    $mydb->logActivity($conn, (int) $_SESSION["user_id"], "Employee Added", "Added " . $formData["name"] . " (" . $formData["emp_id"] . ").");
                    flashSet("success", "Employee " . $formData["name"] . " added successfully.");
                }
                header("Location: ../view/employees.php");
                exit;
            }
        }
    } else {
        $employees = $mydb->getAllUsers($conn, $search, $filterRole, $filterDept, $filterStatus);
    }
} catch (Throwable $ex) {
    $errors["general"] = "Database error occurred. Please check your MySQL connection.";
} finally {
    $mydb->closeConn($conn);
}

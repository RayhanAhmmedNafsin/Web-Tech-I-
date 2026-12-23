<?php
/**
 * Multi-Role Registration Controller (Admin, Manager, Employee, User)
 */

require_once __DIR__ . "/../model/db.php";
require_once __DIR__ . "/helpers.php";

$departments = [];
$mydb = new mydb();
$conn = null;
try {
    $conn = $mydb->openConn();
    $departments = $mydb->getAllDepartments($conn);
} catch (Throwable $ex) {
    $departments = [];
} finally {
    $mydb->closeConn($conn);
}

$requestedRole = strtolower(trim($_GET["role"] ?? ""));
$role = in_array($requestedRole, EMS_ROLES, true) ? $requestedRole : "user";

$name = "";
$email = "";
$phone = "";
$empId = "";
$gender = "";
$departmentId = "";
$designation = "";

$roleError = "";
$nameError = "";
$emailError = "";
$phoneError = "";
$empIdError = "";
$genderError = "";
$deptError = "";
$passwordError = "";
$confirmError = "";
$fileError = "";
$generalError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit"])) {
    $role = strtolower(trim($_POST["role"] ?? ""));
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $empId = strtoupper(trim($_POST["emp_id"] ?? ""));
    $gender = trim($_POST["gender"] ?? "");
    $departmentId = trim($_POST["department_id"] ?? "");
    $designation = trim($_POST["designation"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";

    if (!verifyCsrf()) {
        $generalError = "Invalid request token. Please refresh and try again.";
    } else {
        if ($role === "") {
            $roleError = "Please select a role.";
        } elseif (!in_array($role, EMS_ROLES, true)) {
            $roleError = "Invalid role selected.";
        }

        if ($name === "") {
            $nameError = "Full name is required.";
        } elseif (!preg_match("/^[a-zA-Z ]{3,100}$/", $name)) {
            $nameError = "Name must contain only letters and spaces (3–100 chars).";
        }

        if ($email === "") {
            $emailError = "Email is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailError = "Enter a valid email address.";
        }

        if ($phone === "") {
            $phoneError = "Phone number is required.";
        } elseif (!isValidPhone($phone)) {
            $phoneError = "Enter a valid 11-digit BD number (e.g., 01712345678).";
        }

        if ($empId === "") {
            $empIdError = "Employee / User ID is required.";
        } elseif (!isValidEmpId($empId)) {
            $empIdError = "Use format ADM-1002, MGR-2003, EMP-4005, USR-5002, or 23-12345-1.";
        }

        if ($gender === "") {
            $genderError = "Please select your gender.";
        } elseif (!in_array($gender, EMS_GENDERS, true)) {
            $genderError = "Invalid gender selection.";
        }

        // Department is required for Admin, Manager, Employee; optional for User
        if ($role !== "user" && ($departmentId === "" || !ctype_digit($departmentId))) {
            $deptError = "Please select a department.";
        } elseif ($departmentId !== "" && !ctype_digit($departmentId)) {
            $deptError = "Invalid department selected.";
        }

        if ($password === "") {
            $passwordError = "Password is required.";
        } elseif (!isStrongPassword($password)) {
            $passwordError = "At least 8 characters with 1 uppercase letter and 1 number.";
        }

        if ($confirm === "") {
            $confirmError = "Please confirm your password.";
        } elseif ($password !== $confirm) {
            $confirmError = "Passwords do not match.";
        }

        $uploadResult = ["path" => "", "error" => ""];
        if (!empty($_FILES["myfile"]["name"])) {
            $uploadResult = handlePhotoUpload($_FILES["myfile"], false);
            $fileError = $uploadResult["error"];
        }

        $hasError = $roleError !== "" || $nameError !== "" || $emailError !== "" || $phoneError !== ""
            || $empIdError !== "" || $genderError !== "" || $deptError !== ""
            || $passwordError !== "" || $confirmError !== "" || $fileError !== "";

        if (!$hasError) {
            $conn = null;
            try {
                $conn = $mydb->openConn();
                if ($mydb->emailExistsExcept($conn, $email)) {
                    $emailError = "This email is already registered.";
                }
                if ($mydb->empIdExistsExcept($conn, $empId)) {
                    $empIdError = "This ID is already taken.";
                }

                if ($emailError === "" && $empIdError === "") {
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $deptInt = $departmentId !== "" ? (int) $departmentId : null;
                    $joinDate = date("Y-m-d");

                    $defaultDesignations = [
                        "admin" => "System Administrator",
                        "manager" => "Department Manager",
                        "employee" => "Staff Member",
                        "user" => "Registered User",
                    ];
                    $finalDesignation = $designation !== "" ? $designation : $defaultDesignations[$role];

                    $newId = $mydb->createUser(
                        $conn,
                        $empId,
                        $name,
                        $email,
                        $hashed,
                        $phone,
                        $gender,
                        $role,
                        $deptInt,
                        $finalDesignation,
                        0.00,
                        $joinDate,
                        "active",
                        $uploadResult["path"]
                    );

                    $mydb->logActivity(
                        $conn,
                        $newId,
                        roleLabel($role) . " Registered",
                        "New " . roleLabel($role) . " account created for " . $name . " (" . $empId . ")."
                    );
                    $_SESSION["registered_name"] = $name;
                    $_SESSION["registered_email"] = $email;
                    $_SESSION["registered_role"] = $role;
                    header("Location: ../view/submit.php");
                    exit;
                }
            } catch (Throwable $ex) {
                if ($uploadResult["path"] !== "") {
                    deleteUploadedPhoto($uploadResult["path"]);
                }
                $generalError = "Registration failed. Ensure MySQL is running and database.sql is imported.";
            } finally {
                $mydb->closeConn($conn);
            }
        }
    }
}

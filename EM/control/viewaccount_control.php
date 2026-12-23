<?php
/**
 * Shared My Account / Profile Update Controller (Admin & Manager)
 */

require_once __DIR__ . "/../model/db.php";
require_once __DIR__ . "/helpers.php";

requireRole(EMS_ROLES);

$userId = (int) $_SESSION["user_id"];
$mydb = new mydb();
$user = null;
$departments = [];
$profileErrors = [];
$passwordErrors = [];

$conn = null;
try {
    $conn = $mydb->openConn();
    $departments = $mydb->getAllDepartments($conn);
    $user = $mydb->getUserById($conn, $userId);

    if (!$user) {
        header("Location: ../control/logout_control.php");
        exit;
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (!verifyCsrf()) {
            flashSet("error", "Invalid security token. Please try again.");
            header("Location: ../view/viewaccount.php");
            exit;
        }

        // Update profile details
        if (isset($_POST["update_profile"])) {
            $name = trim($_POST["name"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $phone = trim($_POST["phone"] ?? "");
            $gender = trim($_POST["gender"] ?? "");
            $departmentId = trim($_POST["department_id"] ?? "");
            $designation = trim($_POST["designation"] ?? "");

            if ($name === "") {
                $profileErrors["name"] = "Full name is required.";
            } elseif (!preg_match("/^[a-zA-Z ]{3,100}$/", $name)) {
                $profileErrors["name"] = "Name must contain only letters and spaces.";
            }

            if ($email === "") {
                $profileErrors["email"] = "Email is required.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $profileErrors["email"] = "Enter a valid email address.";
            } elseif ($mydb->emailExistsExcept($conn, $email, $userId)) {
                $profileErrors["email"] = "This email is already used by another account.";
            }

            if ($phone === "") {
                $profileErrors["phone"] = "Phone number is required.";
            } elseif (!isValidPhone($phone)) {
                $profileErrors["phone"] = "Enter a valid 11-digit BD number (e.g., 01712345678).";
            }

            if (!in_array($gender, EMS_GENDERS, true)) {
                $profileErrors["gender"] = "Select a valid gender.";
            }

            $deptInt = null;
            if ($departmentId !== "") {
                if (!ctype_digit($departmentId)) {
                    $profileErrors["department_id"] = "Invalid department.";
                } else {
                    $deptInt = (int) $departmentId;
                }
            }

            $upload = ["path" => $user["filename"], "error" => ""];
            if (empty($profileErrors) && !empty($_FILES["myfile"]["name"])) {
                $upload = handlePhotoUpload($_FILES["myfile"], false, $user["filename"]);
                if ($upload["error"] !== "") {
                    $profileErrors["myfile"] = $upload["error"];
                }
            }

            if (empty($profileErrors)) {
                $mydb->updateProfile($conn, $userId, $name, $email, $phone, $gender, $deptInt, $designation, $upload["path"]);
                $updated = $mydb->getUserById($conn, $userId);
                $_SESSION["name"] = $name;
                $_SESSION["email"] = $email;
                $_SESSION["department_id"] = (int) ($updated["department_id"] ?? 0);
                $_SESSION["department_name"] = $updated["department_name"] ?? "Unassigned";
                $_SESSION["filename"] = $upload["path"];
                $mydb->logActivity($conn, $userId, "Profile Updated", "Updated own " . roleLabel($_SESSION["role"]) . " account profile.");
                flashSet("success", "Your profile has been updated.");
                header("Location: ../view/viewaccount.php");
                exit;
            }

            // Preserve submitted values for re-display
            $user["name"] = $name;
            $user["email"] = $email;
            $user["phone"] = $phone;
            $user["gender"] = $gender;
            $user["department_id"] = $departmentId;
            $user["designation"] = $designation;
        }

        // Change password
        if (isset($_POST["change_password"])) {
            $currentPass = $_POST["current_password"] ?? "";
            $newPass = $_POST["new_password"] ?? "";
            $confirmPass = $_POST["confirm_password"] ?? "";

            if ($currentPass === "") {
                $passwordErrors["current_password"] = "Enter your current password.";
            } elseif (!password_verify($currentPass, $user["password"])) {
                $passwordErrors["current_password"] = "Current password is incorrect.";
            }

            if ($newPass === "") {
                $passwordErrors["new_password"] = "Enter a new password.";
            } elseif (!isStrongPassword($newPass)) {
                $passwordErrors["new_password"] = "At least 8 characters with 1 uppercase letter and 1 number.";
            }

            if ($confirmPass === "") {
                $passwordErrors["confirm_password"] = "Confirm your new password.";
            } elseif ($newPass !== $confirmPass) {
                $passwordErrors["confirm_password"] = "New passwords do not match.";
            }

            if (empty($passwordErrors)) {
                $mydb->updatePassword($conn, $userId, password_hash($newPass, PASSWORD_DEFAULT));
                $mydb->logActivity($conn, $userId, "Password Changed", "Updated " . roleLabel($_SESSION["role"]) . " account password.");
                flashSet("success", "Your password has been changed successfully.");
                header("Location: ../view/viewaccount.php");
                exit;
            }
        }
    }
} catch (Throwable $ex) {
    $profileErrors["general"] = "Database error occurred. Please check MySQL.";
} finally {
    $mydb->closeConn($conn);
}

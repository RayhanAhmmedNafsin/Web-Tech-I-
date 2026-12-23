<?php
/**
 * Multi-Role Login Controller (Admin, Manager, Employee, User)
 * Verifies account existence, bcrypt password, active status, and role permission.
 */

require_once __DIR__ . "/../model/db.php";
require_once __DIR__ . "/helpers.php";

if (isLoggedIn()) {
    header("Location: " . dashboardUrlForRole($_SESSION["role"]));
    exit;
}

$requestedRole = strtolower(trim($_GET["role"] ?? ""));
$role = in_array($requestedRole, EMS_ROLES, true) ? $requestedRole : "admin";
$email = $_COOKIE["remember_email"] ?? "";
$remember = $email !== "";

$roleError = "";
$emailError = "";
$passwordError = "";
$generalError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["login"])) {
    $role = trim($_POST["role"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $remember = isset($_POST["remember"]);

    if (!verifyCsrf()) {
        $generalError = "Invalid request token. Please refresh and try again.";
    } else {
        if ($role === "") {
            $roleError = "Please select a role.";
        } elseif (!in_array($role, EMS_ROLES, true)) {
            $roleError = "Invalid role selected.";
        }

        if ($email === "") {
            $emailError = "Email is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailError = "Enter a valid email address.";
        }

        if ($password === "") {
            $passwordError = "Password is required.";
        } elseif (strlen($password) < 6) {
            $passwordError = "Password must be at least 6 characters.";
        }

        if ($roleError === "" && $emailError === "" && $passwordError === "") {
            $mydb = new mydb();
            $conn = null;
            try {
                $conn = $mydb->openConn();
                $user = $mydb->checkLogin($conn, $email, $password, $role);

                if ($user) {
                    session_regenerate_id(true);
                    $_SESSION["user_id"] = (int) $user["id"];
                    $_SESSION["emp_id"] = $user["emp_id"];
                    $_SESSION["name"] = $user["name"];
                    $_SESSION["email"] = $user["email"];
                    $_SESSION["role"] = $user["role"];
                    $_SESSION["department_id"] = (int) ($user["department_id"] ?? 0);
                    $_SESSION["department_name"] = $user["department_name"] ?? "Unassigned";
                    $_SESSION["filename"] = $user["filename"];

                    if ($remember) {
                        setcookie("remember_email", $email, [
                            "expires" => time() + (86400 * 30),
                            "path" => "/",
                            "httponly" => true,
                            "samesite" => "Lax",
                        ]);
                    } else {
                        setcookie("remember_email", "", [
                            "expires" => time() - 3600,
                            "path" => "/",
                            "httponly" => true,
                            "samesite" => "Lax",
                        ]);
                    }

                    $mydb->logActivity(
                        $conn,
                        (int) $user["id"],
                        roleLabel($user["role"]) . " Login",
                        "Signed in to the " . roleLabel($user["role"]) . " portal."
                    );
                    flashSet("success", "Welcome back, " . $user["name"] . "!");
                    header("Location: " . dashboardUrlForRole($user["role"]));
                    exit;
                } else {
                    $generalError = "Invalid email, password, role permission, or inactive account.";
                }
            } catch (Throwable $ex) {
                $generalError = "Database connection error. Ensure MySQL is running and database.sql is imported.";
            } finally {
                $mydb->closeConn($conn);
            }
        }
    }
}

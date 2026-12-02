<?php
$roleError = "";
$emailError = "";
$passwordError = "";

$role = "";
$email = "";

$validRoles = ["admin", "manager", "accountant", "employee"];

if (isset($_POST["Login"])) {

    $role     = $_POST["role"] ?? "";
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($role)) {
        $roleError = "Select a role";
    } elseif (!in_array($role, $validRoles)) {
        $roleError = "Invalid role";
    }

    if (empty($email)) {
        $emailError = "Email must not be empty";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format";
    }

    if (empty($password)) {
        $passwordError = "Password must not be empty";
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must be at least 6 characters";
    }

    if ($roleError == "" && $emailError == "" && $passwordError == "") {
       header("Location: submit.php");
        exit;
    }
}
?>
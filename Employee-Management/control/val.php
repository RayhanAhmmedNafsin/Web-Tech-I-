<?php
$nameError = "";
$emailError = "";
$phoneError = "";
$passError = "";
$confirmError = "";
$empidError = "";
$accessError = "";

$fullname = "";
$email = "";
$phone = "";
$empid = "";
$access = "";

$validAccess = ["Super Admin", "Moderator", "Staff"];

if (isset($_POST["Reg"])) {

    $fullname = trim($_POST["fullname"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $phone    = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm"] ?? "";
    $empid    = trim($_POST["empid"] ?? "");
    $access   = $_POST["access"] ?? "";

    if (empty($fullname)) {
        $nameError = "Full name must not be empty";
    } elseif (!ctype_alpha(str_replace(" ", "", $fullname))) {
        $nameError = "Name must contain only letters and spaces";
    } elseif (str_word_count($fullname) < 2) {
        $nameError = "Enter at least first and last name";
    }

    if (empty($email)) {
        $emailError = "Email must not be empty";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format";
    }

    if (empty($phone)) {
        $phoneError = "Phone must not be empty";
    } elseif (!ctype_digit($phone)) {
        $phoneError = "Phone must contain digits only";
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $phoneError = "Enter a valid 11-digit number";
    }

    if (empty($password)) {
        $passError = "Password must not be empty";
    } elseif (strlen($password) < 6) {
        $passError = "Password must be at least 6 characters";
    } elseif (!preg_match("/[A-Z]/", $password) || !preg_match("/[0-9]/", $password)) {
        $passError = "Password needs an uppercase letter and a digit";
    }

    if (empty($confirm)) {
        $confirmError = "Confirm your password";
    } elseif (strcmp($password, $confirm) !== 0) {
        $confirmError = "Passwords do not match";
    }

    if (empty($empid)) {
        $empidError = "Employee ID must not be empty";
    } elseif (!ctype_digit($empid)) {
        $empidError = "Employee ID must be numeric";
    } elseif (strlen($empid) != 6) {
        $empidError = "Employee ID must be exactly 6 digits";
    }

    if (empty($access)) {
        $accessError = "Select an access level";
    } elseif (!in_array($access, $validAccess)) {
        $accessError = "Invalid access level";
    }

    if ($nameError == "" && $emailError == "" && $phoneError == "" &&
        $passError == "" && $confirmError == "" && $empidError == "" &&
        $accessError == "") {
        header("Location: submit.php");
        exit;
    }
}
?>
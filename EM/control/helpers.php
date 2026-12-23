<?php
/**
 * Shared Controller Helpers: Session, Auth Guard, CSRF, Escaping, Upload & Validation.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        "lifetime" => 0,
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax",
    ]);
    session_start();
}

const EMS_ROLES = ["admin", "manager", "employee", "user"];
const EMS_GENDERS = ["Male", "Female", "Other"];
const EMS_STATUSES = ["active", "inactive"];
const EMS_TASK_PRIORITIES = ["low", "medium", "high"];
const EMS_TASK_STATUSES = ["pending", "in_progress", "completed"];
const EMS_UPLOAD_DIR = __DIR__ . "/../uploads/";
const EMS_MAX_UPLOAD_BYTES = 2 * 1024 * 1024; // 2 MB

/** Escape output safely for HTML context. */
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ""), ENT_QUOTES, "UTF-8");
}

/** Append file modification timestamp for cache busting on CSS/JS assets. */
function assetUrl(string $path): string
{
    $diskPath = __DIR__ . "/../" . ltrim(preg_replace('#^\.\./#', '', $path), "/");
    $ver = is_file($diskPath) ? filemtime($diskPath) : time();
    return $path . "?v=" . $ver;
}

/** Generate or return the session CSRF token. */
function csrfToken(): string
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

/** Render a hidden CSRF input field. */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

/** Verify CSRF token from POST data. */
function verifyCsrf(): bool
{
    $token = $_POST["csrf_token"] ?? "";
    return is_string($token) && !empty($_SESSION["csrf_token"]) && hash_equals($_SESSION["csrf_token"], $token);
}

/** Store a one-time flash message in session. */
function flashSet(string $type, string $message): void
{
    $_SESSION["flash"] = [
        "type" => $type,
        "message" => $message,
    ];
}

/** Retrieve and clear the flash message. */
function flashGet(): ?array
{
    if (!isset($_SESSION["flash"])) {
        return null;
    }
    $flash = $_SESSION["flash"];
    unset($_SESSION["flash"]);
    return $flash;
}

/** Check if any supported user is logged in. */
function isLoggedIn(): bool
{
    return !empty($_SESSION["user_id"]) && !empty($_SESSION["role"]);
}

/** Check if an admin is logged in. */
function isAdminLoggedIn(): bool
{
    return isLoggedIn() && ($_SESSION["role"] ?? "") === "admin";
}

/** Check if a manager is logged in. */
function isManagerLoggedIn(): bool
{
    return isLoggedIn() && ($_SESSION["role"] ?? "") === "manager";
}

/** Check if an employee is logged in. */
function isEmployeeLoggedIn(): bool
{
    return isLoggedIn() && ($_SESSION["role"] ?? "") === "employee";
}

/** Check if a general user is logged in. */
function isUserLoggedIn(): bool
{
    return isLoggedIn() && ($_SESSION["role"] ?? "") === "user";
}

/** Return the dashboard URL for a given role. */
function dashboardUrlForRole(string $role): string
{
    if ($role === "admin") {
        return "../view/profile.php";
    }
    if ($role === "manager") {
        return "../view/manager_dashboard.php";
    }
    if ($role === "employee") {
        return "../view/employee_dashboard.php";
    }
    if ($role === "user") {
        return "../view/user_dashboard.php";
    }
    return "../view/login.php";
}

/** Protect admin-only pages; redirect to login if unauthorized. */
function requireAdmin(): void
{
    if (!isAdminLoggedIn()) {
        flashSet("error", "Please log in with an Admin account to continue.");
        header("Location: ../view/login.php?role=admin");
        exit;
    }
}

/** Protect manager-only pages; redirect to login if unauthorized. */
function requireManager(): void
{
    if (!isManagerLoggedIn()) {
        flashSet("error", "Please log in with a Manager account to continue.");
        header("Location: ../view/login.php?role=manager");
        exit;
    }
}

/** Protect employee-only pages; redirect to login if unauthorized. */
function requireEmployee(): void
{
    if (!isEmployeeLoggedIn()) {
        flashSet("error", "Please log in with an Employee account to continue.");
        header("Location: ../view/login.php?role=employee");
        exit;
    }
}

/** Protect user-only pages; redirect to login if unauthorized. */
function requireUser(): void
{
    if (!isUserLoggedIn()) {
        flashSet("error", "Please log in with a User account to continue.");
        header("Location: ../view/login.php?role=user");
        exit;
    }
}

/** Protect pages accessible by specific roles. */
function requireRole(array $allowedRoles): void
{
    if (!isLoggedIn() || !in_array($_SESSION["role"] ?? "", $allowedRoles, true)) {
        flashSet("error", "Please log in with an authorized account to continue.");
        header("Location: ../view/login.php");
        exit;
    }
}

/** Return safe image src path for a user avatar. */
function avatarUrl(string $filename): string
{
    if ($filename !== "" && strpos($filename, "../uploads/") === 0) {
        $basename = basename($filename);
        if (is_file(EMS_UPLOAD_DIR . $basename)) {
            return "../uploads/" . rawurlencode($basename);
        }
    }
    return "../image/emp.jpg";
}

/** Remove an old uploaded file safely if it lives in uploads/. */
function deleteUploadedPhoto(string $filename): void
{
    if ($filename === "" || strpos($filename, "../uploads/") !== 0) {
        return;
    }
    $target = EMS_UPLOAD_DIR . basename($filename);
    if (is_file($target)) {
        @unlink($target);
    }
}

/** Format currency cleanly. */
function formatMoney(float $amount): string
{
    return "৳" . number_format($amount, 2);
}

/** Format role label for display. */
function roleLabel(string $role): string
{
    return ucfirst(strtolower($role));
}

/**
 * Validate and move an uploaded profile image.
 * Returns ["path" => string, "error" => string].
 */
function handlePhotoUpload(array $file, bool $required = false, string $oldFilename = ""): array
{
    $errorCode = $file["error"] ?? UPLOAD_ERR_NO_FILE;

    if ($errorCode === UPLOAD_ERR_NO_FILE || empty($file["name"])) {
        if ($required) {
            return ["path" => "", "error" => "Please upload a profile photo."];
        }
        return ["path" => $oldFilename, "error" => ""];
    }

    if ($errorCode !== UPLOAD_ERR_OK) {
        return ["path" => $oldFilename, "error" => "File upload failed (error code " . (int) $errorCode . ")."];
    }

    if (($file["size"] ?? 0) > EMS_MAX_UPLOAD_BYTES) {
        return ["path" => $oldFilename, "error" => "Photo must be 2 MB or smaller."];
    }

    $allowedExt = ["jpg", "jpeg", "png", "gif", "webp"];
    $ext = strtolower(pathinfo((string) $file["name"], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        return ["path" => $oldFilename, "error" => "Only JPG, PNG, GIF, or WEBP images are allowed."];
    }

    $allowedMime = [
        "image/jpeg",
        "image/png",
        "image/gif",
        "image/webp",
    ];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file["tmp_name"]);
    if (!in_array($mime, $allowedMime, true)) {
        return ["path" => $oldFilename, "error" => "Uploaded file is not a valid image."];
    }

    if (!is_dir(EMS_UPLOAD_DIR)) {
        mkdir(EMS_UPLOAD_DIR, 0755, true);
    }

    $newName = time() . "_" . bin2hex(random_bytes(8)) . "." . $ext;
    $destination = EMS_UPLOAD_DIR . $newName;

    if (!move_uploaded_file($file["tmp_name"], $destination)) {
        return ["path" => $oldFilename, "error" => "Could not save uploaded file."];
    }

    if ($oldFilename !== "") {
        deleteUploadedPhoto($oldFilename);
    }

    return ["path" => "../uploads/" . $newName, "error" => ""];
}

/** Validate Employee ID (accepts ADM-1001, EMP-4001, etc. OR AIUB format 23-12345-1). */
function isValidEmpId(string $empId): bool
{
    return (bool) preg_match("/^([A-Z]{3}-\d{4}|2[3-6]-\d{5}-[1-3])$/", $empId);
}

/** Validate Bangladesh 11-digit mobile number. */
function isValidPhone(string $phone): bool
{
    return (bool) preg_match("/^01[3-9][0-9]{8}$/", $phone);
}

/** Validate password strength (8+ chars, uppercase & digit). */
function isStrongPassword(string $password): bool
{
    return strlen($password) >= 8
        && preg_match("/[A-Z]/", $password)
        && preg_match("/[0-9]/", $password);
}

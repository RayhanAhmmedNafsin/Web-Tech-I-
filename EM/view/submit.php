<?php
require_once __DIR__ . "/../control/helpers.php";

$regName = $_SESSION["registered_name"] ?? "User";
$regEmail = $_SESSION["registered_email"] ?? "";
$regRole = $_SESSION["registered_role"] ?? "user";
unset($_SESSION["registered_name"], $_SESSION["registered_email"], $_SESSION["registered_role"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Successful — EMS</title>
  <link rel="stylesheet" href="<?= e(assetUrl("../css/style.css")) ?>">
</head>
<body>
  <nav class="public-nav">
    <a href="home.php" class="brand">
      <img src="../image/emp.jpg" alt="EMS">
      <span>Employee Management System</span>
    </a>
    <div class="nav-links">
      <a href="home.php">Home</a>
      <a href="login.php" class="nav-cta">Login</a>
    </div>
  </nav>

  <div class="auth-container">
    <div class="auth-card" style="text-align:center;">
      <div class="service-icon" style="margin:0 auto 14px;background:#dcfce7;color:#15803d;font-size:20px;">✓</div>
      <h1>Registration Successful</h1>
      <p class="auth-sub">
        Your <strong><?= e(roleLabel($regRole)) ?></strong> account for <strong><?= e($regName) ?></strong>
        <?= $regEmail !== "" ? "(" . e($regEmail) . ")" : "" ?>
        has been created and saved securely in MySQL.
      </p>
      <div class="form-actions" style="justify-content:center;">
        <a href="login.php?role=<?= e(urlencode($regRole)) ?>" class="btn btn-primary">Proceed to Login</a>
        <a href="home.php" class="btn btn-outline">Back to Home</a>
      </div>
    </div>
  </div>
</body>
</html>

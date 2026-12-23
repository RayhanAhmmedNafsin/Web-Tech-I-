<?php
require_once __DIR__ . "/../control/login_control.php";
$flash = flashGet();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Employee Management System</title>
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
      <a href="login.php" class="active">Login</a>
      <a href="registration.php">Register</a>
    </div>
  </nav>

  <div class="auth-container">
    <div class="auth-card">
      <h1>Portal Login</h1>
      <p class="auth-sub">Select your role and sign in. We verify your account, password, and permission.</p>

      <?php if ($flash): ?>
        <div class="alert alert-<?= $flash["type"] === "success" ? "success" : "error" ?>">
          <span><?= e($flash["message"]) ?></span>
          <button type="button" class="alert-close" aria-label="Close">&times;</button>
        </div>
      <?php endif; ?>

      <?php if ($generalError !== ""): ?>
        <div class="alert alert-error">
          <span><?= e($generalError) ?></span>
        </div>
      <?php endif; ?>

      <form id="loginForm" action="" method="post" novalidate>
        <?= csrfField() ?>

        <div class="form-group">
          <label for="role">Login As</label>
          <select id="role" name="role" class="form-control">
            <option value="">Select Role</option>
            <option value="admin" <?= $role === "admin" ? "selected" : "" ?>>Admin</option>
            <option value="manager" <?= $role === "manager" ? "selected" : "" ?>>Manager</option>
            <option value="employee" <?= $role === "employee" ? "selected" : "" ?>>Employee</option>
            <option value="user" <?= $role === "user" ? "selected" : "" ?>>User</option>
          </select>
          <span class="field-error" id="roleErr"><?= e($roleError) ?></span>
        </div>

        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" class="form-control" value="<?= e($email) ?>" placeholder="admin@ems.com">
          <span class="field-error" id="emailErr"><?= e($emailError) ?></span>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" class="form-control" placeholder="Enter password">
          <span class="field-error" id="passwordErr"><?= e($passwordError) ?></span>
        </div>

        <div class="form-group">
          <label class="checkbox-inline">
            <input type="checkbox" name="remember" value="1" <?= $remember ? "checked" : "" ?>>
            Remember my email (Cookie)
          </label>
        </div>

        <button type="submit" name="login" class="btn btn-primary" style="width:100%;">Sign In</button>
      </form>

      <div class="demo-box">
        <strong>Seeded Demo Accounts:</strong><br>
        Admin: <code>admin@ems.com</code> / <code>Admin@123</code><br>
        Manager: <code>nusrat@ems.com</code> / <code>Staff@123</code><br>
        Employee: <code>farhana@ems.com</code> / <code>Staff@123</code><br>
        User: <code>user@ems.com</code> / <code>Staff@123</code>
      </div>

      <div class="auth-footer">
        Don&apos;t have an account? <a href="registration.php">Register here</a>
      </div>
    </div>
  </div>

  <footer class="public-footer">
    <strong>Employee Management System</strong> &middot; Rayhan Ahmmed
  </footer>
  <script src="<?= e(assetUrl("../js/app.js")) ?>"></script>
  <script src="<?= e(assetUrl("../js/validation.js")) ?>"></script>
</body>
</html>

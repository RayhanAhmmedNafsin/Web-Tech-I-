<?php
require_once __DIR__ . "/../control/helpers.php";

$isReturningVisitor = isset($_COOKIE["ems_visited"]);
setcookie("ems_visited", "1", [
    "expires" => time() + (86400 * 30),
    "path" => "/",
    "httponly" => true,
    "samesite" => "Lax",
]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Employee Management System — Welcome</title>
  <link rel="stylesheet" href="<?= e(assetUrl("../css/style.css")) ?>">
</head>
<body>
  <nav class="public-nav">
    <a href="home.php" class="brand">
      <img src="../image/emp.jpg" alt="Employee Management System">
      <span>Employee Management System</span>
    </a>
    <div class="nav-links">
      <a href="home.php" class="active">Home</a>
      <a href="registration.php">Register</a>
      <?php if (isLoggedIn()): ?>
        <a href="<?= e(dashboardUrlForRole($_SESSION["role"])) ?>" class="nav-cta">
          <?= e(roleLabel($_SESSION["role"])) ?> Dashboard
        </a>
      <?php else: ?>
        <a href="login.php" class="nav-cta">Login</a>
      <?php endif; ?>
    </div>
  </nav>

  <section class="hero">
    <div>
      <span class="hero-badge">
        <?= $isReturningVisitor ? "Welcome back to EMS Portal" : "Welcome to Employee Management System!" ?>
      </span>
      <h1>Manage Your Workforce, All in One Place &amp; User</h1>
      <p>
        Secure authentication, role-based access control, employee CRUD, department
        management, task assignment, live AJAX search, and payroll reports built
        with PHP, MySQL, and MVC architecture.
      </p>
      <div class="hero-actions">
        <a href="login.php" class="btn btn-primary">Login to Portal</a>
        <a href="registration.php" class="btn btn-outline">Register Account</a>
      </div>
    </div>

    <div class="hero-card">
      <img src="../image/emp.jpg" alt="Employee Management Preview">
      <div class="hero-card-meta">
        <strong>Role-Based Access Control</strong>
        <span class="badge badge-active">4 Roles</span>
      </div>
    </div>
  </section>

  <section class="section-wrap" id="roles">
    <h2 class="section-title">Choose Your Role Portal</h2>
    <p class="section-subtitle">Authentication &amp; role checking verify your account, password, and permission.</p>

    <div class="services-grid">
      <div class="service-card">
        <div class="service-icon">01</div>
        <h3>Admin</h3>
        <p>Full system control: Employee CRUD, Department CRUD, AJAX Live Search, Reports &amp; CSV export.</p>
        <div style="margin-top:14px;">
          <a href="login.php?role=admin" class="btn btn-primary btn-sm">Login as Admin</a>
        </div>
      </div>

      <div class="service-card">
        <div class="service-icon">02</div>
        <h3>Manager</h3>
        <p>Department-scoped dashboard to view team members, assign tasks, track progress, and search staff.</p>
        <div style="margin-top:14px;">
          <a href="login.php?role=manager" class="btn btn-accent btn-sm">Login as Manager</a>
        </div>
      </div>

      <div class="service-card">
        <div class="service-icon">03</div>
        <h3>Employee</h3>
        <p>Personal workspace to view assigned tasks, update task progress, and manage profile details.</p>
        <div style="margin-top:14px;">
          <a href="login.php?role=employee" class="btn btn-outline btn-sm">Login as Employee</a>
        </div>
      </div>

      <div class="service-card">
        <div class="service-icon">04</div>
        <h3>User</h3>
        <p>General account portal to browse the organization department directory and update profile info.</p>
        <div style="margin-top:14px;">
          <a href="login.php?role=user" class="btn btn-outline btn-sm">Login as User</a>
        </div>
      </div>
    </div>
  </section>

  <footer class="public-footer">
    <strong>Employee Management System</strong> &middot; Built by <strong>Rayhan Ahmmed</strong>
    <br>Web Technology (Fall 2026) &mdash; AIUB
  </footer>
</body>
</html>

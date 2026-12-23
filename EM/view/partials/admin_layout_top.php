<?php
/**
 * Shared top shell for authenticated Admin, Manager, Employee, and User pages.
 * Expects $pageTitle (string) and $activeNav (string) to be set before including.
 */
$pageTitle = $pageTitle ?? "EMS Portal";
$activeNav = $activeNav ?? "dashboard";
$currentRole = $_SESSION["role"] ?? "user";
$currentName = $_SESSION["name"] ?? "User";
$currentEmail = $_SESSION["email"] ?? "";
$currentAvatar = avatarUrl($_SESSION["filename"] ?? "");
$portalHome = dashboardUrlForRole($currentRole);
$portalLabel = "EMS " . roleLabel($currentRole);
$flash = flashGet();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> — <?= e($portalLabel) ?></title>
  <link rel="stylesheet" href="<?= e(assetUrl("../css/style.css")) ?>">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <a href="<?= e($portalHome) ?>" class="brand">
        <img src="../image/emp.jpg" alt="EMS Logo">
        <span><?= e($portalLabel) ?></span>
      </a>
    </div>

    <nav class="sidebar-nav" aria-label="Portal Navigation">
      <?php if ($currentRole === "admin"): ?>
        <div class="sidebar-section">Main</div>
        <a href="profile.php" class="sidebar-link <?= $activeNav === "dashboard" ? "active" : "" ?>">
          <span class="ico">■</span> Dashboard
        </a>
        <a href="employees.php" class="sidebar-link <?= $activeNav === "employees" ? "active" : "" ?>">
          <span class="ico">●</span> Employees
        </a>
        <a href="employee_form.php" class="sidebar-link <?= $activeNav === "add_employee" ? "active" : "" ?>">
          <span class="ico">+</span> Add Employee
        </a>
        <a href="departments.php" class="sidebar-link <?= $activeNav === "departments" ? "active" : "" ?>">
          <span class="ico">◆</span> Departments
        </a>

        <div class="sidebar-section">Tools &amp; Account</div>
        <a href="searchuser.php" class="sidebar-link <?= $activeNav === "search" ? "active" : "" ?>">
          <span class="ico">⌕</span> Live Search
        </a>
        <a href="reports.php" class="sidebar-link <?= $activeNav === "reports" ? "active" : "" ?>">
          <span class="ico">≡</span> Reports
        </a>
      <?php elseif ($currentRole === "manager"): ?>
        <div class="sidebar-section">Manager Panel</div>
        <a href="manager_dashboard.php" class="sidebar-link <?= $activeNav === "dashboard" ? "active" : "" ?>">
          <span class="ico">■</span> Dashboard
        </a>
        <a href="manager_tasks.php" class="sidebar-link <?= $activeNav === "tasks" ? "active" : "" ?>">
          <span class="ico">✓</span> Team Tasks
        </a>
        <a href="searchuser.php" class="sidebar-link <?= $activeNav === "search" ? "active" : "" ?>">
          <span class="ico">⌕</span> Team Search
        </a>
      <?php elseif ($currentRole === "employee"): ?>
        <div class="sidebar-section">Employee Panel</div>
        <a href="employee_dashboard.php" class="sidebar-link <?= $activeNav === "dashboard" ? "active" : "" ?>">
          <span class="ico">■</span> My Workspace
        </a>
      <?php else: ?>
        <div class="sidebar-section">User Portal</div>
        <a href="user_dashboard.php" class="sidebar-link <?= $activeNav === "dashboard" ? "active" : "" ?>">
          <span class="ico">■</span> Overview
        </a>
      <?php endif; ?>

      <div class="sidebar-section">Account</div>
      <a href="viewaccount.php" class="sidebar-link <?= $activeNav === "account" ? "active" : "" ?>">
        <span class="ico">◎</span> My Account
      </a>
    </nav>

    <div class="sidebar-footer">
      <a href="../control/logout_control.php" class="sidebar-link logout">
        <span class="ico">↪</span> Log Out
      </a>
    </div>
  </aside>

  <div class="sidebar-overlay" id="sidebarOverlay"></div>

  <div class="main-area">
    <header class="topbar">
      <div class="topbar-left">
        <button type="button" class="menu-toggle" id="menuToggle" aria-label="Toggle Menu">☰</button>
        <h1 class="topbar-title"><?= e($pageTitle) ?></h1>
      </div>

      <a href="viewaccount.php" class="topbar-user">
        <img src="<?= e($currentAvatar) ?>" alt="<?= e($currentName) ?>">
        <div class="topbar-user-info">
          <strong><?= e($currentName) ?></strong>
          <small><?= e(roleLabel($currentRole)) ?> &middot; <?= e($currentEmail) ?></small>
        </div>
      </a>
    </header>

    <main class="content">
      <?php if ($flash): ?>
        <div class="alert alert-<?= $flash["type"] === "success" ? "success" : ($flash["type"] === "error" ? "error" : "info") ?>">
          <span><?= e($flash["message"]) ?></span>
          <button type="button" class="alert-close" aria-label="Close">&times;</button>
        </div>
      <?php endif; ?>

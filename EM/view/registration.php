<?php
require_once __DIR__ . "/../control/registration_control.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account — Employee Management System</title>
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
      <a href="login.php">Login</a>
      <a href="registration.php" class="active">Register</a>
    </div>
  </nav>

  <div class="auth-container">
    <div class="auth-card wide">
      <h1>Create Account</h1>
      <p class="auth-sub">Register as an Admin, Manager, Employee, or User for the Employee Management System.</p>

      <?php if ($generalError !== ""): ?>
        <div class="alert alert-error">
          <span><?= e($generalError) ?></span>
        </div>
      <?php endif; ?>

      <form id="regForm" action="" method="post" enctype="multipart/form-data" novalidate>
        <?= csrfField() ?>

        <div class="form-grid">
          <div class="form-group full">
            <label for="role">Register As *</label>
            <select id="role" name="role" class="form-control">
              <option value="admin" <?= $role === "admin" ? "selected" : "" ?>>Admin</option>
              <option value="manager" <?= $role === "manager" ? "selected" : "" ?>>Manager</option>
              <option value="employee" <?= $role === "employee" ? "selected" : "" ?>>Employee</option>
              <option value="user" <?= $role === "user" ? "selected" : "" ?>>User</option>
            </select>
            <span class="field-error" id="roleErr"><?= e($roleError) ?></span>
          </div>

          <div class="form-group">
            <label for="name">Full Name *</label>
            <input type="text" id="name" name="name" class="form-control" value="<?= e($name) ?>" placeholder="e.g., Rayhan Ahmmed">
            <span class="field-error" id="nameErr"><?= e($nameError) ?></span>
          </div>

          <div class="form-group">
            <label for="emp_id">Employee / User ID *</label>
            <input type="text" id="emp_id" name="emp_id" class="form-control" value="<?= e($empId) ?>" placeholder="ADM-1002, EMP-4005, USR-5002">
            <span class="field-error" id="empIdErr"><?= e($empIdError) ?></span>
          </div>

          <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" class="form-control" value="<?= e($email) ?>" placeholder="you@company.com">
            <span class="field-error" id="emailErr"><?= e($emailError) ?></span>
          </div>

          <div class="form-group">
            <label for="phone">Phone Number *</label>
            <input type="text" id="phone" name="phone" class="form-control" value="<?= e($phone) ?>" placeholder="01712345678">
            <span class="field-error" id="phoneErr"><?= e($phoneError) ?></span>
          </div>

          <div class="form-group">
            <label for="department_id">Department <span id="deptReqNote">(optional for User)</span></label>
            <select id="department_id" name="department_id" class="form-control">
              <option value="">Select Department</option>
              <?php foreach ($departments as $dept): ?>
                <option value="<?= (int) $dept["id"] ?>" <?= (string) $departmentId === (string) $dept["id"] ? "selected" : "" ?>>
                  <?= e($dept["name"]) ?> (<?= e($dept["code"]) ?>)
                </option>
              <?php endforeach; ?>
            </select>
            <span class="field-error" id="deptErr"><?= e($deptError) ?></span>
          </div>

          <div class="form-group">
            <label for="designation">Designation</label>
            <input type="text" id="designation" name="designation" class="form-control" value="<?= e($designation) ?>" placeholder="e.g., Software Engineer">
          </div>

          <div class="form-group">
            <label>Gender *</label>
            <div class="radio-group">
              <?php foreach (EMS_GENDERS as $g): ?>
                <label>
                  <input type="radio" name="gender" value="<?= e($g) ?>" <?= $gender === $g ? "checked" : "" ?>>
                  <?= e($g) ?>
                </label>
              <?php endforeach; ?>
            </div>
            <span class="field-error" id="genderErr"><?= e($genderError) ?></span>
          </div>

          <div class="form-group">
            <label for="photo">Profile Photo (optional)</label>
            <div class="photo-preview-wrap">
              <img src="../image/emp.jpg" id="regPreview" alt="Preview" class="avatar-sm" style="width:44px;height:44px;">
              <input type="file" id="photo" name="myfile" accept="image/*" class="form-control" data-preview-target="regPreview">
            </div>
            <span class="field-hint">JPG, PNG, GIF, or WEBP (max 2 MB)</span>
            <span class="field-error" id="fileErr"><?= e($fileError) ?></span>
          </div>

          <div class="form-group">
            <label for="password">Password *</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Min 8 chars, A-Z, 0-9">
            <span class="field-error" id="passErr"><?= e($passwordError) ?></span>
          </div>

          <div class="form-group">
            <label for="confirm">Confirm Password *</label>
            <input type="password" id="confirm" name="confirm" class="form-control" placeholder="Re-enter password">
            <span class="field-error" id="confirmErr"><?= e($confirmError) ?></span>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" name="submit" class="btn btn-primary">Create Account</button>
          <a href="login.php" class="btn btn-outline">Cancel</a>
        </div>
      </form>

      <div class="auth-footer">
        Already have an account? <a href="login.php">Sign in here</a>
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

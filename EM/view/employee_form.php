<?php
require_once __DIR__ . "/../control/employees_control.php";
$pageTitle = $isEdit ? "Edit Employee" : "Add Employee";
$activeNav = $isEdit ? "employees" : "add_employee";
$extraScripts = ["../js/validation.js"];
require __DIR__ . "/partials/admin_layout_top.php";
?>

<div class="page-header">
  <div>
    <h2><?= $isEdit ? "Edit Employee: " . e($formData["name"]) : "Add New Employee" ?></h2>
    <p><?= $isEdit ? "Update employee details, role, department, salary, or photo." : "Create a new employee account in the database." ?></p>
  </div>
  <a href="employees.php" class="btn btn-outline">&larr; Back to Employees</a>
</div>

<?php if (!empty($errors["general"])): ?>
  <div class="alert alert-error"><span><?= e($errors["general"]) ?></span></div>
<?php endif; ?>

<div class="card">
  <form id="employeeForm" data-mode="<?= $isEdit ? "edit" : "create" ?>" action="" method="post" enctype="multipart/form-data" novalidate>
    <?= csrfField() ?>
    <input type="hidden" name="id" value="<?= (int) $formData["id"] ?>">

    <div class="form-grid">
      <div class="form-group">
        <label for="emp_id">Employee ID *</label>
        <input type="text" id="emp_id" name="emp_id" class="form-control" value="<?= e($formData["emp_id"]) ?>" placeholder="EMP-4005 or 23-12345-1">
        <span class="field-error" id="empIdErr"><?= e($errors["emp_id"] ?? "") ?></span>
      </div>

      <div class="form-group">
        <label for="name">Full Name *</label>
        <input type="text" id="name" name="name" class="form-control" value="<?= e($formData["name"]) ?>" placeholder="e.g., Karim Hossain">
        <span class="field-error" id="nameErr"><?= e($errors["name"] ?? "") ?></span>
      </div>

      <div class="form-group">
        <label for="email">Email Address *</label>
        <input type="email" id="email" name="email" class="form-control" value="<?= e($formData["email"]) ?>" placeholder="employee@ems.com">
        <span class="field-error" id="emailErr"><?= e($errors["email"] ?? "") ?></span>
      </div>

      <div class="form-group">
        <label for="phone">Phone Number *</label>
        <input type="text" id="phone" name="phone" class="form-control" value="<?= e($formData["phone"]) ?>" placeholder="01712345678">
        <span class="field-error" id="phoneErr"><?= e($errors["phone"] ?? "") ?></span>
      </div>

      <div class="form-group">
        <label for="role">Role *</label>
        <select id="role" name="role" class="form-control">
          <?php foreach (EMS_ROLES as $r): ?>
            <option value="<?= e($r) ?>" <?= $formData["role"] === $r ? "selected" : "" ?>><?= e(roleLabel($r)) ?></option>
          <?php endforeach; ?>
        </select>
        <span class="field-error"><?= e($errors["role"] ?? "") ?></span>
      </div>

      <div class="form-group">
        <label for="department_id">Department</label>
        <select id="department_id" name="department_id" class="form-control">
          <option value="">Unassigned</option>
          <?php foreach ($departments as $d): ?>
            <option value="<?= (int) $d["id"] ?>" <?= (string) $formData["department_id"] === (string) $d["id"] ? "selected" : "" ?>>
              <?= e($d["name"]) ?> (<?= e($d["code"]) ?>)
            </option>
          <?php endforeach; ?>
        </select>
        <span class="field-error"><?= e($errors["department_id"] ?? "") ?></span>
      </div>

      <div class="form-group">
        <label for="designation">Designation *</label>
        <input type="text" id="designation" name="designation" class="form-control" value="<?= e($formData["designation"]) ?>" placeholder="e.g., Software Engineer">
        <span class="field-error" id="designationErr"><?= e($errors["designation"] ?? "") ?></span>
      </div>

      <div class="form-group">
        <label for="salary">Monthly Salary (BDT) *</label>
        <input type="number" step="0.01" min="0" id="salary" name="salary" class="form-control" value="<?= e($formData["salary"]) ?>">
        <span class="field-error" id="salaryErr"><?= e($errors["salary"] ?? "") ?></span>
      </div>

      <div class="form-group">
        <label for="join_date">Join Date</label>
        <input type="date" id="join_date" name="join_date" class="form-control" value="<?= e($formData["join_date"]) ?>">
        <span class="field-error"><?= e($errors["join_date"] ?? "") ?></span>
      </div>

      <div class="form-group">
        <label for="status">Account Status *</label>
        <select id="status" name="status" class="form-control">
          <option value="active" <?= $formData["status"] === "active" ? "selected" : "" ?>>Active</option>
          <option value="inactive" <?= $formData["status"] === "inactive" ? "selected" : "" ?>>Inactive</option>
        </select>
        <span class="field-error"><?= e($errors["status"] ?? "") ?></span>
      </div>

      <div class="form-group">
        <label>Gender *</label>
        <div class="radio-group">
          <?php foreach (EMS_GENDERS as $g): ?>
            <label>
              <input type="radio" name="gender" value="<?= e($g) ?>" <?= $formData["gender"] === $g ? "checked" : "" ?>>
              <?= e($g) ?>
            </label>
          <?php endforeach; ?>
        </div>
        <span class="field-error"><?= e($errors["gender"] ?? "") ?></span>
      </div>

      <div class="form-group">
        <label for="password"><?= $isEdit ? "New Password (leave blank to keep)" : "Password *" ?></label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Min 8 chars, A-Z, 0-9">
        <span class="field-error" id="passErr"><?= e($errors["password"] ?? "") ?></span>
      </div>

      <div class="form-group full">
        <label for="photo">Profile Photo (optional)</label>
        <div class="photo-preview-wrap">
          <img src="<?= e(avatarUrl($formData["filename"])) ?>" id="empPhotoPreview" alt="Employee Photo" class="avatar-lg">
          <div style="flex:1;">
            <input type="file" id="photo" name="myfile" accept="image/*" class="form-control" data-preview-target="empPhotoPreview">
            <span class="field-hint">Allowed: JPG, PNG, GIF, WEBP. Max size: 2 MB.</span>
            <span class="field-error"><?= e($errors["myfile"] ?? "") ?></span>
          </div>
        </div>
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" name="save_employee" class="btn btn-primary">
        <?= $isEdit ? "Save Changes" : "Create Employee" ?>
      </button>
      <a href="employees.php" class="btn btn-outline">Cancel</a>
    </div>
  </form>
</div>

<?php require __DIR__ . "/partials/admin_layout_bottom.php"; ?>

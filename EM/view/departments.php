<?php
require_once __DIR__ . "/../control/departments_control.php";
$pageTitle = "Departments";
$activeNav = "departments";
$extraScripts = ["../js/validation.js"];
require __DIR__ . "/partials/admin_layout_top.php";
?>

<div class="page-header">
  <div>
    <h2>Department Management</h2>
    <p>Create, edit, and organize company departments.</p>
  </div>
</div>

<?php if (!empty($errors["general"])): ?>
  <div class="alert alert-error"><span><?= e($errors["general"]) ?></span></div>
<?php endif; ?>

<div class="grid-aside">
  <div class="card">
    <div class="card-header">
      <h3><?= $editingDept ? "Edit Department" : "Add Department" ?></h3>
      <?php if ($editingDept): ?>
        <a href="departments.php" class="btn btn-outline btn-sm">Cancel Edit</a>
      <?php endif; ?>
    </div>

    <form id="departmentForm" method="post" action="departments.php" novalidate>
      <?= csrfField() ?>
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="dept_id" value="<?= $editingDept ? (int) $editingDept["id"] : 0 ?>">

      <div class="form-group">
        <label for="code">Department Code *</label>
        <input type="text" id="code" name="code" class="form-control" value="<?= e($formCode) ?>" placeholder="e.g., ENG, QA, HR">
        <span class="field-error" id="codeErr"><?= e($errors["code"] ?? "") ?></span>
      </div>

      <div class="form-group">
        <label for="name">Department Name *</label>
        <input type="text" id="name" name="name" class="form-control" value="<?= e($formName) ?>" placeholder="e.g., Quality Assurance">
        <span class="field-error" id="nameErr"><?= e($errors["name"] ?? "") ?></span>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" class="form-control" placeholder="Brief summary of responsibilities..."><?= e($formDesc) ?></textarea>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">
          <?= $editingDept ? "Update Department" : "Add Department" ?>
        </button>
      </div>
    </form>
  </div>

  <div class="card">
    <div class="card-header">
      <h3>All Departments (<?= count($departments) ?>)</h3>
    </div>

    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Code</th>
            <th>Department</th>
            <th>Staff</th>
            <th>Active Payroll</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($departments)): ?>
            <tr><td colspan="5" class="empty-state">No departments created yet.</td></tr>
          <?php else: ?>
            <?php foreach ($departments as $dept): ?>
              <tr>
                <td><span class="badge badge-manager"><?= e($dept["code"]) ?></span></td>
                <td>
                  <strong><?= e($dept["name"]) ?></strong>
                  <?php if ($dept["description"] !== ""): ?>
                    <div style="font-size:12.5px;color:var(--text-muted);"><?= e($dept["description"]) ?></div>
                  <?php endif; ?>
                </td>
                <td><?= (int) $dept["employee_count"] ?></td>
                <td><?= e(formatMoney((float) $dept["total_salary"])) ?></td>
                <td>
                  <div class="action-group">
                    <a href="departments.php?edit=<?= (int) $dept["id"] ?>" class="btn btn-outline btn-sm">Edit</a>
                    <form method="post" action="departments.php" data-confirm="Delete department <?= e($dept["name"]) ?>?">
                      <?= csrfField() ?>
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="dept_id" value="<?= (int) $dept["id"] ?>">
                      <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require __DIR__ . "/partials/admin_layout_bottom.php"; ?>

<?php
require_once __DIR__ . "/../control/employees_control.php";
$pageTitle = "Manage Employees";
$activeNav = "employees";
require __DIR__ . "/partials/admin_layout_top.php";
?>

<div class="page-header">
  <div>
    <h2>Employee Directory</h2>
    <p><?= count($employees) ?> record(s) matching current filters.</p>
  </div>
  <div class="action-group">
    <a href="employee_form.php" class="btn btn-primary">+ Add Employee</a>
    <a href="reports.php?export=csv" class="btn btn-outline">Export CSV</a>
  </div>
</div>

<?php if (!empty($errors["general"])): ?>
  <div class="alert alert-error"><span><?= e($errors["general"]) ?></span></div>
<?php endif; ?>

<div class="card">
  <form method="get" action="" class="filter-bar">
    <input type="text" name="q" class="form-control search-input" value="<?= e($search) ?>" placeholder="Search name, email, ID, designation...">

    <select name="role" class="form-control">
      <option value="">All Roles</option>
      <?php foreach (EMS_ROLES as $r): ?>
        <option value="<?= e($r) ?>" <?= $filterRole === $r ? "selected" : "" ?>><?= e(roleLabel($r)) ?></option>
      <?php endforeach; ?>
    </select>

    <select name="department_id" class="form-control">
      <option value="0">All Departments</option>
      <?php foreach ($departments as $d): ?>
        <option value="<?= (int) $d["id"] ?>" <?= $filterDept === (int) $d["id"] ? "selected" : "" ?>><?= e($d["name"]) ?></option>
      <?php endforeach; ?>
    </select>

    <select name="status" class="form-control">
      <option value="">All Status</option>
      <option value="active" <?= $filterStatus === "active" ? "selected" : "" ?>>Active</option>
      <option value="inactive" <?= $filterStatus === "inactive" ? "selected" : "" ?>>Inactive</option>
    </select>

    <button type="submit" class="btn btn-accent">Filter</button>
    <a href="employees.php" class="btn btn-outline">Reset</a>
  </form>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Employee</th>
          <th>Contact</th>
          <th>Role</th>
          <th>Department</th>
          <th>Salary</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($employees)): ?>
          <tr>
            <td colspan="7" class="empty-state">No employees found. Try adjusting filters or add a new employee.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($employees as $emp): ?>
            <?php $isSelf = ((int) $emp["id"] === (int) $_SESSION["user_id"]); ?>
            <tr>
              <td>
                <div class="user-cell">
                  <img src="<?= e(avatarUrl($emp["filename"])) ?>" alt="<?= e($emp["name"]) ?>" class="avatar-sm">
                  <div>
                    <strong><?= e($emp["name"]) ?> <?= $isSelf ? "(You)" : "" ?></strong>
                    <small><?= e($emp["emp_id"]) ?> &middot; <?= e($emp["designation"] ?: "—") ?></small>
                  </div>
                </div>
              </td>
              <td>
                <div><?= e($emp["email"]) ?></div>
                <small style="color:var(--text-muted);"><?= e($emp["phone"]) ?></small>
              </td>
              <td><span class="badge badge-<?= e($emp["role"]) ?>"><?= e(roleLabel($emp["role"])) ?></span></td>
              <td><?= e($emp["department_name"] ?? "Unassigned") ?></td>
              <td><?= e(formatMoney((float) $emp["salary"])) ?></td>
              <td><span class="badge badge-<?= e($emp["status"]) ?>"><?= e(ucfirst($emp["status"])) ?></span></td>
              <td>
                <div class="action-group">
                  <a href="employee_form.php?id=<?= (int) $emp["id"] ?>" class="btn btn-outline btn-sm">Edit</a>

                  <?php if (!$isSelf): ?>
                    <form method="post" action="../control/employees_control.php">
                      <?= csrfField() ?>
                      <input type="hidden" name="action" value="toggle_status">
                      <input type="hidden" name="user_id" value="<?= (int) $emp["id"] ?>">
                      <button type="submit" class="btn btn-warning btn-sm">
                        <?= $emp["status"] === "active" ? "Deactivate" : "Activate" ?>
                      </button>
                    </form>

                    <form method="post" action="../control/employees_control.php" data-confirm="Delete <?= e($emp["name"]) ?> (<?= e($emp["emp_id"]) ?>)? This cannot be undone.">
                      <?= csrfField() ?>
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="user_id" value="<?= (int) $emp["id"] ?>">
                      <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . "/partials/admin_layout_bottom.php"; ?>

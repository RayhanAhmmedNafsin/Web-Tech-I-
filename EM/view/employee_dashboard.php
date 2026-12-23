<?php
require_once __DIR__ . "/../control/employee_control.php";
$pageTitle = "Employee Workspace";
$activeNav = "dashboard";
require __DIR__ . "/partials/admin_layout_top.php";
?>

<div class="page-header">
  <div>
    <h2>Welcome, <?= e($employee["name"] ?? $_SESSION["name"]) ?></h2>
    <p>
      <?= e($employee["designation"] ?? "Employee") ?> &middot;
      Department: <strong><?= e($employee["department_name"] ?? "Unassigned") ?></strong>
    </p>
  </div>
  <a href="viewaccount.php" class="btn btn-outline">My Account</a>
</div>

<?php if ($dbError !== ""): ?>
  <div class="alert alert-error"><span><?= e($dbError) ?></span></div>
<?php endif; ?>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-label">Assigned Tasks</div>
    <div class="stat-value"><?= (int) $taskStats["total"] ?></div>
    <div class="stat-meta">Total assigned to you</div>
  </div>
  <div class="stat-card warning">
    <div class="stat-label">Pending</div>
    <div class="stat-value"><?= (int) $taskStats["pending"] ?></div>
    <div class="stat-meta">Ready to start</div>
  </div>
  <div class="stat-card accent">
    <div class="stat-label">In Progress</div>
    <div class="stat-value"><?= (int) $taskStats["in_progress"] ?></div>
    <div class="stat-meta">Currently working on</div>
  </div>
  <div class="stat-card success">
    <div class="stat-label">Completed</div>
    <div class="stat-value"><?= (int) $taskStats["completed"] ?></div>
    <div class="stat-meta">Finished tasks</div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3>My Assigned Tasks (<?= count($tasks) ?>)</h3>
    <div class="action-group">
      <a href="employee_dashboard.php" class="btn btn-sm <?= $filterStatus === "" ? "btn-primary" : "btn-outline" ?>">All</a>
      <a href="employee_dashboard.php?status=pending" class="btn btn-sm <?= $filterStatus === "pending" ? "btn-primary" : "btn-outline" ?>">Pending</a>
      <a href="employee_dashboard.php?status=in_progress" class="btn btn-sm <?= $filterStatus === "in_progress" ? "btn-primary" : "btn-outline" ?>">In Progress</a>
      <a href="employee_dashboard.php?status=completed" class="btn btn-sm <?= $filterStatus === "completed" ? "btn-primary" : "btn-outline" ?>">Completed</a>
    </div>
  </div>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Task</th>
          <th>Assigned By</th>
          <th>Due Date</th>
          <th>Priority</th>
          <th>Update Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($tasks)): ?>
          <tr><td colspan="5" class="empty-state">No tasks assigned to you yet.</td></tr>
        <?php else: ?>
          <?php foreach ($tasks as $t): ?>
            <tr>
              <td>
                <strong><?= e($t["title"]) ?></strong>
                <?php if ($t["description"] !== ""): ?>
                  <div style="font-size:12.5px;color:var(--text-muted);"><?= e($t["description"]) ?></div>
                <?php endif; ?>
              </td>
              <td><?= e($t["assigned_by_name"]) ?></td>
              <td><?= e($t["due_date"] ?: "—") ?></td>
              <td><span class="badge badge-<?= e($t["priority"]) ?>"><?= e(ucfirst($t["priority"])) ?></span></td>
              <td>
                <form method="post" action="employee_dashboard.php">
                  <?= csrfField() ?>
                  <input type="hidden" name="action" value="update_status">
                  <input type="hidden" name="task_id" value="<?= (int) $t["id"] ?>">
                  <select name="status" class="form-control" style="padding:5px 8px;font-size:12.5px;width:auto;" onchange="this.form.submit()">
                    <option value="pending" <?= $t["status"] === "pending" ? "selected" : "" ?>>Pending</option>
                    <option value="in_progress" <?= $t["status"] === "in_progress" ? "selected" : "" ?>>In Progress</option>
                    <option value="completed" <?= $t["status"] === "completed" ? "selected" : "" ?>>Completed</option>
                  </select>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . "/partials/admin_layout_bottom.php"; ?>

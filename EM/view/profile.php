<?php
require_once __DIR__ . "/../control/dashboard_control.php";
$pageTitle = "Admin Dashboard";
$activeNav = "dashboard";
require __DIR__ . "/partials/admin_layout_top.php";

$totalEmp = max(1, (int) $stats["total_employees"]);
?>

<?php if ($dbError !== ""): ?>
  <div class="alert alert-error"><span><?= e($dbError) ?></span></div>
<?php endif; ?>

<div class="page-header">
  <div>
    <h2>Welcome back, <?= e($_SESSION["name"] ?? "Admin") ?></h2>
    <p>Overview of your organization's employees, departments, and monthly payroll.</p>
  </div>
  <div class="action-group">
    <a href="employee_form.php" class="btn btn-primary">+ Add Employee</a>
    <a href="searchuser.php" class="btn btn-outline">AJAX Search</a>
  </div>
</div>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-label">Total Employees</div>
    <div class="stat-value"><?= (int) $stats["total_employees"] ?></div>
    <div class="stat-meta"><?= (int) $stats["active_employees"] ?> active &middot; <?= (int) $stats["inactive_employees"] ?> inactive</div>
  </div>
  <div class="stat-card success">
    <div class="stat-label">Active Staff</div>
    <div class="stat-value"><?= (int) $stats["active_employees"] ?></div>
    <div class="stat-meta"><?= $stats["total_employees"] > 0 ? round(($stats["active_employees"] / $stats["total_employees"]) * 100) : 0 ?>% of total workforce</div>
  </div>
  <div class="stat-card accent">
    <div class="stat-label">Departments</div>
    <div class="stat-value"><?= (int) $stats["total_departments"] ?></div>
    <div class="stat-meta"><a href="departments.php">Manage departments &rarr;</a></div>
  </div>
  <div class="stat-card warning">
    <div class="stat-label">Monthly Active Payroll</div>
    <div class="stat-value" style="font-size:23px;"><?= e(formatMoney($stats["total_payroll"])) ?></div>
    <div class="stat-meta">Avg salary: <?= e(formatMoney($stats["avg_salary"])) ?></div>
  </div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-header">
      <h3>Employees by Department</h3>
      <a href="reports.php" class="btn btn-outline btn-sm">Full Report</a>
    </div>
    <?php if (empty($deptSummary)): ?>
      <p class="empty-state">No departments yet.</p>
    <?php else: ?>
      <?php foreach ($deptSummary as $dept): ?>
        <?php $pct = round(((int) $dept["total"] / $totalEmp) * 100); ?>
        <div class="bar-row">
          <div class="bar-label">
            <span><strong><?= e($dept["name"]) ?></strong> (<?= e($dept["code"]) ?>)</span>
            <span><?= (int) $dept["total"] ?> staff (<?= $pct ?>%)</span>
          </div>
          <div class="bar-track">
            <div class="bar-fill" style="width: <?= $pct ?>%;"></div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <div class="card">
    <div class="card-header">
      <h3>Distribution by Role</h3>
      <a href="employees.php" class="btn btn-outline btn-sm">View All</a>
    </div>
    <?php if (empty($roleSummary)): ?>
      <p class="empty-state">No employee data available.</p>
    <?php else: ?>
      <?php foreach ($roleSummary as $r): ?>
        <?php $pct = round(((int) $r["total"] / $totalEmp) * 100); ?>
        <div class="bar-row">
          <div class="bar-label">
            <span class="badge badge-<?= e($r["role"]) ?>"><?= e(roleLabel($r["role"])) ?></span>
            <span><?= (int) $r["total"] ?> total &middot; <?= (int) $r["active_count"] ?> active</span>
          </div>
          <div class="bar-track">
            <div class="bar-fill" style="width: <?= $pct ?>%;"></div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-header">
      <h3>Recent Employees</h3>
      <a href="employees.php" class="btn btn-outline btn-sm">Manage All</a>
    </div>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Employee</th>
            <th>Department</th>
            <th>Role</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentUsers)): ?>
            <tr><td colspan="4" class="empty-state">No employees found.</td></tr>
          <?php else: ?>
            <?php foreach ($recentUsers as $u): ?>
              <tr>
                <td>
                  <div class="user-cell">
                    <img src="<?= e(avatarUrl($u["filename"])) ?>" alt="" class="avatar-sm">
                    <div>
                      <strong><?= e($u["name"]) ?></strong>
                      <small><?= e($u["emp_id"]) ?></small>
                    </div>
                  </div>
                </td>
                <td><?= e($u["department_name"]) ?></td>
                <td><span class="badge badge-<?= e($u["role"]) ?>"><?= e(roleLabel($u["role"])) ?></span></td>
                <td><span class="badge badge-<?= e($u["status"]) ?>"><?= e(ucfirst($u["status"])) ?></span></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h3>Recent Admin Activity</h3>
    </div>
    <?php if (empty($recentLogs)): ?>
      <p class="empty-state">No recent activity logged.</p>
    <?php else: ?>
      <ul class="log-list">
        <?php foreach ($recentLogs as $log): ?>
          <li class="log-item">
            <div class="log-item-top">
              <strong><?= e($log["action"]) ?></strong>
              <time><?= e(date("M d, H:i", strtotime($log["created_at"]))) ?></time>
            </div>
            <p><?= e($log["details"]) ?> &mdash; <em><?= e($log["admin_name"]) ?></em></p>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</div>

<?php require __DIR__ . "/partials/admin_layout_bottom.php"; ?>

<?php
require_once __DIR__ . "/../control/reports_control.php";
$pageTitle = "Workforce Reports";
$activeNav = "reports";
require __DIR__ . "/partials/admin_layout_top.php";
?>

<div class="page-header">
  <div>
    <h2>Workforce &amp; Payroll Reports</h2>
    <p>Generated on <?= e(date("F j, Y")) ?> &middot; Summary by department and role.</p>
  </div>
  <div class="action-group no-print">
    <button type="button" class="btn btn-outline" onclick="window.print()">Print Report</button>
    <a href="reports.php?export=csv" class="btn btn-primary">Export CSV</a>
  </div>
</div>

<?php if ($dbError !== ""): ?>
  <div class="alert alert-error"><span><?= e($dbError) ?></span></div>
<?php endif; ?>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-label">Headcount</div>
    <div class="stat-value"><?= (int) $stats["total_employees"] ?></div>
    <div class="stat-meta"><?= (int) $stats["active_employees"] ?> active / <?= (int) $stats["inactive_employees"] ?> inactive</div>
  </div>
  <div class="stat-card accent">
    <div class="stat-label">Departments</div>
    <div class="stat-value"><?= (int) $stats["total_departments"] ?></div>
    <div class="stat-meta">Active organizational units</div>
  </div>
  <div class="stat-card success">
    <div class="stat-label">Monthly Active Payroll</div>
    <div class="stat-value" style="font-size:23px;"><?= e(formatMoney($stats["total_payroll"])) ?></div>
    <div class="stat-meta">Active staff only</div>
  </div>
  <div class="stat-card warning">
    <div class="stat-label">Average Active Salary</div>
    <div class="stat-value" style="font-size:23px;"><?= e(formatMoney($stats["avg_salary"])) ?></div>
    <div class="stat-meta">Across active employees</div>
  </div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-header">
      <h3>Department Summary</h3>
    </div>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Department</th>
            <th>Total</th>
            <th>Active</th>
            <th>Total Payroll</th>
            <th>Avg Salary</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($deptSummary)): ?>
            <tr><td colspan="5" class="empty-state">No department data.</td></tr>
          <?php else: ?>
            <?php foreach ($deptSummary as $d): ?>
              <tr>
                <td><strong><?= e($d["name"]) ?></strong> <small style="color:var(--text-muted);">(<?= e($d["code"]) ?>)</small></td>
                <td><?= (int) $d["total"] ?></td>
                <td><?= (int) $d["active_count"] ?></td>
                <td><?= e(formatMoney((float) $d["total_salary"])) ?></td>
                <td><?= e(formatMoney((float) $d["avg_salary"])) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h3>Role Summary</h3>
    </div>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Role</th>
            <th>Total</th>
            <th>Active</th>
            <th>Active Payroll</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($roleSummary)): ?>
            <tr><td colspan="4" class="empty-state">No role data.</td></tr>
          <?php else: ?>
            <?php foreach ($roleSummary as $r): ?>
              <tr>
                <td><span class="badge badge-<?= e($r["role"]) ?>"><?= e(roleLabel($r["role"])) ?></span></td>
                <td><?= (int) $r["total"] ?></td>
                <td><?= (int) $r["active_count"] ?></td>
                <td><?= e(formatMoney((float) $r["total_salary"])) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3>Complete Employee Roster (<?= count($allUsers) ?>)</h3>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Role</th>
          <th>Department</th>
          <th>Join Date</th>
          <th>Salary</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($allUsers as $u): ?>
          <tr>
            <td><?= e($u["emp_id"]) ?></td>
            <td><?= e($u["name"]) ?></td>
            <td><?= e($u["email"]) ?></td>
            <td><?= e(roleLabel($u["role"])) ?></td>
            <td><?= e($u["department_name"] ?? "Unassigned") ?></td>
            <td><?= e($u["join_date"] ?: "—") ?></td>
            <td><?= e(formatMoney((float) $u["salary"])) ?></td>
            <td><span class="badge badge-<?= e($u["status"]) ?>"><?= e(ucfirst($u["status"])) ?></span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . "/partials/admin_layout_bottom.php"; ?>

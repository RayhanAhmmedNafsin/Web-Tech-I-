<?php
require_once __DIR__ . "/../control/manager_control.php";
$pageTitle = "Manager Dashboard";
$activeNav = "dashboard";
require __DIR__ . "/partials/admin_layout_top.php";
?>

<div class="page-header">
  <div>
    <h2>Welcome, <?= e($_SESSION["name"] ?? "Manager") ?></h2>
    <p>Department: <strong><?= e($deptName) ?></strong> &middot; Manage your team members and assigned tasks.</p>
  </div>
  <div class="action-group">
    <a href="manager_tasks.php" class="btn btn-primary">+ Assign Task</a>
    <a href="searchuser.php" class="btn btn-outline">Team Search</a>
  </div>
</div>

<?php if (!empty($errors["general"])): ?>
  <div class="alert alert-error"><span><?= e($errors["general"]) ?></span></div>
<?php endif; ?>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-label">Team Members</div>
    <div class="stat-value"><?= count($teamMembers) ?></div>
    <div class="stat-meta">In <?= e($deptName) ?></div>
  </div>
  <div class="stat-card accent">
    <div class="stat-label">Total Tasks</div>
    <div class="stat-value"><?= (int) $taskStats["total"] ?></div>
    <div class="stat-meta"><?= (int) $taskStats["in_progress"] ?> in progress</div>
  </div>
  <div class="stat-card warning">
    <div class="stat-label">Pending Tasks</div>
    <div class="stat-value"><?= (int) $taskStats["pending"] ?></div>
    <div class="stat-meta">Awaiting start</div>
  </div>
  <div class="stat-card success">
    <div class="stat-label">Completed Tasks</div>
    <div class="stat-value"><?= (int) $taskStats["completed"] ?></div>
    <div class="stat-meta">Finished deliverables</div>
  </div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-header">
      <h3>Department Team (<?= count($teamMembers) ?>)</h3>
    </div>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Member</th>
            <th>Role</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($teamMembers)): ?>
            <tr><td colspan="3" class="empty-state">No team members assigned to this department.</td></tr>
          <?php else: ?>
            <?php foreach ($teamMembers as $m): ?>
              <tr>
                <td>
                  <div class="user-cell">
                    <img src="<?= e(avatarUrl($m["filename"])) ?>" alt="" class="avatar-sm">
                    <div>
                      <strong><?= e($m["name"]) ?></strong>
                      <small><?= e($m["emp_id"]) ?> &middot; <?= e($m["designation"] ?: "Staff") ?></small>
                    </div>
                  </div>
                </td>
                <td><span class="badge badge-<?= e($m["role"]) ?>"><?= e(roleLabel($m["role"])) ?></span></td>
                <td><span class="badge badge-<?= e($m["status"]) ?>"><?= e(ucfirst($m["status"])) ?></span></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h3>Department Tasks</h3>
      <a href="manager_tasks.php" class="btn btn-outline btn-sm">Manage All</a>
    </div>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Task</th>
            <th>Assignee</th>
            <th>Priority</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($tasks)): ?>
            <tr><td colspan="4" class="empty-state">No tasks created yet.</td></tr>
          <?php else: ?>
            <?php foreach (array_slice($tasks, 0, 6) as $t): ?>
              <tr>
                <td>
                  <strong><?= e($t["title"]) ?></strong>
                  <?php if ($t["due_date"]): ?>
                    <div style="font-size:12px;color:var(--text-muted);">Due: <?= e($t["due_date"]) ?></div>
                  <?php endif; ?>
                </td>
                <td><?= e($t["assignee_name"]) ?></td>
                <td><span class="badge badge-<?= e($t["priority"]) ?>"><?= e(ucfirst($t["priority"])) ?></span></td>
                <td><span class="badge badge-<?= e($t["status"]) ?>"><?= e(ucwords(str_replace("_", " ", $t["status"]))) ?></span></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require __DIR__ . "/partials/admin_layout_bottom.php"; ?>

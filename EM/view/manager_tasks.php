<?php
require_once __DIR__ . "/../control/manager_control.php";
$pageTitle = "Team Tasks";
$activeNav = "tasks";
require __DIR__ . "/partials/admin_layout_top.php";
?>

<div class="page-header">
  <div>
    <h2>Task Management — <?= e($deptName) ?></h2>
    <p>Assign tasks to your department team and track their completion status.</p>
  </div>
</div>

<?php if (!empty($errors["general"])): ?>
  <div class="alert alert-error"><span><?= e($errors["general"]) ?></span></div>
<?php endif; ?>

<div class="grid-aside">
  <div class="card">
    <div class="card-header">
      <h3>Assign New Task</h3>
    </div>

    <form method="post" action="manager_tasks.php" novalidate>
      <?= csrfField() ?>
      <input type="hidden" name="action" value="create_task">

      <div class="form-group">
        <label for="title">Task Title *</label>
        <input type="text" id="title" name="title" class="form-control" placeholder="e.g., Prepare Q1 Report">
        <span class="field-error"><?= e($errors["title"] ?? "") ?></span>
      </div>

      <div class="form-group">
        <label for="assigned_to">Assign To</label>
        <select id="assigned_to" name="assigned_to" class="form-control">
          <option value="0">Unassigned</option>
          <?php foreach ($teamMembers as $m): ?>
            <option value="<?= (int) $m["id"] ?>">
              <?= e($m["name"]) ?> (<?= e(roleLabel($m["role"])) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="priority">Priority</label>
        <select id="priority" name="priority" class="form-control">
          <option value="high">High</option>
          <option value="medium" selected>Medium</option>
          <option value="low">Low</option>
        </select>
      </div>

      <div class="form-group">
        <label for="due_date">Due Date</label>
        <input type="date" id="due_date" name="due_date" class="form-control">
        <span class="field-error"><?= e($errors["due_date"] ?? "") ?></span>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" class="form-control" placeholder="Task instructions or deliverables..."></textarea>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Assign Task</button>
      </div>
    </form>
  </div>

  <div class="card">
    <div class="card-header">
      <h3>Department Tasks (<?= count($tasks) ?>)</h3>
      <div class="action-group">
        <a href="manager_tasks.php" class="btn btn-sm <?= $filterStatus === "" ? "btn-primary" : "btn-outline" ?>">All</a>
        <a href="manager_tasks.php?status=pending" class="btn btn-sm <?= $filterStatus === "pending" ? "btn-primary" : "btn-outline" ?>">Pending</a>
        <a href="manager_tasks.php?status=in_progress" class="btn btn-sm <?= $filterStatus === "in_progress" ? "btn-primary" : "btn-outline" ?>">In Progress</a>
        <a href="manager_tasks.php?status=completed" class="btn btn-sm <?= $filterStatus === "completed" ? "btn-primary" : "btn-outline" ?>">Completed</a>
      </div>
    </div>

    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Task</th>
            <th>Assignee</th>
            <th>Priority</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($tasks)): ?>
            <tr><td colspan="5" class="empty-state">No tasks match the selected filter.</td></tr>
          <?php else: ?>
            <?php foreach ($tasks as $t): ?>
              <tr>
                <td>
                  <strong><?= e($t["title"]) ?></strong>
                  <?php if ($t["description"] !== ""): ?>
                    <div style="font-size:12.5px;color:var(--text-muted);"><?= e($t["description"]) ?></div>
                  <?php endif; ?>
                  <?php if ($t["due_date"]): ?>
                    <small style="color:var(--text-muted);">Due: <?= e($t["due_date"]) ?></small>
                  <?php endif; ?>
                </td>
                <td><?= e($t["assignee_name"]) ?></td>
                <td><span class="badge badge-<?= e($t["priority"]) ?>"><?= e(ucfirst($t["priority"])) ?></span></td>
                <td>
                  <form method="post" action="manager_tasks.php">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="task_id" value="<?= (int) $t["id"] ?>">
                    <select name="status" class="form-control" style="padding:4px 8px;font-size:12.5px;width:auto;" onchange="this.form.submit()">
                      <option value="pending" <?= $t["status"] === "pending" ? "selected" : "" ?>>Pending</option>
                      <option value="in_progress" <?= $t["status"] === "in_progress" ? "selected" : "" ?>>In Progress</option>
                      <option value="completed" <?= $t["status"] === "completed" ? "selected" : "" ?>>Completed</option>
                    </select>
                  </form>
                </td>
                <td>
                  <form method="post" action="manager_tasks.php" data-confirm="Delete task <?= e($t["title"]) ?>?">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="delete_task">
                    <input type="hidden" name="task_id" value="<?= (int) $t["id"] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                  </form>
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

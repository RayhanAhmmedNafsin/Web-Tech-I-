<?php
require_once __DIR__ . "/../control/user_control.php";
$pageTitle = "User Dashboard";
$activeNav = "dashboard";
require __DIR__ . "/partials/admin_layout_top.php";
?>

<div class="page-header">
  <div>
    <h2>Welcome, <?= e($user["name"] ?? $_SESSION["name"]) ?></h2>
    <p>Complete your profile, request employee registration, track approval status, and contact the administrator.</p>
  </div>
  <a href="viewaccount.php" class="btn btn-primary">Complete Profile</a>
</div>

<?php if ($dbError !== ""): ?>
  <div class="alert alert-error"><span><?= e($dbError) ?></span></div>
<?php endif; ?>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-label">Profile Completion</div>
    <div class="stat-value"><?= $profilePct ?>%</div>
    <div class="stat-meta"><a href="viewaccount.php">Update profile details &rarr;</a></div>
  </div>
  <div class="stat-card accent">
    <div class="stat-label">Requests Submitted</div>
    <div class="stat-value"><?= count($requests) ?></div>
    <div class="stat-meta">Employee registration requests</div>
  </div>
  <div class="stat-card warning">
    <div class="stat-label">Pending Approval</div>
    <div class="stat-value"><?= count(array_filter($requests, fn($r) => $r["status"] === "pending")) ?></div>
    <div class="stat-meta">Awaiting Admin review</div>
  </div>
  <div class="stat-card success">
    <div class="stat-label">Admin Messages</div>
    <div class="stat-value"><?= count($messages) ?></div>
    <div class="stat-meta">Messages sent to Administrator</div>
  </div>
</div>

<!-- Employee Registration Request & Approval Tracking -->
<div class="grid-aside" id="requests">
  <div class="card">
    <div class="card-header">
      <h3>Submit Employee Request</h3>
    </div>
    <form method="post" action="user_dashboard.php#requests" novalidate>
      <?= csrfField() ?>
      <input type="hidden" name="action" value="submit_request">

      <div class="form-group">
        <label for="department_id">Preferred Department</label>
        <select id="department_id" name="department_id" class="form-control">
          <option value="">Any / Unspecified</option>
          <?php foreach ($departments as $d): ?>
            <option value="<?= (int) $d["id"] ?>"><?= e($d["name"]) ?> (<?= e($d["code"]) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="designation">Desired Designation *</label>
        <input type="text" id="designation" name="designation" class="form-control" placeholder="e.g., Junior Developer">
        <span class="field-error"><?= e($reqErrors["designation"] ?? "") ?></span>
      </div>

      <div class="form-group">
        <label for="experience">Experience (optional)</label>
        <input type="text" id="experience" name="experience" class="form-control" placeholder="e.g., 1 year in PHP/MySQL">
      </div>

      <div class="form-group">
        <label for="reason">Why are you applying? *</label>
        <textarea id="reason" name="reason" class="form-control" placeholder="Share a short note for the Administrator..."></textarea>
        <span class="field-error"><?= e($reqErrors["reason"] ?? "") ?></span>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Submit Request</button>
      </div>
    </form>
  </div>

  <div class="card">
    <div class="card-header">
      <h3>Track Approval Status (<?= count($requests) ?>)</h3>
    </div>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Position</th>
            <th>Department</th>
            <th>Submitted</th>
            <th>Status</th>
            <th>Admin Note</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($requests)): ?>
            <tr><td colspan="5" class="empty-state">No employee registration requests submitted yet.</td></tr>
          <?php else: ?>
            <?php foreach ($requests as $req): ?>
              <?php
                $badgeClass = $req["status"] === "approved" ? "badge-active" : ($req["status"] === "rejected" ? "badge-inactive" : "badge-pending");
              ?>
              <tr>
                <td>
                  <strong><?= e($req["designation"]) ?></strong>
                  <?php if ($req["experience"] !== ""): ?>
                    <div style="font-size:12px;color:var(--text-muted);"><?= e($req["experience"]) ?></div>
                  <?php endif; ?>
                </td>
                <td><?= e($req["department_name"]) ?></td>
                <td><?= e(date("M d, Y", strtotime($req["created_at"]))) ?></td>
                <td><span class="badge <?= $badgeClass ?>"><?= e(ucfirst($req["status"])) ?></span></td>
                <td><?= e($req["admin_note"] ?: "Waiting for review") ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Contact Administrator -->
<div class="grid-aside" id="contact">
  <div class="card">
    <div class="card-header">
      <h3>Contact Administrator</h3>
    </div>
    <form method="post" action="user_dashboard.php#contact" novalidate>
      <?= csrfField() ?>
      <input type="hidden" name="action" value="contact_admin">

      <div class="form-group">
        <label for="subject">Subject *</label>
        <input type="text" id="subject" name="subject" class="form-control" placeholder="e.g., Question about approval timeline">
        <span class="field-error"><?= e($msgErrors["subject"] ?? "") ?></span>
      </div>

      <div class="form-group">
        <label for="message">Message *</label>
        <textarea id="message" name="message" class="form-control" placeholder="Write your message to the Administrator..."></textarea>
        <span class="field-error"><?= e($msgErrors["message"] ?? "") ?></span>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-accent">Send Message</button>
      </div>
    </form>
  </div>

  <div class="card">
    <div class="card-header">
      <h3>Message History (<?= count($messages) ?>)</h3>
    </div>
    <?php if (empty($messages)): ?>
      <p class="empty-state">You have not sent any messages to the Administrator yet.</p>
    <?php else: ?>
      <ul class="log-list">
        <?php foreach ($messages as $m): ?>
          <li class="log-item">
            <div class="log-item-top">
              <strong><?= e($m["subject"]) ?></strong>
              <time><?= e(date("M d, H:i", strtotime($m["created_at"]))) ?></time>
            </div>
            <p><?= e($m["message"]) ?></p>
            <div style="margin-top:6px;">
              <span class="badge badge-<?= $m["status"] === "replied" ? "active" : "pending" ?>"><?= e(ucfirst($m["status"])) ?></span>
              <?php if ($m["admin_reply"] !== ""): ?>
                <span style="font-size:12.5px;color:var(--navy);margin-left:8px;"><strong>Admin Reply:</strong> <?= e($m["admin_reply"]) ?></span>
              <?php endif; ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</div>

<?php require __DIR__ . "/partials/admin_layout_bottom.php"; ?>

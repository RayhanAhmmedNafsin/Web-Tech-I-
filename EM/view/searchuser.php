<?php
require_once __DIR__ . "/../control/helpers.php";
requireRole(["admin", "manager"]);
$pageTitle = isManagerLoggedIn() ? "Team Search" : "AJAX Live Search";
$activeNav = "search";
$extraScripts = ["../js/search.js"];
require __DIR__ . "/partials/admin_layout_top.php";
?>

<div class="page-header">
  <div>
    <h2>Live Employee Search (AJAX)</h2>
    <p>Uses <code>XMLHttpRequest</code> to query <code>control/searchuser_control.php</code> and render JSON results without reloading.</p>
  </div>
</div>

<div class="card">
  <div class="filter-bar" style="margin-bottom:8px;">
    <input type="search" id="searchkey" class="form-control search-input" placeholder="Type name, email, Employee ID, designation, or department...">
    <select id="searchRole" class="form-control">
      <option value="">All Roles</option>
      <?php foreach (EMS_ROLES as $r): ?>
        <option value="<?= e($r) ?>"><?= e(roleLabel($r)) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div id="searchCount" style="font-size:13px;color:var(--text-muted);margin-bottom:14px;">Loading employees...</div>
  <div id="searchResults"></div>
</div>

<?php require __DIR__ . "/partials/admin_layout_bottom.php"; ?>

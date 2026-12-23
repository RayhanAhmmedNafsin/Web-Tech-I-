<?php
require_once __DIR__ . "/../control/viewaccount_control.php";
$pageTitle = "My Account";
$activeNav = "account";
$extraScripts = ["../js/validation.js"];
require __DIR__ . "/partials/admin_layout_top.php";
?>

<div class="page-header">
  <div>
    <h2>Admin Account Settings</h2>
    <p>Update your personal details, profile photo, and login password.</p>
  </div>
</div>

<?php if (!empty($profileErrors["general"])): ?>
  <div class="alert alert-error"><span><?= e($profileErrors["general"]) ?></span></div>
<?php endif; ?>

<div class="grid-aside">
  <div class="card" style="text-align:center;">
    <img src="<?= e(avatarUrl($user["filename"])) ?>" alt="<?= e($user["name"]) ?>" id="accountPreview" class="avatar-lg" style="width:108px;height:108px;margin:0 auto 14px;">
    <h3 style="margin:0 0 4px;color:var(--navy);"><?= e($user["name"]) ?></h3>
    <p style="margin:0 0 10px;color:var(--text-muted);font-size:13.5px;"><?= e($user["designation"] ?: "Administrator") ?></p>
    <span class="badge badge-admin">Role: <?= e(roleLabel($user["role"])) ?></span>
    <hr style="border:none;border-top:1px solid #eef2f7;margin:18px 0;">
    <div style="text-align:left;font-size:13.5px;color:var(--text-muted);display:grid;gap:6px;">
      <div><strong style="color:var(--text);">Employee ID:</strong> <?= e($user["emp_id"]) ?></div>
      <div><strong style="color:var(--text);">Email:</strong> <?= e($user["email"]) ?></div>
      <div><strong style="color:var(--text);">Joined:</strong> <?= e($user["join_date"] ?: "—") ?></div>
    </div>
  </div>

  <div>
    <div class="card">
      <div class="card-header">
        <h3>Profile Information</h3>
      </div>

      <form action="" method="post" enctype="multipart/form-data" novalidate>
        <?= csrfField() ?>

        <div class="form-grid">
          <div class="form-group">
            <label for="name">Full Name *</label>
            <input type="text" id="name" name="name" class="form-control" value="<?= e($user["name"]) ?>">
            <span class="field-error"><?= e($profileErrors["name"] ?? "") ?></span>
          </div>

          <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" class="form-control" value="<?= e($user["email"]) ?>">
            <span class="field-error"><?= e($profileErrors["email"] ?? "") ?></span>
          </div>

          <div class="form-group">
            <label for="phone">Phone Number *</label>
            <input type="text" id="phone" name="phone" class="form-control" value="<?= e($user["phone"]) ?>">
            <span class="field-error"><?= e($profileErrors["phone"] ?? "") ?></span>
          </div>

          <div class="form-group">
            <label for="designation">Designation</label>
            <input type="text" id="designation" name="designation" class="form-control" value="<?= e($user["designation"]) ?>">
          </div>

          <div class="form-group">
            <label for="department_id">Department</label>
            <select id="department_id" name="department_id" class="form-control">
              <option value="">Unassigned</option>
              <?php foreach ($departments as $d): ?>
                <option value="<?= (int) $d["id"] ?>" <?= (string) ($user["department_id"] ?? "") === (string) $d["id"] ? "selected" : "" ?>>
                  <?= e($d["name"]) ?> (<?= e($d["code"]) ?>)
                </option>
              <?php endforeach; ?>
            </select>
            <span class="field-error"><?= e($profileErrors["department_id"] ?? "") ?></span>
          </div>

          <div class="form-group">
            <label>Gender *</label>
            <div class="radio-group">
              <?php foreach (EMS_GENDERS as $g): ?>
                <label>
                  <input type="radio" name="gender" value="<?= e($g) ?>" <?= $user["gender"] === $g ? "checked" : "" ?>>
                  <?= e($g) ?>
                </label>
              <?php endforeach; ?>
            </div>
            <span class="field-error"><?= e($profileErrors["gender"] ?? "") ?></span>
          </div>

          <div class="form-group full">
            <label for="photo">Update Profile Photo</label>
            <input type="file" id="photo" name="myfile" accept="image/*" class="form-control" data-preview-target="accountPreview">
            <span class="field-hint">JPG, PNG, GIF, or WEBP (max 2 MB)</span>
            <span class="field-error"><?= e($profileErrors["myfile"] ?? "") ?></span>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" name="update_profile" class="btn btn-primary">Save Profile</button>
        </div>
      </form>
    </div>

    <div class="card">
      <div class="card-header">
        <h3>Change Password</h3>
      </div>

      <form id="passwordForm" action="" method="post" novalidate>
        <?= csrfField() ?>

        <div class="form-grid">
          <div class="form-group full">
            <label for="current_password">Current Password *</label>
            <input type="password" id="current_password" name="current_password" class="form-control">
            <span class="field-error" id="currentPassErr"><?= e($passwordErrors["current_password"] ?? "") ?></span>
          </div>

          <div class="form-group">
            <label for="new_password">New Password *</label>
            <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Min 8 chars, A-Z, 0-9">
            <span class="field-error" id="newPassErr"><?= e($passwordErrors["new_password"] ?? "") ?></span>
          </div>

          <div class="form-group">
            <label for="confirm_password">Confirm New Password *</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control">
            <span class="field-error" id="confirmPassErr"><?= e($passwordErrors["confirm_password"] ?? "") ?></span>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" name="change_password" class="btn btn-accent">Update Password</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require __DIR__ . "/partials/admin_layout_bottom.php"; ?>

<?php
/**
 * One-click Database Migration / Fix Helper
 * Visit http://localhost/EM/setup_db.php once to:
 *  1. Add 'user' to users.role ENUM
 *  2. Create the tasks table if missing
 *  3. Seed the default user@ems.com account and sample tasks if missing
 */
require_once __DIR__ . "/model/db.php";

$messages = [];
$hasError = false;

$mydb = new mydb();
$conn = null;
try {
    $conn = $mydb->openConn();

    // 1. Ensure 'user' is allowed in users.role ENUM
    $conn->query("
        ALTER TABLE `users`
        MODIFY `role` ENUM('admin', 'manager', 'employee', 'user', 'accountant')
        NOT NULL DEFAULT 'user'
    ");
    $messages[] = "Updated `users.role` ENUM to include `'user'`.";

    // 2. Create tasks table if missing
    $conn->query("
        CREATE TABLE IF NOT EXISTS `tasks` (
          `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
          `title` VARCHAR(150) NOT NULL,
          `description` VARCHAR(500) NOT NULL DEFAULT '',
          `assigned_to` INT UNSIGNED NULL,
          `assigned_by` INT UNSIGNED NULL,
          `department_id` INT UNSIGNED NULL,
          `priority` ENUM('low', 'medium', 'high') NOT NULL DEFAULT 'medium',
          `status` ENUM('pending', 'in_progress', 'completed') NOT NULL DEFAULT 'pending',
          `due_date` DATE NULL,
          `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          KEY `idx_tasks_dept` (`department_id`),
          KEY `idx_tasks_assigned_to` (`assigned_to`),
          CONSTRAINT `fk_tasks_assigned_to`
            FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`)
            ON DELETE SET NULL ON UPDATE CASCADE,
          CONSTRAINT `fk_tasks_assigned_by`
            FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`)
            ON DELETE SET NULL ON UPDATE CASCADE,
          CONSTRAINT `fk_tasks_department`
            FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
            ON DELETE SET NULL ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    $messages[] = "Verified/created `tasks` table.";

    // 3. Seed default user@ems.com account if missing
    $res = $conn->query("SELECT id FROM `users` WHERE `email` = 'user@ems.com' LIMIT 1");
    if ($res->num_rows === 0) {
        $stmt = $conn->prepare("
            INSERT INTO `users`
              (`emp_id`, `name`, `email`, `password`, `phone`, `gender`, `role`, `department_id`, `designation`, `salary`, `join_date`, `status`, `filename`)
            VALUES ('USR-5001', 'Arif Mahmud', 'user@ems.com', ?, '01711000009', 'Male', 'user', NULL, 'Registered Visitor', 0.00, '2025-10-01', 'active', '')
        ");
        $hash = password_hash("Staff@123", PASSWORD_DEFAULT);
        $stmt->bind_param("s", $hash);
        $stmt->execute();
        $stmt->close();
        $messages[] = "Created demo User account: `user@ems.com` / `Staff@123`.";
    } else {
        $messages[] = "Demo User account `user@ems.com` already exists.";
    }

    // 4. Seed sample tasks if table is empty (lookup real user IDs)
    $taskCount = (int) $conn->query("SELECT COUNT(*) AS cnt FROM `tasks`")->fetch_assoc()["cnt"];
    if ($taskCount === 0) {
        $getUid = function (string $email) use ($conn): ?int {
            $s = $conn->prepare("SELECT id FROM `users` WHERE `email` = ? LIMIT 1");
            $s->bind_param("s", $email);
            $s->execute();
            $r = $s->get_result()->fetch_assoc();
            $s->close();
            return $r ? (int) $r["id"] : null;
        };

        $empIt = $getUid("farhana@ems.com");
        $mgrIt = $getUid("nusrat@ems.com");
        $empOps = $getUid("mahmud@ems.com");
        $mgrOps = $getUid("tasnim@ems.com");

        $seedTasks = [
            ["Build Employee Search API", "Implement prepared-statement JSON search endpoint with role filtering.", $empIt, $mgrIt, 1, "high", "in_progress", "2026-12-28"],
            ["UI Accessibility Review",   "Check color contrast and keyboard navigation across dashboard pages.",   $empIt, $mgrIt, 1, "medium", "pending", "2027-01-05"],
            ["Quarterly Ops Checklist",   "Compile Q4 operational readiness report for department review.",         $empOps, $mgrOps, 4, "high", "in_progress", "2026-12-30"],
            ["Vendor Contact Audit",      "Verify updated phone numbers and SLAs for active suppliers.",            $empOps, $mgrOps, 4, "low", "completed", "2026-12-18"],
        ];

        $ins = $conn->prepare("
            INSERT INTO `tasks` (`title`, `description`, `assigned_to`, `assigned_by`, `department_id`, `priority`, `status`, `due_date`)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        foreach ($seedTasks as $t) {
            $ins->bind_param("ssiiisss", $t[0], $t[1], $t[2], $t[3], $t[4], $t[5], $t[6], $t[7]);
            $ins->execute();
        }
        $ins->close();
        $messages[] = "Seeded 4 sample tasks for Employee & Manager portals.";
    } else {
        $messages[] = "Tasks table already has {$taskCount} task(s).";
    }
    // 5. Create employee_requests table if missing
    $conn->query("
        CREATE TABLE IF NOT EXISTS `employee_requests` (
          `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
          `user_id` INT UNSIGNED NOT NULL,
          `department_id` INT UNSIGNED NULL,
          `designation` VARCHAR(100) NOT NULL DEFAULT '',
          `experience` VARCHAR(100) NOT NULL DEFAULT '',
          `reason` VARCHAR(500) NOT NULL DEFAULT '',
          `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
          `admin_note` VARCHAR(255) NOT NULL DEFAULT '',
          `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          KEY `idx_emp_req_user` (`user_id`),
          CONSTRAINT `fk_emp_req_user`
            FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
            ON DELETE CASCADE ON UPDATE CASCADE,
          CONSTRAINT `fk_emp_req_dept`
            FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
            ON DELETE SET NULL ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    $messages[] = "Verified/created `employee_requests` table.";

    // 6. Create contact_messages table if missing
    $conn->query("
        CREATE TABLE IF NOT EXISTS `contact_messages` (
          `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
          `user_id` INT UNSIGNED NOT NULL,
          `subject` VARCHAR(150) NOT NULL,
          `message` VARCHAR(1000) NOT NULL,
          `status` ENUM('open', 'replied', 'closed') NOT NULL DEFAULT 'open',
          `admin_reply` VARCHAR(500) NOT NULL DEFAULT '',
          `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          KEY `idx_contact_user` (`user_id`),
          CONSTRAINT `fk_contact_user`
            FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
            ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    $messages[] = "Verified/created `contact_messages` table.";
} catch (Throwable $ex) {
    $hasError = true;
    $messages[] = "Error: " . $ex->getMessage();
} finally {
    $mydb->closeConn($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Database Setup — EMS</title>
  <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
</head>
<body>
  <div class="auth-container">
    <div class="auth-card wide">
      <h1><?= $hasError ? "Database Setup Issue" : "Database Updated Successfully!" ?></h1>
      <p class="auth-sub">All 4 roles (Admin, Manager, Employee, User) and tasks are ready.</p>
      <div class="alert <?= $hasError ? "alert-error" : "alert-success" ?>" style="display:block;">
        <?php foreach ($messages as $m): ?>
          <div>• <?= htmlspecialchars($m, ENT_QUOTES, "UTF-8") ?></div>
        <?php endforeach; ?>
      </div>
      <div class="form-actions" style="justify-content:center;">
        <a href="view/home.php" class="btn btn-primary">Go to Home</a>
        <a href="view/login.php" class="btn btn-accent">Go to Login</a>
        <a href="view/registration.php" class="btn btn-outline">Go to Register</a>
      </div>
    </div>
  </div>
</body>
</html>

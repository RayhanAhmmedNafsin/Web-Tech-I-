<?php
/**
 * Database Model Class (MVC - Model Layer)
 * Uses MySQLi prepared statements for all queries to prevent SQL injection.
 */

class mydb
{
    private string $host = "localhost";
    private string $username = "root";
    private string $password = "";
    private string $dbname = "employee_management";

    public function openConn(): mysqli
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $conn = new mysqli($this->host, $this->username, $this->password, $this->dbname);
        $conn->set_charset("utf8mb4");
        return $conn;
    }

    public function closeConn(?mysqli $conn): void
    {
        if ($conn instanceof mysqli) {
            $conn->close();
        }
    }

    // ------------------------------------------------------------------
    // Authentication & User Account Queries
    // ------------------------------------------------------------------

    public function createUser(
        mysqli $conn,
        string $empId,
        string $name,
        string $email,
        string $hashedPassword,
        string $phone,
        string $gender,
        string $role,
        ?int $departmentId,
        string $designation,
        float $salary,
        ?string $joinDate,
        string $status,
        string $filename
    ): int {
        $sql = "INSERT INTO users
                (emp_id, name, email, password, phone, gender, role, department_id, designation, salary, join_date, status, filename)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sssssssisdsss",
            $empId,
            $name,
            $email,
            $hashedPassword,
            $phone,
            $gender,
            $role,
            $departmentId,
            $designation,
            $salary,
            $joinDate,
            $status,
            $filename
        );
        $stmt->execute();
        $insertId = (int) $stmt->insert_id;
        $stmt->close();
        return $insertId;
    }

    public function checkLogin(mysqli $conn, string $email, string $password, string $role): ?array
    {
        $sql = "SELECT u.*, d.name AS department_name, d.code AS department_code
                FROM users u
                LEFT JOIN departments d ON u.department_id = d.id
                WHERE u.email = ? AND u.role = ?
                LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $email, $role);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && $user["status"] === "active" && password_verify($password, $user["password"])) {
            return $user;
        }
        return null;
    }

    public function getUserByEmail(mysqli $conn, string $email): ?array
    {
        $sql = "SELECT u.*, d.name AS department_name, d.code AS department_code
                FROM users u
                LEFT JOIN departments d ON u.department_id = d.id
                WHERE u.email = ?
                LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $user ?: null;
    }

    public function getUserByEmpId(mysqli $conn, string $empId): ?array
    {
        $sql = "SELECT id, emp_id FROM users WHERE emp_id = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $empId);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $user ?: null;
    }

    public function getUserById(mysqli $conn, int $id): ?array
    {
        $sql = "SELECT u.*, d.name AS department_name, d.code AS department_code
                FROM users u
                LEFT JOIN departments d ON u.department_id = d.id
                WHERE u.id = ?
                LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $user ?: null;
    }

    public function emailExistsExcept(mysqli $conn, string $email, int $excludeId = 0): bool
    {
        $sql = "SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $email, $excludeId);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function empIdExistsExcept(mysqli $conn, string $empId, int $excludeId = 0): bool
    {
        $sql = "SELECT id FROM users WHERE emp_id = ? AND id != ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $empId, $excludeId);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function updateProfile(
        mysqli $conn,
        int $id,
        string $name,
        string $email,
        string $phone,
        string $gender,
        ?int $departmentId,
        string $designation,
        string $filename
    ): bool {
        $sql = "UPDATE users
                SET name = ?, email = ?, phone = ?, gender = ?, department_id = ?, designation = ?, filename = ?
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssissi", $name, $email, $phone, $gender, $departmentId, $designation, $filename, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function updatePassword(mysqli $conn, int $id, string $hashedPassword): bool
    {
        $sql = "UPDATE users SET password = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $hashedPassword, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // ------------------------------------------------------------------
    // Employee Management (Admin CRUD)
    // ------------------------------------------------------------------

    public function getAllUsers(
        mysqli $conn,
        string $search = "",
        string $role = "",
        int $departmentId = 0,
        string $status = ""
    ): array {
        $sql = "SELECT u.id, u.emp_id, u.name, u.email, u.phone, u.gender, u.role,
                       u.department_id, d.name AS department_name, d.code AS department_code,
                       u.designation, u.salary, u.join_date, u.status, u.filename, u.created_at
                FROM users u
                LEFT JOIN departments d ON u.department_id = d.id
                WHERE 1 = 1";
        $params = [];
        $types = "";

        if ($search !== "") {
            $like = "%" . $search . "%";
            $sql .= " AND (u.name LIKE ? OR u.email LIKE ? OR u.emp_id LIKE ? OR u.designation LIKE ? OR d.name LIKE ?)";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $types .= "sssss";
        }
        if ($role !== "") {
            $sql .= " AND u.role = ?";
            $params[] = $role;
            $types .= "s";
        }
        if ($departmentId > 0) {
            $sql .= " AND u.department_id = ?";
            $params[] = $departmentId;
            $types .= "i";
        }
        if ($status !== "") {
            $sql .= " AND u.status = ?";
            $params[] = $status;
            $types .= "s";
        }

        $sql .= " ORDER BY u.created_at DESC, u.id DESC";

        $stmt = $conn->prepare($sql);
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function updateUserByAdmin(
        mysqli $conn,
        int $id,
        string $empId,
        string $name,
        string $email,
        string $phone,
        string $gender,
        string $role,
        ?int $departmentId,
        string $designation,
        float $salary,
        ?string $joinDate,
        string $status,
        string $filename
    ): bool {
        $sql = "UPDATE users
                SET emp_id = ?, name = ?, email = ?, phone = ?, gender = ?, role = ?,
                    department_id = ?, designation = ?, salary = ?, join_date = ?, status = ?, filename = ?
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssssisdsssi",
            $empId,
            $name,
            $email,
            $phone,
            $gender,
            $role,
            $departmentId,
            $designation,
            $salary,
            $joinDate,
            $status,
            $filename,
            $id
        );
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function toggleUserStatus(mysqli $conn, int $id, string $newStatus): bool
    {
        $sql = "UPDATE users SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $newStatus, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function deleteUserById(mysqli $conn, int $id): bool
    {
        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function searchUsersAjax(mysqli $conn, string $keyword, string $role = "", int $departmentId = 0): array
    {
        $sql = "SELECT u.id, u.emp_id, u.name, u.email, u.phone, u.gender, u.role,
                       COALESCE(d.name, 'Unassigned') AS department,
                       u.designation, u.salary, u.join_date, u.status, u.filename
                FROM users u
                LEFT JOIN departments d ON u.department_id = d.id
                WHERE 1 = 1";
        $params = [];
        $types = "";

        if ($keyword !== "") {
            $like = "%" . $keyword . "%";
            $sql .= " AND (u.name LIKE ? OR u.email LIKE ? OR u.emp_id LIKE ? OR u.designation LIKE ? OR d.name LIKE ?)";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $types .= "sssss";
        }
        if ($role !== "") {
            $sql .= " AND u.role = ?";
            $params[] = $role;
            $types .= "s";
        }
        if ($departmentId > 0) {
            $sql .= " AND u.department_id = ?";
            $params[] = $departmentId;
            $types .= "i";
        }

        $sql .= " ORDER BY u.name ASC LIMIT 25";

        $stmt = $conn->prepare($sql);
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // ------------------------------------------------------------------
    // Department Management (Admin CRUD)
    // ------------------------------------------------------------------

    public function getAllDepartments(mysqli $conn): array
    {
        $sql = "SELECT d.id, d.code, d.name, d.description, d.created_at,
                       COUNT(u.id) AS employee_count,
                       COALESCE(SUM(CASE WHEN u.status = 'active' THEN u.salary ELSE 0 END), 0) AS total_salary
                FROM departments d
                LEFT JOIN users u ON u.department_id = d.id
                GROUP BY d.id
                ORDER BY d.name ASC";
        $result = $conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getDepartmentById(mysqli $conn, int $id): ?array
    {
        $sql = "SELECT * FROM departments WHERE id = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $dept = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $dept ?: null;
    }

    public function departmentExists(mysqli $conn, string $code, string $name, int $excludeId = 0): bool
    {
        $sql = "SELECT id FROM departments WHERE (code = ? OR name = ?) AND id != ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $code, $name, $excludeId);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function createDepartment(mysqli $conn, string $code, string $name, string $description): int
    {
        $sql = "INSERT INTO departments (code, name, description) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $code, $name, $description);
        $stmt->execute();
        $id = (int) $stmt->insert_id;
        $stmt->close();
        return $id;
    }

    public function updateDepartment(mysqli $conn, int $id, string $code, string $name, string $description): bool
    {
        $sql = "UPDATE departments SET code = ?, name = ?, description = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $code, $name, $description, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function countEmployeesInDepartment(mysqli $conn, int $id): int
    {
        $sql = "SELECT COUNT(*) AS cnt FROM users WHERE department_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $count = (int) $stmt->get_result()->fetch_assoc()["cnt"];
        $stmt->close();
        return $count;
    }

    public function deleteDepartment(mysqli $conn, int $id): bool
    {
        $sql = "DELETE FROM departments WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // ------------------------------------------------------------------
    // Dashboard Stats, Reports & Activity Logs
    // ------------------------------------------------------------------

    public function getDashboardStats(mysqli $conn): array
    {
        $stats = [
            "total_employees" => 0,
            "active_employees" => 0,
            "inactive_employees" => 0,
            "total_departments" => 0,
            "total_payroll" => 0.0,
            "avg_salary" => 0.0,
        ];

        $res = $conn->query("
            SELECT
                COUNT(*) AS total_employees,
                SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) AS active_employees,
                SUM(CASE WHEN status = 'inactive' THEN 1 ELSE 0 END) AS inactive_employees,
                COALESCE(SUM(CASE WHEN status = 'active' THEN salary ELSE 0 END), 0) AS total_payroll,
                COALESCE(AVG(CASE WHEN status = 'active' THEN salary ELSE NULL END), 0) AS avg_salary
            FROM users
        ");
        if ($row = $res->fetch_assoc()) {
            $stats["total_employees"] = (int) $row["total_employees"];
            $stats["active_employees"] = (int) $row["active_employees"];
            $stats["inactive_employees"] = (int) $row["inactive_employees"];
            $stats["total_payroll"] = (float) $row["total_payroll"];
            $stats["avg_salary"] = (float) $row["avg_salary"];
        }

        $deptRes = $conn->query("SELECT COUNT(*) AS cnt FROM departments");
        $stats["total_departments"] = (int) $deptRes->fetch_assoc()["cnt"];

        return $stats;
    }

    public function getRoleSummary(mysqli $conn): array
    {
        $sql = "SELECT role,
                       COUNT(*) AS total,
                       SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) AS active_count,
                       COALESCE(SUM(CASE WHEN status = 'active' THEN salary ELSE 0 END), 0) AS total_salary
                FROM users
                GROUP BY role
                ORDER BY total DESC";
        return $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function getDepartmentSummary(mysqli $conn): array
    {
        $sql = "SELECT d.id, d.code, d.name,
                       COUNT(u.id) AS total,
                       SUM(CASE WHEN u.status = 'active' THEN 1 ELSE 0 END) AS active_count,
                       COALESCE(SUM(CASE WHEN u.status = 'active' THEN u.salary ELSE 0 END), 0) AS total_salary,
                       COALESCE(AVG(CASE WHEN u.status = 'active' THEN u.salary ELSE NULL END), 0) AS avg_salary
                FROM departments d
                LEFT JOIN users u ON u.department_id = d.id
                GROUP BY d.id
                ORDER BY total DESC, d.name ASC";
        return $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function getRecentUsers(mysqli $conn, int $limit = 6): array
    {
        $sql = "SELECT u.id, u.emp_id, u.name, u.email, u.role, u.designation, u.status, u.join_date, u.filename,
                       COALESCE(d.name, 'Unassigned') AS department_name
                FROM users u
                LEFT JOIN departments d ON u.department_id = d.id
                ORDER BY u.created_at DESC, u.id DESC
                LIMIT ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function logActivity(mysqli $conn, ?int $adminId, string $action, string $details = ""): void
    {
        $sql = "INSERT INTO activity_logs (admin_id, action, details) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iss", $adminId, $action, $details);
        $stmt->execute();
        $stmt->close();
    }

    public function getRecentLogs(mysqli $conn, int $limit = 8): array
    {
        $sql = "SELECT l.id, l.action, l.details, l.created_at,
                       COALESCE(u.name, 'System') AS admin_name
                FROM activity_logs l
                LEFT JOIN users u ON l.admin_id = u.id
                ORDER BY l.created_at DESC, l.id DESC
                LIMIT ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // ------------------------------------------------------------------
    // Manager Task Management
    // ------------------------------------------------------------------

    public function getTasksByDepartment(mysqli $conn, int $departmentId, string $status = ""): array
    {
        $sql = "SELECT t.id, t.title, t.description, t.assigned_to, t.assigned_by,
                       t.department_id, t.priority, t.status, t.due_date, t.created_at,
                       COALESCE(u.name, 'Unassigned') AS assignee_name,
                       COALESCE(u.emp_id, '') AS assignee_emp_id,
                       COALESCE(m.name, 'System') AS assigned_by_name
                FROM tasks t
                LEFT JOIN users u ON t.assigned_to = u.id
                LEFT JOIN users m ON t.assigned_by = m.id
                WHERE t.department_id = ?";
        $params = [$departmentId];
        $types = "i";

        if ($status !== "") {
            $sql .= " AND t.status = ?";
            $params[] = $status;
            $types .= "s";
        }

        $sql .= " ORDER BY FIELD(t.status, 'in_progress', 'pending', 'completed'),
                           FIELD(t.priority, 'high', 'medium', 'low'),
                           t.due_date ASC, t.id DESC";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function getTaskStatsByDepartment(mysqli $conn, int $departmentId): array
    {
        $sql = "SELECT
                    COUNT(*) AS total,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending,
                    SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) AS in_progress,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed
                FROM tasks
                WHERE department_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $departmentId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return [
            "total" => (int) ($row["total"] ?? 0),
            "pending" => (int) ($row["pending"] ?? 0),
            "in_progress" => (int) ($row["in_progress"] ?? 0),
            "completed" => (int) ($row["completed"] ?? 0),
        ];
    }

    public function getTaskById(mysqli $conn, int $id): ?array
    {
        $sql = "SELECT * FROM tasks WHERE id = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function createTask(
        mysqli $conn,
        string $title,
        string $description,
        ?int $assignedTo,
        ?int $assignedBy,
        int $departmentId,
        string $priority,
        ?string $dueDate
    ): int {
        $sql = "INSERT INTO tasks (title, description, assigned_to, assigned_by, department_id, priority, status, due_date)
                VALUES (?, ?, ?, ?, ?, ?, 'pending', ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssiiiss", $title, $description, $assignedTo, $assignedBy, $departmentId, $priority, $dueDate);
        $stmt->execute();
        $id = (int) $stmt->insert_id;
        $stmt->close();
        return $id;
    }

    public function updateTaskStatus(mysqli $conn, int $taskId, int $departmentId, string $status): bool
    {
        $sql = "UPDATE tasks SET status = ? WHERE id = ? AND department_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sii", $status, $taskId, $departmentId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function deleteTask(mysqli $conn, int $taskId, int $departmentId): bool
    {
        $sql = "DELETE FROM tasks WHERE id = ? AND department_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $taskId, $departmentId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function getTasksByAssignee(mysqli $conn, int $userId, string $status = ""): array
    {
        $sql = "SELECT t.id, t.title, t.description, t.priority, t.status, t.due_date, t.created_at,
                       COALESCE(d.name, 'General') AS department_name,
                       COALESCE(m.name, 'Manager') AS assigned_by_name
                FROM tasks t
                LEFT JOIN departments d ON t.department_id = d.id
                LEFT JOIN users m ON t.assigned_by = m.id
                WHERE t.assigned_to = ?";
        $params = [$userId];
        $types = "i";

        if ($status !== "") {
            $sql .= " AND t.status = ?";
            $params[] = $status;
            $types .= "s";
        }

        $sql .= " ORDER BY FIELD(t.status, 'in_progress', 'pending', 'completed'),
                           FIELD(t.priority, 'high', 'medium', 'low'),
                           t.due_date ASC, t.id DESC";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function updateTaskStatusByAssignee(mysqli $conn, int $taskId, int $userId, string $status): bool
    {
        $sql = "UPDATE tasks SET status = ? WHERE id = ? AND assigned_to = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sii", $status, $taskId, $userId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // ------------------------------------------------------------------
    // User Portal: Employee Registration Requests & Contact Admin
    // ------------------------------------------------------------------

    public function createEmployeeRequest(
        mysqli $conn,
        int $userId,
        ?int $departmentId,
        string $designation,
        string $experience,
        string $reason
    ): int {
        $sql = "INSERT INTO employee_requests (user_id, department_id, designation, experience, reason, status)
                VALUES (?, ?, ?, ?, ?, 'pending')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisss", $userId, $departmentId, $designation, $experience, $reason);
        $stmt->execute();
        $id = (int) $stmt->insert_id;
        $stmt->close();
        return $id;
    }

    public function getEmployeeRequestsByUser(mysqli $conn, int $userId): array
    {
        $sql = "SELECT r.*, COALESCE(d.name, 'Any / Unspecified') AS department_name
                FROM employee_requests r
                LEFT JOIN departments d ON r.department_id = d.id
                WHERE r.user_id = ?
                ORDER BY r.created_at DESC, r.id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function createContactMessage(mysqli $conn, int $userId, string $subject, string $message): int
    {
        $sql = "INSERT INTO contact_messages (user_id, subject, message, status) VALUES (?, ?, ?, 'open')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iss", $userId, $subject, $message);
        $stmt->execute();
        $id = (int) $stmt->insert_id;
        $stmt->close();
        return $id;
    }

    public function getContactMessagesByUser(mysqli $conn, int $userId): array
    {
        $sql = "SELECT * FROM contact_messages WHERE user_id = ? ORDER BY created_at DESC, id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }
}

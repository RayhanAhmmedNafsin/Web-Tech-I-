<?php
/**
 * AJAX Live Search Controller (returns JSON)
 * Matches WT_Fall2026 XMLHttpRequest pattern, upgraded with prepared statements & safe JSON.
 */

require_once __DIR__ . "/../model/db.php";
require_once __DIR__ . "/helpers.php";

header("Content-Type: application/json; charset=UTF-8");

if (!isAdminLoggedIn() && !isManagerLoggedIn()) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized", "results" => []]);
    exit;
}

$keyword = trim($_GET["searchkey"] ?? "");
$role = trim($_GET["role"] ?? "");

if ($role !== "" && !in_array($role, EMS_ROLES, true)) {
    $role = "";
}

// Managers search strictly within their own department
$scopeDeptId = isManagerLoggedIn() ? (int) ($_SESSION["department_id"] ?? 0) : 0;

$mydb = new mydb();
$conn = null;
try {
    $conn = $mydb->openConn();
    $rows = $mydb->searchUsersAjax($conn, $keyword, $role, $scopeDeptId);

    $results = [];
    foreach ($rows as $row) {
        $results[] = [
            "id" => (int) $row["id"],
            "emp_id" => $row["emp_id"],
            "name" => $row["name"],
            "email" => $row["email"],
            "phone" => $row["phone"],
            "gender" => $row["gender"],
            "role" => $row["role"],
            "department" => $row["department"],
            "designation" => $row["designation"],
            "salary" => isAdminLoggedIn() ? (float) $row["salary"] : null,
            "join_date" => $row["join_date"] ?? "",
            "status" => $row["status"],
            "avatar" => avatarUrl($row["filename"]),
            "can_edit" => isAdminLoggedIn(),
        ];
    }

    echo json_encode(["count" => count($results), "results" => $results]);
} catch (Throwable $ex) {
    http_response_code(500);
    echo json_encode(["error" => "Search failed due to server error.", "results" => []]);
} finally {
    $mydb->closeConn($conn);
}

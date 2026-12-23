<?php
/**
 * Reports & CSV Export Controller (Admin Role)
 */

require_once __DIR__ . "/../model/db.php";
require_once __DIR__ . "/helpers.php";

requireAdmin();

$stats = [
    "total_employees" => 0,
    "active_employees" => 0,
    "inactive_employees" => 0,
    "total_departments" => 0,
    "total_payroll" => 0.0,
    "avg_salary" => 0.0,
];
$deptSummary = [];
$roleSummary = [];
$allUsers = [];
$dbError = "";

/** Neutralize spreadsheet formula injection when exporting CSV cells. */
function csvSafe(string $value): string
{
    if ($value !== "" && in_array($value[0], ["=", "+", "-", "@", "\t", "\r"], true)) {
        return "'" . $value;
    }
    return $value;
}

$mydb = new mydb();
$conn = null;
try {
    $conn = $mydb->openConn();
    $stats = $mydb->getDashboardStats($conn);
    $deptSummary = $mydb->getDepartmentSummary($conn);
    $roleSummary = $mydb->getRoleSummary($conn);
    $allUsers = $mydb->getAllUsers($conn);

    if (($_GET["export"] ?? "") === "csv") {
        $filename = "employees_report_" . date("Y-m-d") . ".csv";
        header("Content-Type: text/csv; charset=UTF-8");
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen("php://output", "w");
        fputcsv($out, ["Employee ID", "Name", "Email", "Phone", "Gender", "Role", "Department", "Designation", "Salary", "Join Date", "Status"]);
        foreach ($allUsers as $u) {
            fputcsv($out, [
                csvSafe($u["emp_id"]),
                csvSafe($u["name"]),
                csvSafe($u["email"]),
                csvSafe($u["phone"]),
                csvSafe($u["gender"]),
                csvSafe(roleLabel($u["role"])),
                csvSafe($u["department_name"] ?? "Unassigned"),
                csvSafe($u["designation"]),
                number_format((float) $u["salary"], 2, ".", ""),
                csvSafe($u["join_date"] ?? ""),
                csvSafe(ucfirst($u["status"])),
            ]);
        }
        fclose($out);
        $mydb->logActivity($conn, (int) $_SESSION["user_id"], "Report Exported", "Exported employee report to CSV (" . count($allUsers) . " rows).");
        exit;
    }
} catch (Throwable $ex) {
    $dbError = "Unable to generate reports. Verify MySQL is running.";
} finally {
    $mydb->closeConn($conn);
}

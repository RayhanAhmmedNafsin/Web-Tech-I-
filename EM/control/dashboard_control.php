<?php
/**
 * Admin Dashboard Controller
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
$roleSummary = [];
$deptSummary = [];
$recentUsers = [];
$recentLogs = [];
$dbError = "";

$mydb = new mydb();
$conn = null;
try {
    $conn = $mydb->openConn();
    $stats = $mydb->getDashboardStats($conn);
    $roleSummary = $mydb->getRoleSummary($conn);
    $deptSummary = $mydb->getDepartmentSummary($conn);
    $recentUsers = $mydb->getRecentUsers($conn, 6);
    $recentLogs = $mydb->getRecentLogs($conn, 7);
} catch (Throwable $ex) {
    $dbError = "Unable to load dashboard data. Verify MySQL is running.";
} finally {
    $mydb->closeConn($conn);
}

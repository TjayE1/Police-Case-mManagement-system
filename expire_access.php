<?php
/**
 * AUTO-EXPIRY CRON JOB
 * Run this script daily to revoke expired access
 * Setup: Add to Windows Task Scheduler or run manually
 * Command: php c:\Users\IOT PROJECT\htdocs\POLICE_MGT\expire_access.php
 */

require_once "CONFIG_db/db_connect.php";

// Find expired access
$expired = $conn->query("
    SELECT aa.*, u.first_name, u.last_name, c.case_number
    FROM approved_access aa
    JOIN users u ON aa.citizen_id = u.user_id
    JOIN cases c ON aa.case_id = c.case_id
    WHERE aa.expires_at < NOW() AND aa.revoked = 0
");

$count = 0;

while ($row = $expired->fetch_assoc()) {
    // Revoke access
    $upd = $conn->prepare("UPDATE approved_access SET revoked = 1 WHERE access_id = ?");
    $upd->bind_param("i", $row['access_id']);
    $upd->execute();
    
    // Notify citizen
    $notif = $conn->prepare("
        INSERT INTO notifications (to_user_id, title, message, is_read, created_at)
        VALUES (?, 'Case Access Expired', ?, 0, NOW())
    ");
    $msg = "Your access to case " . $row['case_number'] . " has expired.";
    $notif->bind_param("is", $row['citizen_id'], $msg);
    $notif->execute();
    
    // Log activity
    $log = $conn->prepare("
        INSERT INTO activity_logs (user_id, action, entity, entity_id, created_at)
        VALUES (?, 'Access Expired', 'approved_access', ?, NOW())
    ");
    $log->bind_param("ii", $row['citizen_id'], $row['access_id']);
    $log->execute();
    
    $count++;
}

echo date("Y-m-d H:i:s") . " - Expired $count access permissions\n";
?>

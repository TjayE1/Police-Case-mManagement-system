<?php
session_name("pcms_official_session");
session_start();

// Store role before destroying session
$role_id = $_SESSION['role_id'] ?? null;

// Destroy session
session_unset();
session_destroy();

// Redirect based on role
if ($role_id == 5) {
    // Citizen
    header("Location: Citizen/Clogin.php");
} else {
    // Admin, DPC, Sergeant, Officer
    header("Location: login.php");
}
exit();

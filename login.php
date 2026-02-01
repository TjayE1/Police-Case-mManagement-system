<?php
session_name("pcms_official_session");
session_start();
require_once "CONFIG_db/db_connect.php";

$msg = "";

/*==========================================================
  1. LOGIN SUBMISSION
===========================================================*/
if (isset($_POST['login'])) {

    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("
        SELECT user_id, first_name, last_name, email, password_hash, role_id, two_factor_enabled
        FROM users 
        WHERE email=? 
        AND role_id IN (1,2,3,4)
        AND status='active'
        LIMIT 1
    ");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {

        $user = $res->fetch_assoc();
        $fullName = $user["first_name"] . " " . $user["last_name"];

        if (password_verify($password, $user['password_hash'])) {

            /*============================
                2FA REQUIRED - COMMENTED OUT
            ==============================*/
            /*
            if ((int)$user['two_factor_enabled'] === 1) {

                $otp = rand(100000, 999999);

                $_SESSION["pending_user"]   = $user;
                $_SESSION["2fa_code"]       = $otp;
                $_SESSION["2fa_expires"]    = time() + 300;  // 5 minutes

                // SEND EMAIL
                $to = $user["email"];
                $subject = "Your PCMS Verification Code";
                $message = "Hello $fullName,\n\nYour verification code is: $otp\nExpires in 5 minutes.";
                $headers = "From: no-reply@pcms.ug";

                @mail($to, $subject, $message, $headers);

                // DEBUG ON LOCALHOST
                if ($_SERVER["SERVER_NAME"] === "localhost") {
                    $_SESSION["debug_otp"] = $otp;
                }

                $msg = "A verification code has been sent to your email.";
            }
            else {
            */

            // Direct login for all users (2FA disabled)
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role_id'] = $user['role_id'];
            $_SESSION['name']    = $fullName;

            switch ($user['role_id']) {
                case 1: header("Location: Admin/Dash.php"); break;
                case 2: header("Location: DPC/Dash.php"); break;
                case 3: header("Location: sEARGENT/Dash.php"); break;
                case 4: header("Location: OFFICER/Dash.php"); break;
            }
            exit();
            
            // } // End of commented 2FA block

        } else {
            $msg = "Incorrect password.";
        }
    } else {
        $msg = "No matching account found.";
    }
}


/*==========================================================
  2. OTP VERIFICATION - COMMENTED OUT
===========================================================*/
/*
if (isset($_POST["verify_otp"])) {

    if (!isset($_SESSION["pending_user"])) {
        $msg = "Session expired. Please log in again.";
    }
    else {

        $input   = trim($_POST["otp"]);
        $real    = $_SESSION["2fa_code"];
        $expires = $_SESSION["2fa_expires"];
        $user    = $_SESSION["pending_user"];
        $fullName = $user["first_name"] . " " . $user["last_name"];

        if (time() > $expires) {
            $msg = "OTP expired. Please login again.";
            unset($_SESSION["pending_user"], $_SESSION["2fa_code"], $_SESSION["2fa_expires"]);
        }
        elseif ($input == $real) {

            unset($_SESSION["pending_user"], $_SESSION["2fa_code"], $_SESSION["2fa_expires"], $_SESSION["debug_otp"]);

            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["role_id"] = $user["role_id"];
            $_SESSION["name"]    = $fullName;

            switch ($user["role_id"]) {
                case 1: header("Location: Admin/Dash.php"); break;
                case 2: header("Location: DPC/Dash.php"); break;
                case 3: header("Location: sEARGENT/Dash.php"); break;
                case 4: header("Location: OFFICER/Dash.php"); break;
            }
            exit();
        }
        else {
            $msg = "Incorrect OTP.";
        }
    }
}
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Police Official Login | PCMS</title>
<link rel="stylesheet" href="ASSETS/CSS/style.css">
<style>
.login-wrapper {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #0A1A44 0%, #0F1B45 100%);
    padding: 20px;
}

.login-container {
    background: #121E4A;
    width: 100%;
    max-width: 450px;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
    border: 2px solid rgba(255, 215, 0, 0.3);
}

.login-header {
    text-align: center;
    margin-bottom: 35px;
}

.login-logo {
    font-size: 48px;
    margin-bottom: 15px;
}

.login-header h2 {
    color: #FFD700;
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.login-header p {
    color: #B0B8C8;
    font-size: 14px;
    margin: 0;
}

.login-alert {
    background: rgba(255, 215, 0, 0.15);
    border-left: 4px solid #FFD700;
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 25px;
    color: #FFD700;
    font-size: 14px;
}

.login-alert.error {
    background: rgba(239, 68, 68, 0.15);
    border-left-color: #ef4444;
    color: #fca5a5;
}

.login-alert.debug {
    background: rgba(251, 191, 36, 0.15);
    border-left-color: #fbbf24;
    color: #fde047;
    font-weight: 600;
}

.login-form label {
    display: block;
    color: #FFFFFF;
    font-weight: 500;
    margin-bottom: 8px;
    font-size: 14px;
}

.login-form input {
    width: 100%;
    padding: 14px 16px;
    margin-bottom: 20px;
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 8px;
    background: #0A1A44;
    color: #FFFFFF;
    font-size: 15px;
    transition: all 0.3s ease;
}

.login-form input:focus {
    outline: none;
    border-color: #FFD700;
    box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.15);
    background: #0F1B45;
}

.login-form input::placeholder {
    color: #6b7280;
}

.login-btn {
    width: 100%;
    padding: 14px;
    background: #FFD700;
    color: #0A1A44;
    border: 2px solid #FFD700;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.login-btn:hover {
    background: #0A1A44;
    color: #FFD700;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 215, 0, 0.3);
}

.login-footer {
    text-align: center;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid rgba(255, 215, 0, 0.2);
}

.login-footer a {
    color: #FFD700;
    text-decoration: none;
    font-size: 14px;
    transition: color 0.3s ease;
}

.login-footer a:hover {
    color: #FFFFFF;
}
</style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-container">
        <div class="login-header">
            <div class="login-logo">👮</div>
            <h2>Uganda Police Force</h2>
            <p>Case Management System</p>
        </div>

        <?php if ($msg): ?>
            <div class="login-alert"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <form method="POST" class="login-form">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required autofocus>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>

            <button type="submit" name="login" class="login-btn">Login</button>
        </form>

        <div class="login-footer">
            <a href="Citizen/Clogin.php">Citizen Portal →</a>
        </div>
    </div>
</div>

</body>
</html>

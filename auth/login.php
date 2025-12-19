<?php include "config/db.php"; ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Safe Locker Login</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="login-box">
    <h2>🔐 SAFE LOCKER</h2>
    <form method="post" action="auth/check_login.php">
        <input type="text" name="phone" placeholder="เบอร์โทรศัพท์" required>
        <input type="password" name="passcode" placeholder="Passcode" required>
        <button type="submit">เข้าสู่ระบบ</button>
    </form>
</div>

</body>
</html>

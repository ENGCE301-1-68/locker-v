<?php
include "../config/db.php";

$phone = $_POST['phone'];
$pass  = $_POST['passcode'];

$sql = "SELECT * FROM users WHERE phone=? AND passcode=? AND active=1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $phone, $pass);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 1) {
    $_SESSION['user'] = $res->fetch_assoc();
    header("Location: ../dashboard.php");
} else {
    echo "<script>alert('ข้อมูลไม่ถูกต้อง');history.back();</script>";
}

<?php
include "config/db.php";

$locker_id = $_POST['locker_id'];
$user_id = $_SESSION['user']['user_id'];
$phone = $_SESSION['user']['phone'];

$conn->query("UPDATE lockers SET status=0 WHERE locker_id=$locker_id");

$conn->query(
 "INSERT INTO transactions(locker_id,user_id,phone,action,detail)
  VALUES($locker_id,$user_id,'$phone','MANUAL_OPEN','User manual open')"
);

echo "<script>alert('เปิดล็อกเกอร์แล้ว');location='dashboard.php';</script>";

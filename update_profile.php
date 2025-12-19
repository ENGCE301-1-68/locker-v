<?php
include "config/db.php";

$id = $_SESSION['user']['user_id'];
$fullname = $_POST['fullname'];
$note = $_POST['note'];

$stmt = $conn->prepare(
  "UPDATE users SET fullname=?, note=? WHERE user_id=?"
);
$stmt->bind_param("ssi",$fullname,$note,$id);
$stmt->execute();

$_SESSION['user']['fullname']=$fullname;
$_SESSION['user']['note']=$note;

header("Location: dashboard.php");

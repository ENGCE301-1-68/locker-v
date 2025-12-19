<?php
include "config/db.php";
if (!isset($_SESSION['user'])) header("Location:index.php");
$user = $_SESSION['user'];

$locker = $conn->query(
  "SELECT * FROM lockers WHERE user_id=".$user['user_id']
)->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="utf-8">
<title>Dashboard | Safe Locker</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="dash-page">

<div class="dash-container">

  <!-- HEADER -->
  <div class="dash-header">
    <h1>📊 SAFE LOCKER DASHBOARD</h1>
    <a href="auth/logout.php" class="logout">ออกจากระบบ</a>
  </div>

  <!-- USER CARD -->
  <div class="card big-card">
    <h2>👤 ข้อมูลผู้ใช้งาน</h2>

    <form method="post" action="update_profile.php">
      <div class="form-row">
        <label>หมายเลขห้อง</label>
        <input type="text" value="<?= $user['room_number'] ?>" disabled>
      </div>

      <div class="form-row">
        <label>เบอร์โทรศัพท์</label>
        <input type="text" value="<?= $user['phone'] ?>" disabled>
      </div>

      <div class="form-row">
        <label>ชื่อ - นามสกุล</label>
        <input type="text" name="fullname"
               value="<?= $user['fullname'] ?>">
      </div>

      <div class="form-row">
        <label>หมายเหตุ</label>
        <textarea name="note"><?= $user['note'] ?></textarea>
      </div>

      <button class="btn-primary big-btn">💾 บันทึกข้อมูล</button>
    </form>
  </div>

  <!-- LOCKER CARD -->
  <div class="card big-card">
    <h2>🧳 Locker ของคุณ</h2>

    <?php if($locker): ?>
      <div class="locker-info">
        <p>หมายเลข Locker</p>
        <div class="locker-number"><?= $locker['locker_id'] ?></div>

        <p>สถานะ</p>
        <div class="locker-status <?= $locker['status']?'on':'off' ?>">
          <?= $locker['status'] ? 'มีของอยู่' : 'ว่าง' ?>
        </div>
      </div>

      <?php if($locker['status']): ?>
        <form method="post" action="manual_open.php">
          <input type="hidden" name="locker_id"
                 value="<?= $locker['locker_id'] ?>">
          <button class="btn-danger big-btn"
            onclick="return confirm('ยืนยันการเปิดล็อกเกอร์?')">
            🔓 เปิดล็อกเกอร์ (Manual)
          </button>
        </form>
      <?php else: ?>
        <form method="post" action="manual_close.php">
          <input type="hidden" name="locker_id"
                 value="<?= $locker['locker_id'] ?>">
          <button class="btn-success big-btn"
            onclick="return confirm('ยืนยันการปิดล็อกเกอร์?')">
            🔒 ปิดล็อกเกอร์ (Manual)
          </button>
        </form>
      <?php endif; ?>
    <?php else: ?>
      <p class="no-locker">❌ ยังไม่มี Locker</p>
    <?php endif; ?>
  </div>

</div>

<!-- LOCKERS -->
<div class="card">
    <h3>🧳 Locker ทั้งหมด</h3>

    <div class="locker-grid">
    <?php
    $lockers = $conn->query("SELECT * FROM lockers ORDER BY locker_id ASC");
    while($l = $lockers->fetch_assoc()):
        $isMine = ($l['user_id'] == $user['user_id']);
    ?>
        <div class="locker-box <?= $l['status'] ? 'busy':'free' ?>">
            <div class="locker-id">ตู้ <?= $l['locker_id'] ?></div>

            <div class="locker-status">
                <?= $l['status'] ? 'มีของ' : 'ว่าง' ?>
            </div>

            <?php if($isMine && $l['status']): ?>
                <form method="post" action="manual_open.php">
                    <input type="hidden" name="locker_id" value="<?= $l['locker_id'] ?>">
                    <button class="btn-danger small"
                     onclick="return confirm('ยืนยันเปิดตู้ <?= $l['locker_id'] ?> ?')">
                     🔓 เปิด
                    </button>
                </form>
            <?php elseif($isMine && !$l['status']): ?>
                <form method="post" action="manual_close.php">
                    <input type="hidden" name="locker_id" value="<?= $l['locker_id'] ?>">
                    <button class="btn-success small"
                     onclick="return confirm('ยืนยันปิดตู้ <?= $l['locker_id'] ?> ?')">
                     🔒 ปิด
                    </button>
                </form>
            <?php elseif($l['status']): ?>
                <small>ใช้งานอยู่</small>
            <?php else: ?>
                <small>พร้อมใช้งาน</small>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
    </div>
</div>


</body>
</html>

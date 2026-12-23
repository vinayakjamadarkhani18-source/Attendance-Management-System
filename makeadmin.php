<?php
// Run ONCE: http://localhost/attendance_system/makeadmin.php
// Creates (or resets) the admin account, then DELETE this file.
require 'config.php';

// Make sure the columns added by upgrade.php / upgrade2.php exist
$db->query("ALTER TABLE users MODIFY role ENUM('student','faculty','hod','admin') NOT NULL");
if (!$db->query("SHOW COLUMNS FROM users LIKE 'status'")->num_rows)
  $db->query("ALTER TABLE users ADD status ENUM('active','pending','rejected') NOT NULL DEFAULT 'active'");
if (!$db->query("SHOW COLUMNS FROM users LIKE 'sec_q'")->num_rows)
  $db->query("ALTER TABLE users ADD sec_q VARCHAR(150) NULL, ADD sec_a VARCHAR(255) NULL");

$loginId  = 'admin@college.edu';
$password = 'admin123';
$hash     = password_hash($password, PASSWORD_DEFAULT);

$q = $db->prepare("SELECT id FROM users WHERE email=?");
$q->bind_param('s', $loginId);
$q->execute();
$exists = $q->get_result()->fetch_assoc();

if ($exists) {
  $q = $db->prepare("UPDATE users SET password=?, role='admin', status='active' WHERE id=?");
  $q->bind_param('si', $hash, $exists['id']);
  $q->execute();
  $msg = 'Admin already existed. Password has been reset.';
} else {
  $q = $db->prepare("INSERT INTO users (name,usn,email,password,role,status) VALUES ('Admin','',?,?,'admin','active')");
  $q->bind_param('ss', $loginId, $hash);
  $q->execute();
  $msg = 'Admin account created.';
}
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Admin setup</title></head>
<body style="font-family:Arial;padding:40px">
<h2>✅ <?= htmlspecialchars($msg) ?></h2>
<p><b>Login ID:</b> <?= $loginId ?><br><b>Password:</b> <?= $password ?></p>
<p style="color:#b42318"><b>Important:</b> delete this file (makeadmin.php) now, then change the password after you log in.</p>
<p><a href="index.php?role=admin">Go to admin login →</a></p>
</body></html>

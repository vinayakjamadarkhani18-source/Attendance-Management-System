<?php // Run ONCE: http://localhost/attendance_system/upgrade.php
$db = new mysqli('127.0.0.1','root','','attendance_db',3307); if ($db->connect_error) die('Start MySQL in XAMPP and run setup.php first.');
$db->query("ALTER TABLE users MODIFY role ENUM('student','faculty','hod','admin') NOT NULL");
if (!$db->query("SHOW COLUMNS FROM users LIKE 'status'")->num_rows)
  $db->query("ALTER TABLE users ADD status ENUM('active','pending','rejected') NOT NULL DEFAULT 'active'");
if (!$db->query("SELECT id FROM users WHERE role='hod'")->num_rows) {
  $p = password_hash('hod123', PASSWORD_DEFAULT);
  $q = $db->prepare("INSERT INTO users (name,usn,email,password,role) VALUES ('Head of Department','','hod@college.edu',?,'hod')"); $q->bind_param('s',$p); $q->execute();
}
echo "<h2>✅ Upgrade complete</h2><p>HOD login: hod@college.edu / hod123</p><p><a href='index.php'>Go to login</a></p>";

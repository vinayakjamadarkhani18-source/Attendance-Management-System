<?php // Run ONCE: http://localhost/attendance_system/upgrade2.php
$db = new mysqli('127.0.0.1','root','','attendance_db',3307); if ($db->connect_error) die('Start MySQL in XAMPP first.');
if (!$db->query("SHOW COLUMNS FROM users LIKE 'sec_q'")->num_rows) $db->query("ALTER TABLE users ADD sec_q VARCHAR(150) NULL, ADD sec_a VARCHAR(255) NULL");
echo "<h2>✅ Upgrade complete</h2><p><a href='index.php'>Go to login</a></p>";

<?php // Run ONCE: http://localhost/attendance_system/setup.php
$db = new mysqli('127.0.0.1','root','','',3307); if ($db->connect_error) die('Start MySQL in XAMPP first.');
$db->query("CREATE DATABASE IF NOT EXISTS attendance_db CHARACTER SET utf8mb4"); $db->select_db('attendance_db');
$db->query("CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, usn VARCHAR(30), email VARCHAR(100) UNIQUE NOT NULL, password VARCHAR(255) NOT NULL, role ENUM('student','faculty','admin') NOT NULL)");
$db->query("CREATE TABLE IF NOT EXISTS subjects (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, code VARCHAR(20) NOT NULL)");
$db->query("CREATE TABLE IF NOT EXISTS attendance (id INT AUTO_INCREMENT PRIMARY KEY, student_id INT NOT NULL, subject_id INT NOT NULL, class_date DATE NOT NULL, status ENUM('P','A') NOT NULL,
  UNIQUE KEY uq (student_id,subject_id,class_date), FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE, FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE)");
$db->query("CREATE TABLE IF NOT EXISTS settings (name VARCHAR(50) PRIMARY KEY, value VARCHAR(50))");
$db->query("INSERT IGNORE INTO settings VALUES ('min_percent','75')");
if ($db->query("SELECT COUNT(*) FROM users")->fetch_row()[0] == 0) {
  $add = $db->prepare("INSERT INTO users (name,usn,email,password,role) VALUES (?,?,?,?,?)");
  foreach ([['Admin','','admin@college.edu','admin123','admin'],['Faculty One','','faculty@college.edu','faculty123','faculty'],
    ['Student One','USN001','student1@college.edu','student123','student'],['Student Two','USN002','student2@college.edu','student123','student'],
    ['Student Three','USN003','student3@college.edu','student123','student']] as $u) { $p=password_hash($u[3],PASSWORD_DEFAULT); $add->bind_param('sssss',$u[0],$u[1],$u[2],$p,$u[4]); $add->execute(); }
  $db->query("INSERT INTO subjects (name,code) VALUES ('Data Science','DS101'),('Database Systems','DB102'),('Web Technologies','WT103')");
  $ins = $db->prepare("INSERT INTO attendance (student_id,subject_id,class_date,status) VALUES (?,?,?,?)");
  $rate = [3=>0.9, 4=>0.6, 5=>0.85];
  for ($d=20; $d>=1; $d--) { $dt=date('Y-m-d',strtotime("-$d days"));
    foreach ($rate as $sid=>$r) for ($sub=1;$sub<=3;$sub++) { $s = (mt_rand()/mt_getrandmax() < $r)?'P':'A'; $ins->bind_param('iiss',$sid,$sub,$dt,$s); $ins->execute(); } }
}
echo "<h2>✅ Setup complete</h2><p><a href='index.php'>Go to login</a></p>";

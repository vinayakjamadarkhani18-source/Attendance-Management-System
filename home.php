<?php require_once 'functions.php'; $min = 75;
if (isset($db)) $min = minpct($db);
$portals = ['admin'=>['Administrator','Full control of the system',['Manage users and subjects','Set the minimum percentage','Approve registrations']],
 'hod'=>['HOD','Department oversight',['Approve new accounts','View student records','Shortage reports']],
 'faculty'=>['Faculty','Focused on the classroom',['Mark daily attendance','Update any class date','Download shortage lists']],
 'student'=>['Student','Know where you stand',['Subject-wise attendance','Overall percentage','Classes needed to recover']]];
$features = [['Quick attendance marking','Pick a subject and date, mark the whole class present or absent and save once.'],
 ['Shortage reports','See every student below the required percentage and download the list as CSV.'],
 ['Live percentages','Subject-wise and overall figures are calculated from the records automatically.'],
 ['Recovery guidance','Students see how many classes in a row they must attend to become eligible.'],
 ['Approval workflow','New student and faculty accounts stay inactive until the Admin or HOD approves them.'],
 ['Password recovery','Users can reset a forgotten password with their own security question.']];
?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>AttendTrack · Attendance Management for Colleges</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css"></head><body class="home">
<header class="nav"><div class="wrap"><a class="mark" href="index.php"><span class="logo">AT</span>AttendTrack</a>
<nav><a href="#features">Features</a><a href="#portals">Portals</a><a href="#how">How it works</a><a class="btn" href="#portals">Sign in</a></nav></div></header>
<section class="wrap intro"><div><span class="pill">Built for colleges and institutes</span>
<h1>Attendance tracking that <span>catches shortages</span> early.</h1>
<p>Record daily attendance, monitor subject-wise percentages and identify students below the required <?= $min ?>% from one secure workspace.</p>
<a class="btn" href="index.php?role=student">Student sign in →</a><a class="btn ghost" href="register.php">Create account</a></div>
<div class="preview"><small>SAMPLE STUDENT VIEW</small><h3>Subject-wise attendance</h3>
<?php foreach ([['Data Science',88],['Database Systems',68],['Web Technologies',91]] as [$n,$p]): ?>
<div class="line"><span><?= $n ?></span><b class="<?= $p<$min?'bad':'good' ?>"><?= $p ?>%</b></div><div class="bar"><i class="<?= $p<$min?'low':'' ?>" style="width:<?= $p ?>%"></i></div>
<?php endforeach; ?></div></section>
<section class="band" id="features"><div class="wrap"><div class="head"><small>FEATURES</small><h2>Everything attendance needs</h2></div>
<div class="tiles"><?php foreach ($features as $i=>[$t,$d]) echo "<div class='tile'><em>0".($i+1)."</em><h3>$t</h3><p>$d</p></div>"; ?></div></div></section>
<section id="portals"><div class="wrap"><div class="head"><small>PORTALS</small><h2>A tailored workspace for everyone</h2><p>Each role signs in to a view built for what they need to do.</p></div>
<div class="tiles four"><?php foreach ($portals as $k=>[$t,$d,$list]) { echo "<div class='tile portal'><h3>$t</h3><p>$d</p><ul>"; foreach ($list as $l) echo "<li>$l</li>"; echo "</ul><a class='btn' href='index.php?role=$k'>$t sign in</a></div>"; } ?></div></div></section>
<section class="band" id="how"><div class="wrap"><div class="head"><small>HOW IT WORKS</small><h2>Three simple steps</h2></div>
<div class="tiles"><div class="tile"><em>Step 1</em><h3>Register and approve</h3><p>Students and faculty register; the Admin or HOD approves them.</p></div>
<div class="tile"><em>Step 2</em><h3>Mark attendance</h3><p>Faculty record each class by subject and date.</p></div>
<div class="tile"><em>Step 3</em><h3>Act on shortages</h3><p>Reports and student alerts show who is below the limit.</p></div></div></div></section>
<section class="wrap"><div class="cta"><h2>Ready to check your attendance?</h2><a class="btn light" href="index.php?role=student">Get started →</a></div></section>
<footer><div class="wrap cols"><div><div class="mark"><span class="logo">AT</span>AttendTrack</div><p>Attendance Shortage Management System that helps institutions identify shortages early.</p></div>
<div><b>Product</b><a href="#features">Features</a><a href="#how">How it works</a></div>
<div><b>Portals</b><?php foreach ($portals as $k=>[$t]) echo "<a href='index.php?role=$k'>$t</a>"; ?></div>
<div><b>Account</b><a href="register.php">Register</a><a href="forgot.php">Forgot password</a></div></div>
<div class="wrap copy">© <?= date('Y') ?> AttendTrack. All rights reserved.</div></footer></body></html>

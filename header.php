<?php $authUser = $_SESSION['u'] ?? null; $cur = basename($_SERVER['PHP_SELF']);
$titles = ['student.php'=>'My Attendance','faculty.php'=>'Mark Attendance','admin.php'=>'Administration','report.php'=>'Shortage Report','password.php'=>'Change Password','people.php'=>'Faculty & Students','view.php'=>'User Details','edit.php'=>'Edit User','security.php'=>'Security Question'];
function nl($f,$t,$i,$cur){ return "<a href='$f' class='".($cur==$f?'on':'')."'><span>$i</span>$t</a>"; } ?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>AttendTrack · Attendance Shortage Management</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css"></head><body class="<?= $authUser ? 'app' : 'auth' ?>">
<?php if ($authUser): $r = $authUser['role']; $hr = (int)date('G'); $g = $hr < 12 ? 'Good morning' : ($hr < 17 ? 'Good afternoon' : 'Good evening'); ?>
<aside><div class="brand"><div class="logo">AT</div><div><b>AttendTrack</b><small>Shortage Management</small></div></div>
<nav><div class="nlabel">Menu</div>
<?php if ($r=='student') echo nl('student.php','My Attendance','📊',$cur);
if ($r=='admin') echo nl('admin.php','Administration','⚙️',$cur);
if ($r=='hod' || $r=='admin') echo nl('people.php','Faculty & Students','👥',$cur);
if ($r!='student') echo nl('faculty.php','Mark Attendance','✅',$cur).nl('report.php','Shortage Report','⚠️',$cur); ?>
<div class="nlabel">Account</div>
<?php if ($r!='faculty') echo nl('password.php','Change Password','🔑',$cur);
echo nl('security.php','Security Question','🛡️',$cur); ?>
</nav>
<div class="user"><div class="av"><?= h(strtoupper($authUser['name'][0])) ?></div><div><b><?= h($authUser['name']) ?></b><small><?= h($r) ?></small></div><a href="logout.php">Logout</a></div></aside>
<div class="content"><div class="top"><div><h1><?= h($titles[$cur] ?? 'Dashboard') ?></h1><small><?= $g ?>, <?= h(explode(' ', $authUser['name'])[0]) ?></small></div>
<div class="chips"><span class="chip"><?= date('D, d M Y') ?></span><span class="chip role"><?= h($r) ?></span></div></div><main>
<?php endif; ?>

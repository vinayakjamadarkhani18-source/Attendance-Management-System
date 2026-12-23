<?php require 'config.php'; need('student');
$rows = student_stats($db, $_SESSION['u']['id']); $min = minpct($db);
$T = array_sum(array_column($rows,'t')); $P = array_sum(array_column($rows,'p'));
$overall = $T ? round($P*100/$T,1) : 0; $short = count(array_filter($rows, fn($r)=>$r['short']));
include 'header.php'; ?>
<div class="card summary">
<div class="ring" style="--p:<?= $overall ?>;--c:<?= $overall<$min?'#f87171':'#34d399' ?>"><div><span><b><?= $overall ?>%</b><small>overall</small></span></div></div>
<div><h2><?= $overall >= $min ? 'You are on track' : 'Attendance needs attention' ?></h2>
<p><?= $overall >= $min ? "Your overall attendance is above the required {$min}%." : "Your overall attendance is below the required {$min}%. Check the subjects below." ?></p></div></div>
<div class="stats">
<div class="stat"><span>Subjects tracked</span><b><?= count($rows) ?></b></div>
<div class="stat"><span>Classes attended</span><b><?= $P ?> / <?= $T ?></b></div>
<div class="stat"><span>Subjects in shortage</span><b class="<?= $short?'bad':'good' ?>"><?= $short ?></b></div>
<div class="stat"><span>Minimum required</span><b><?= $min ?>%</b></div></div>
<?php foreach ($rows as $r) if ($r['short']) echo "<div class='alert'>⚠ <b>".h($r['name'])."</b> is at {$r['pct']}%. Attend the next <b>{$r['need']}</b> classes continuously to reach {$min}%.</div>"; ?>
<div class="card"><h3>Subject-wise attendance</h3>
<table><tr><th>Subject</th><th>Code</th><th>Conducted</th><th>Attended</th><th>Percentage</th><th>Status</th></tr>
<?php foreach ($rows as $r): ?>
<tr><td><b><?= h($r['name']) ?></b></td><td><?= h($r['code']) ?></td><td><?= $r['t'] ?></td><td><?= $r['p'] ?></td>
<td><b><?= $r['pct'] ?>%</b><div class="bar"><i class="<?= $r['short']?'low':'' ?>" style="width:<?= min(100,$r['pct']) ?>%"></i></div></td>
<td><span class="badge <?= $r['short']?'low':'ok' ?>"><?= $r['short']?'Shortage':'Eligible' ?></span></td></tr>
<?php endforeach; if (!$rows) echo "<tr><td colspan=6>No attendance recorded yet.</td></tr>"; ?></table></div>
<?php include 'footer.php'; ?>

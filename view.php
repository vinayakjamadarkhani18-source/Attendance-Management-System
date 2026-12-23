<?php require 'config.php'; need(['hod','admin']); $id = (int)($_GET['id'] ?? 0);
$q = $db->prepare("SELECT * FROM users WHERE id=?"); $q->bind_param('i', $id); $q->execute(); $u = $q->get_result()->fetch_assoc();
if (!$u) { header('Location: people.php'); exit; }
$min = minpct($db); $rows = $u['role']=='student' ? student_stats($db, $id) : [];
include 'header.php'; ?>
<p><a class="linkbtn" href="people.php">← Back</a><a class="linkbtn" href="edit.php?id=<?= $id ?>">Edit details</a></p>
<div class="card"><h3><?= h($u['name']) ?></h3><table>
<tr><th>Role</th><td><?= h($u['role']) ?></td></tr><tr><th>USN</th><td><?= h($u['usn'] ?: '–') ?></td></tr>
<tr><th>Login ID</th><td><?= h($u['email']) ?></td></tr><tr><th>Status</th><td><?= h($u['status']) ?></td></tr></table></div>
<?php if ($u['role']=='student'): ?><div class="card"><h3>Subject-wise attendance (minimum <?= $min ?>%)</h3>
<table><tr><th>Subject</th><th>Conducted</th><th>Attended</th><th>Percentage</th><th>Status</th></tr>
<?php foreach ($rows as $r): ?><tr><td><b><?= h($r['name']) ?></b></td><td><?= $r['t'] ?></td><td><?= $r['p'] ?></td>
<td><b><?= $r['pct'] ?>%</b><div class="bar"><i class="<?= $r['short']?'low':'' ?>" style="width:<?= min(100,$r['pct']) ?>%"></i></div></td>
<td><span class="badge <?= $r['short']?'low':'ok' ?>"><?= $r['short']?'Shortage':'Eligible' ?></span></td></tr><?php endforeach; if (!$rows) echo "<tr><td colspan=5>No attendance recorded yet.</td></tr>"; ?></table></div><?php endif; ?>
<?php include 'footer.php'; ?>

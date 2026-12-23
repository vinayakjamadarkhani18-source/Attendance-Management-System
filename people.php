<?php require 'config.php'; need(['hod','admin']); $msg = '';
if ($_SERVER['REQUEST_METHOD']=='POST' && in_array($_POST['action'] ?? '', ['approve','reject'])) {
  $st = $_POST['action']=='approve' ? 'active' : 'rejected'; $id = (int)$_POST['id'];
  $q = $db->prepare("UPDATE users SET status=? WHERE id=? AND status='pending'"); $q->bind_param('si', $st, $id); $q->execute();
  $msg = $st=='active' ? 'Registration approved.' : 'Registration rejected.';
}
if ($_SERVER['REQUEST_METHOD']=='POST' && ($_POST['action'] ?? '')=='delete') {
  $id = (int)$_POST['id'];
  $q = $db->prepare("DELETE FROM users WHERE id=? AND role='student'"); $q->bind_param('i', $id); $q->execute();
  $msg = $q->affected_rows ? 'Student deleted.' : 'Student not found.';
}
$s = trim($_GET['q'] ?? '');
$get = function($where) use ($db, $s) { $a = $db->query("SELECT * FROM users WHERE $where ORDER BY name")->fetch_all(MYSQLI_ASSOC);
  return $s === '' ? $a : array_values(array_filter($a, fn($u) => stripos($u['name'].' '.$u['usn'].' '.$u['email'], $s) !== false)); };
$pend = $db->query("SELECT * FROM users WHERE status='pending' ORDER BY id")->fetch_all(MYSQLI_ASSOC);
$fac = $get("role='faculty' AND status<>'pending'"); $stu = $get("role='student' AND status<>'pending'");
$ov = []; foreach ($db->query("SELECT student_id, ROUND(SUM(status='P')*100/COUNT(*),1) p FROM attendance GROUP BY student_id") as $r) $ov[$r['student_id']] = $r['p'];
$min = minpct($db); $short = count(shortage_rows($db));
function st($s){ return "<span class='badge ".($s=='active'?'ok':($s=='pending'?'wait':'low'))."'>".h($s)."</span>"; }
function acts($u){ return "<a class='linkbtn' href='view.php?id={$u['id']}'>View</a><a class='linkbtn' href='edit.php?id={$u['id']}'>Edit</a>"; }
function del($u){ return "<form method='post' style='display:inline' onsubmit=\"return confirm('Delete this student and all their attendance records? This cannot be undone.')\"><input type='hidden' name='id' value='{$u['id']}'><button class='small' name='action' value='delete'>Delete</button></form>"; }
include 'header.php'; ?>
<?php if ($msg) echo "<div class='alert' style='background:#e5f7ed;border-color:#12a150;color:#0b5c31'>".h($msg)."</div>"; ?>
<div class="stats">
<div class="stat"><span>Faculty</span><b><?= count($fac) ?></b></div><div class="stat"><span>Students</span><b><?= count($stu) ?></b></div>
<div class="stat"><span>Pending approvals</span><b class="<?= $pend?'bad':'good' ?>"><?= count($pend) ?></b></div>
<div class="stat"><span>Shortage cases</span><b class="<?= $short?'bad':'good' ?>"><?= $short ?></b></div></div>
<?php if ($pend): ?><div class="card"><h3>Pending registrations</h3><table><tr><th>Name</th><th>Role</th><th>USN</th><th>Login ID</th><th></th></tr>
<?php foreach ($pend as $u): ?><tr><td><b><?= h($u['name']) ?></b></td><td><?= h($u['role']) ?></td><td><?= h($u['usn']) ?></td><td><?= h($u['email']) ?></td>
<td><form method="post" class="inline"><input type="hidden" name="id" value="<?= $u['id'] ?>"><button name="action" value="approve" class="linkbtn btn-ok" style="border:0">Approve</button><button name="action" value="reject" class="small">Reject</button></form></td></tr><?php endforeach; ?></table></div><?php endif; ?>
<form method="get" class="row"><input name="q" placeholder="Search by name, USN or ID" value="<?= h($s) ?>" style="min-width:280px"><button>Search</button></form>
<div class="card"><h3>Faculty</h3><table><tr><th>Name</th><th>Login ID</th><th>Status</th><th></th></tr>
<?php foreach ($fac as $u) echo "<tr><td><b>".h($u['name'])."</b></td><td>".h($u['email'])."</td><td>".st($u['status'])."</td><td>".acts($u)."</td></tr>"; if (!$fac) echo "<tr><td colspan=4>No faculty found.</td></tr>"; ?></table></div>
<div class="card"><h3>Students</h3><table><tr><th>Name</th><th>USN</th><th>Login ID</th><th>Overall %</th><th>Status</th><th></th></tr>
<?php foreach ($stu as $u) { $p = $ov[$u['id']] ?? null;
  echo "<tr><td><b>".h($u['name'])."</b></td><td>".h($u['usn'])."</td><td>".h($u['email'])."</td><td>".($p===null?'–':"<span class='badge ".($p<$min?'low':'ok')."'>$p%</span>")."</td><td>".st($u['status'])."</td><td style='white-space:nowrap'>".acts($u).del($u)."</td></tr>"; }
if (!$stu) echo "<tr><td colspan=6>No students found.</td></tr>"; ?></table></div>
<?php include 'footer.php'; ?>

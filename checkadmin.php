<?php
// Open: http://localhost/attendance_system/checkadmin.php
// Shows what is stored for admin accounts and lets you reset the password. DELETE after use.
require 'config.php';
$note = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $h = password_hash('admin123', PASSWORD_DEFAULT);
  $q = $db->prepare("UPDATE users SET password=?, status='active' WHERE id=? AND role='admin'");
  $q->bind_param('si', $h, $_POST['id']);
  $q->execute();
  $note = 'Password reset to admin123 and status set to active.';
}
$rows = $db->query("SELECT id,name,usn,email,role,status,password FROM users WHERE role='admin' OR email LIKE '%admin%'")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Check admin</title>
<style>body{font-family:Arial;padding:30px}td,th{border:1px solid #ccc;padding:8px;text-align:left}table{border-collapse:collapse}.g{color:green}.r{color:#b42318}</style></head><body>
<h2>Admin account check</h2>
<?php if ($note) echo "<p class='g'><b>".htmlspecialchars($note)."</b></p>"; ?>
<p>Database: <b><?= $db->query("SELECT DATABASE()")->fetch_row()[0] ?></b> | Total users: <b><?= $db->query("SELECT COUNT(*) FROM users")->fetch_row()[0] ?></b></p>
<?php if (!$rows): ?><p class="r"><b>No admin row found.</b> Run makeadmin.php first.</p><?php else: ?>
<table><tr><th>ID</th><th>Login ID (email)</th><th>Role</th><th>Status</th><th>Does "admin123" work?</th><th></th></tr>
<?php foreach ($rows as $r): $ok = password_verify('admin123', $r['password']); ?>
<tr><td><?= $r['id'] ?></td><td><?= htmlspecialchars($r['email']) ?></td><td><?= $r['role'] ?></td>
<td class="<?= $r['status']=='active'?'g':'r' ?>"><?= $r['status'] ?></td>
<td class="<?= $ok?'g':'r' ?>"><?= $ok?'YES':'NO (password was changed)' ?></td>
<td><?php if ($r['role']=='admin'): ?><form method="post"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button>Reset to admin123</button></form><?php endif; ?></td></tr>
<?php endforeach; ?></table><?php endif; ?>
<p style="margin-top:24px"><a href="index.php?role=admin">Go to admin login</a> | Delete this file when done.</p>
</body></html>

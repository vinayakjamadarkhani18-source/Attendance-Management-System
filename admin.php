<?php require 'config.php'; need('admin'); $msg = '';
if ($_SERVER['REQUEST_METHOD']=='POST') {
  $a = $_POST['action'];
  if ($a=='user') {
    $login = $_POST['usn'] = trim($_POST['usn']);
    if ($login === '' || $_POST['password'] === '') $msg = 'USN / Staff ID and password are required.';
    elseif (login_taken($db, $login)) $msg = 'Error: that USN / Staff ID already exists.';
    else { $pw = password_hash($_POST['password'], PASSWORD_DEFAULT);
      $q = $db->prepare("INSERT INTO users (name,usn,email,password,role) VALUES (?,?,?,?,?)");
      $q->bind_param('sssss', $_POST['name'], $_POST['usn'], $login, $pw, $_POST['role']);
      $msg = $q->execute() ? 'User created. Login ID: '.$login : 'Error: could not create the user.'; } }
  if ($a=='reset') { $pw = password_hash($_POST['password'], PASSWORD_DEFAULT); $id = (int)$_POST['id'];
    if (strlen($_POST['password']) >= 6) { $q = $db->prepare("UPDATE users SET password=? WHERE id=?"); $q->bind_param('si', $pw, $id); $q->execute(); $msg = 'Password reset successfully.'; }
    else $msg = 'Password must be at least 6 characters.'; }
  if ($a=='subject') { $q=$db->prepare("INSERT INTO subjects (name,code) VALUES (?,?)"); $q->bind_param('ss',$_POST['name'],$_POST['code']); $q->execute(); $msg='Subject added.'; }
  if ($a=='delsub') { $id=(int)$_POST['id']; $db->query("DELETE FROM subjects WHERE id=$id"); $msg='Subject removed.'; }
  if ($a=='min') { $v=(float)$_POST['min']; $db->query("UPDATE settings SET value=$v WHERE name='min_percent'"); $msg='Minimum attendance updated.'; }
  if ($a=='del') { $id=(int)$_POST['id']; $db->query("DELETE FROM users WHERE id=$id AND role<>'admin'"); $msg='User removed.'; }
}
$users=$db->query("SELECT * FROM users ORDER BY role,name")->fetch_all(MYSQLI_ASSOC);
$subs=$db->query("SELECT * FROM subjects ORDER BY name")->fetch_all(MYSQLI_ASSOC);
include 'header.php'; ?>
<?php if ($msg) echo "<div class='alert' style='background:#e5f7ed;border-color:#12a150;color:#0b5c31'>".h($msg)."</div>"; ?>
<div class="grid">
<div class="card"><h3>Minimum attendance %</h3><form method="post" class="row"><input type="hidden" name="action" value="min">
<input type="number" step="0.01" name="min" value="<?= minpct($db) ?>"><button>Update</button></form></div>
<div class="card"><h3>Add subject</h3><form method="post"><input type="hidden" name="action" value="subject">
<input name="name" placeholder="Subject name" required><input name="code" placeholder="Code" required><button>Add</button></form></div>
<div class="card"><h3>Create login for a user</h3><form method="post"><input type="hidden" name="action" value="user">
<input name="name" placeholder="Full name" required><input name="usn" placeholder="USN / Staff ID" autocomplete="off" required>
<input name="password" autocomplete="new-password" placeholder="Set password (min 6)" required>
<select name="role"><option>student</option><option>faculty</option><option>hod</option></select><button>Create user</button></form></div></div>
<div class="card"><h3>Users</h3><table><tr><th>Name</th><th>USN</th><th>Login ID</th><th>Role</th><th>Reset password</th><th></th></tr>
<?php foreach ($users as $u): ?><tr><td><?= h($u['name']) ?></td><td><?= h($u['usn']) ?></td><td><?= h($u['email']) ?></td><td><span class="badge ok"><?= $u['role'] ?></span></td>
<td><form method="post" class="inline"><input type="hidden" name="action" value="reset"><input type="hidden" name="id" value="<?= $u['id'] ?>"><input name="password" placeholder="New password" required><button>Reset</button></form></td>
<td><?php if ($u['role']!='admin'): ?><form method="post" onsubmit="return confirm('Delete this user and their attendance?')"><input type="hidden" name="action" value="del"><input type="hidden" name="id" value="<?= $u['id'] ?>"><button class="small">Delete</button></form><?php endif; ?></td></tr><?php endforeach; ?></table></div>
<div class="card"><h3>Subjects</h3><table><tr><th>Name</th><th>Code</th><th></th></tr><?php foreach ($subs as $s) echo "<tr><td>".h($s['name'])."</td><td>".h($s['code'])."</td><td><form method='post' onsubmit=\"return confirm('Delete this subject and all its attendance records? This cannot be undone.')\"><input type='hidden' name='action' value='delsub'><input type='hidden' name='id' value='{$s['id']}'><button class='small'>Delete</button></form></td></tr>"; ?></table></div>
<?php include 'footer.php'; ?>

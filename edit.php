<?php require 'config.php'; need(['hod','admin']); $id = (int)($_GET['id'] ?? 0); $me = $_SESSION['u']['role']; $msg = ''; $ok = false;
$q = $db->prepare("SELECT * FROM users WHERE id=?"); $q->bind_param('i', $id); $q->execute(); $u = $q->get_result()->fetch_assoc();
if (!$u || ($me == 'hod' && !in_array($u['role'], ['student','faculty']))) { header('Location: people.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = trim($_POST['name']); $usn = trim($_POST['usn']); $login = ($usn !== '' && $usn !== $u['usn']) ? $usn : $u['email']; $pw = $_POST['password'];
  if ($name === '' || ($u['role'] == 'student' && $usn === '')) $msg = 'Name and USN are required.';
  elseif ($usn !== '' && $usn !== $u['usn'] && login_taken($db, $usn, $id)) $msg = 'That USN / Staff ID is already used by someone else.';
  elseif ($pw !== '' && strlen($pw) < 6) $msg = 'New password must be at least 6 characters.';
  else { try {
      $q = $db->prepare("UPDATE users SET name=?, usn=?, email=? WHERE id=?"); $q->bind_param('sssi', $name, $usn, $login, $id); $q->execute();
      if ($pw !== '') { $h = password_hash($pw, PASSWORD_DEFAULT); $q = $db->prepare("UPDATE users SET password=? WHERE id=?"); $q->bind_param('si', $h, $id); $q->execute(); }
      $ok = true; $msg = 'Details updated successfully.'; $u['name'] = $name; $u['usn'] = $usn; $u['email'] = $login;
    } catch (Exception $e) { $msg = 'That USN / Staff ID is already used by someone else.'; } }
}
include 'header.php'; ?>
<p><a class="linkbtn" href="people.php">← Back</a></p>
<div class="card" style="max-width:480px"><h3>Edit <?= h($u['role']) ?></h3>
<form method="post"><label>Full name</label><input name="name" value="<?= h($u['name']) ?>" required>
<label>USN / Staff ID</label><input name="usn" value="<?= h($u['usn']) ?>">
<label>Reset password (leave blank to keep current)</label><input type="password" name="password" autocomplete="new-password" placeholder="New password">
<button>Save changes</button></form></div>
<?php if ($msg): ?><div class="modal" id="m"><div class="mbox <?= $ok?'okbox':'' ?>"><div class="mi"><?= $ok?'✓':'✕' ?></div><h3><?= $ok?'Saved':'Could not save' ?></h3><p><?= h($msg) ?></p>
<button onclick="document.getElementById('m').remove()">OK</button></div></div><?php endif; ?>
<?php include 'footer.php'; ?>

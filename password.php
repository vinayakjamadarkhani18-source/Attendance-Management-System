<?php require 'config.php'; need(['student','faculty','hod','admin']); $msg = ''; $ok = false; $uid = $_SESSION['u']['id'];
if ($_SESSION['u']['role']=='faculty') { include 'header.php'; echo "<div class='card' style='max-width:520px'><h3>Password managed by administration</h3><p class='muted'>Faculty cannot change their own password. Please contact the Admin or HOD to reset it.</p></div>"; include 'footer.php'; exit; }
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $q = $db->prepare("SELECT password FROM users WHERE id=?"); $q->bind_param('i', $uid); $q->execute();
  $hash = $q->get_result()->fetch_row()[0]; $cur = $_POST['current']; $new = $_POST['new']; $con = $_POST['confirm'];
  if (!password_verify($cur, $hash)) $msg = 'Your current password is incorrect.';
  elseif (strlen($new) < 6) $msg = 'New password must be at least 6 characters.';
  elseif ($new !== $con) $msg = 'New password and confirm password do not match.';
  elseif ($new === $cur) $msg = 'New password must be different from the current one.';
  else { $nh = password_hash($new, PASSWORD_DEFAULT); $u = $db->prepare("UPDATE users SET password=? WHERE id=?"); $u->bind_param('si', $nh, $uid); $u->execute(); $ok = true; $msg = 'Your password has been changed successfully.'; }
}
include 'header.php'; ?>
<div class="card" style="max-width:440px"><h3>Change your password</h3>
<form method="post"><label>Current password</label><input type="password" name="current" required>
<label>New password</label><input type="password" name="new" minlength="6" required>
<label>Confirm new password</label><input type="password" name="confirm" minlength="6" required>
<button>Update password</button></form></div>
<?php if ($msg): ?><div class="modal" id="m"><div class="mbox <?= $ok?'okbox':'' ?>"><div class="mi"><?= $ok?'✓':'✕' ?></div><h3><?= $ok?'Success':'Could not change password' ?></h3><p><?= h($msg) ?></p>
<button onclick="document.getElementById('m').remove()">OK</button></div></div><?php endif; ?>
<?php include 'footer.php'; ?>

<?php require 'config.php'; require 'secq.php'; need(['student','faculty','hod','admin']); $uid = $_SESSION['u']['id']; $msg = ''; $ok = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $q = $db->prepare("SELECT password FROM users WHERE id=?"); $q->bind_param('i', $uid); $q->execute(); $hash = $q->get_result()->fetch_row()[0];
  $qs = sec_questions();
  if (!password_verify($_POST['current'], $hash)) $msg = 'Your current password is incorrect.';
  elseif (!isset($qs[(int)$_POST['q']]) || trim($_POST['answer']) === '') $msg = 'Please choose a question and enter an answer.';
  else { $qq = $qs[(int)$_POST['q']]; $aa = password_hash(sec_norm($_POST['answer']), PASSWORD_DEFAULT);
    $q = $db->prepare("UPDATE users SET sec_q=?, sec_a=? WHERE id=?"); $q->bind_param('ssi', $qq, $aa, $uid); $q->execute(); $ok = true; $msg = 'Your security question has been saved.'; }
}
$set = $db->query("SELECT sec_q FROM users WHERE id=$uid")->fetch_row()[0];
include 'header.php'; ?>
<div class="card" style="max-width:480px"><h3>Security question</h3>
<p class="muted"><?= $set ? 'A security question is set. You can change it below.' : 'Not set yet. Set one so you can reset your password from the login page if you forget it.' ?></p>
<form method="post"><label>Question</label><select name="q"><?php foreach (sec_questions() as $i=>$t) echo "<option value='$i'>".h($t)."</option>"; ?></select>
<label>Your answer</label><input name="answer" required>
<label>Current password (to confirm it's you)</label><input type="password" name="current" required>
<button>Save security question</button></form></div>
<?php if ($msg): ?><div class="modal" id="m"><div class="mbox <?= $ok?'okbox':'' ?>"><div class="mi"><?= $ok?'✓':'✕' ?></div><h3><?= $ok?'Saved':'Could not save' ?></h3><p><?= h($msg) ?></p>
<button onclick="document.getElementById('m').remove()">OK</button></div></div><?php endif; ?>
<?php include 'footer.php'; ?>

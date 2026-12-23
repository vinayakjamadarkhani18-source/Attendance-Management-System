<?php require 'config.php'; require 'secq.php'; $msg = ''; $ok = false; $u = null; $step = 1; $id = trim($_POST['username'] ?? '');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $q = $db->prepare("SELECT * FROM users WHERE email=? OR (usn<>'' AND usn=?)"); $q->bind_param('ss', $id, $id); $q->execute(); $u = $q->get_result()->fetch_assoc();
  if (!$u || !$u['sec_q'] || !$u['sec_a']) { $msg = 'No security question is set for this account. Please contact the Admin or HOD to reset your password.'; $u = null; }
  elseif (!isset($_POST['answer'])) $step = 2;
  else {
    $step = 2; $_SESSION['fp'] = $_SESSION['fp'] ?? 0;
    if ($_SESSION['fp'] >= 5) { $msg = 'Too many wrong attempts. Please contact the Admin or HOD.'; $u = null; $step = 1; }
    elseif (!password_verify(sec_norm($_POST['answer']), $u['sec_a'])) { $_SESSION['fp']++; $msg = 'Incorrect answer. Please try again.'; }
    elseif (strlen($_POST['new']) < 6) $msg = 'New password must be at least 6 characters.';
    elseif ($_POST['new'] !== $_POST['confirm']) $msg = 'New password and confirm password do not match.';
    else { $h = password_hash($_POST['new'], PASSWORD_DEFAULT); $q = $db->prepare("UPDATE users SET password=? WHERE id=?"); $q->bind_param('si', $h, $u['id']); $q->execute();
      unset($_SESSION['fp']); $ok = true; $msg = 'Your password has been reset. You can now log in with the new password.'; }
  }
}
include 'header.php'; ?>
<div class="login">
<div class="hero"><div class="logo">AT</div><h1>Forgot your password?</h1><p>Enter your USN or ID, answer your security question and choose a new password. This works for students, faculty, HOD and admin.</p></div>
<div class="formside"><div class="formbox"><h2>Reset password</h2>
<?php if ($step == 1): ?><p class="muted">Step 1 of 2: find your account</p>
<form method="post"><label>USN / ID</label><input name="username" value="<?= h($id) ?>" required><button>Continue</button></form>
<?php else: ?><p class="muted">Step 2 of 2: verify and set a new password</p>
<form method="post"><input type="hidden" name="username" value="<?= h($id) ?>">
<label>Security question</label><div class="demo" style="margin:0"><b><?= h($u['sec_q']) ?></b></div>
<label>Your answer</label><input name="answer" required autofocus>
<label>New password</label><input type="password" name="new" minlength="6" required>
<label>Confirm new password</label><input type="password" name="confirm" minlength="6" required>
<button>Reset password</button></form><?php endif; ?>
<p class="alt"><a href="index.php?role=student">← Back to login</a></p></div></div></div>
<?php if ($msg): ?><div class="modal" id="m"><div class="mbox <?= $ok?'okbox':'' ?>"><div class="mi"><?= $ok?'✓':'✕' ?></div><h3><?= $ok?'Password reset':'Could not reset' ?></h3><p><?= h($msg) ?></p>
<button onclick="<?= $ok ? "location.href='index.php?role=student'" : "document.getElementById('m').remove()" ?>"><?= $ok?'Go to login':'OK' ?></button></div></div><?php endif; ?>
<?php include 'footer.php'; ?>

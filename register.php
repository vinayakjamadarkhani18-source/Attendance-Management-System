<?php require 'config.php'; require 'secq.php'; $ADMIN_CODE = 'ATTEND-ADMIN-2026'; /* change this secret code if you like */
$msg = ''; $ok = false; $role = $_POST['role'] ?? $_GET['role'] ?? 'student'; $qs = sec_questions();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = trim($_POST['name']); $usn = trim($_POST['usn']); $login = $usn; $pw = $_POST['password'];
  if (!in_array($role, ['student','faculty','hod','admin'])) $role = 'student';
  if ($name === '' || $usn === '') $msg = 'Name and USN / Staff ID are required.';
  elseif ($role == 'admin' && trim($_POST['code'] ?? '') !== $ADMIN_CODE) $msg = 'Invalid admin access code.';
  elseif (login_taken($db, $usn)) $msg = 'That USN / Staff ID is already registered.';
  elseif (strlen($pw) < 6) $msg = 'Password must be at least 6 characters.';
  elseif ($pw !== $_POST['confirm']) $msg = 'Password and confirm password do not match.';
  elseif (!isset($qs[(int)$_POST['q']]) || trim($_POST['answer']) === '') $msg = 'Please choose a security question and enter the answer.';
  else { $h = password_hash($pw, PASSWORD_DEFAULT); $sq = $qs[(int)$_POST['q']]; $sa = password_hash(sec_norm($_POST['answer']), PASSWORD_DEFAULT); $status = $role == 'admin' ? 'active' : 'pending';
    $q = $db->prepare("INSERT INTO users (name,usn,email,password,role,status,sec_q,sec_a) VALUES (?,?,?,?,?,?,?,?)"); $q->bind_param('ssssssss', $name, $usn, $login, $h, $role, $status, $sq, $sa);
    try { $q->execute(); $ok = true; $msg = $role == 'admin' ? 'Admin account created. You can log in now.' : 'Registration submitted. You can log in after the Admin or HOD approves your account.'; }
    catch (Exception $e) { $msg = 'That USN / Staff ID is already registered.'; } }
}
include 'header.php'; ?>
<div class="login">
<div class="hero"><div class="logo">AT</div><h1>Create your account</h1><p>Register as a student or faculty member. Your account becomes active once the Admin or HOD approves it.</p></div>
<div class="formside"><div class="formbox"><h2>Register</h2><p class="muted">Fill in your details</p>
<form method="post"><label>I am a</label><div class="roles" style="grid-template-columns:repeat(4,1fr)">
<?php foreach (['student'=>'Student','faculty'=>'Faculty','hod'=>'HOD','admin'=>'Admin'] as $k=>$v) echo "<label class='".($role==$k?'sel':'')."'><input type='radio' name='role' value='$k' ".($role==$k?'checked':'').">$v</label>"; ?></div>
<div id="codebox" style="display:<?= $role=='admin'?'block':'none' ?>"><label>Admin access code</label><input name="code" autocomplete="off" placeholder="Secret code given by the system owner"></div>
<label>Full name</label><input name="name" value="<?= h($_POST['name'] ?? '') ?>" required>
<label>USN (student) / Staff ID (faculty, HOD, admin)</label><input name="usn" autocomplete="off" required value="<?= h($_POST['usn'] ?? '') ?>">
<label>Password</label><input type="password" name="password" autocomplete="new-password" minlength="6" required>
<label>Confirm password</label><input type="password" name="confirm" autocomplete="new-password" minlength="6" required>
<label>Security question (for password reset)</label><select name="q"><?php foreach ($qs as $i=>$t) echo "<option value='$i'>".h($t)."</option>"; ?></select>
<label>Your answer</label><input name="answer" required>
<button>Submit registration</button></form>
<p class="alt">Already registered? <a href="index.php?role=student">Back to login</a></p></div></div></div>
<?php if ($msg): ?><div class="modal" id="m"><div class="mbox <?= $ok?'okbox':'' ?>"><div class="mi"><?= $ok?'✓':'✕' ?></div><h3><?= $ok?'Submitted':'Could not register' ?></h3><p><?= h($msg) ?></p>
<button onclick="<?= $ok ? "location.href='index.php?role=student'" : "document.getElementById('m').remove()" ?>"><?= $ok?'Go to login':'OK' ?></button></div></div><?php endif; ?>
<script>document.querySelectorAll('input[name=role]').forEach(function(x){x.onchange=function(){document.getElementById('codebox').style.display=x.value=='admin'&&x.checked?'block':'none'}});</script>
<?php include 'footer.php'; ?>

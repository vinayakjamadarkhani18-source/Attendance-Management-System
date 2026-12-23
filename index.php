<?php require 'config.php'; $err = ''; $roles = ['admin'=>'Administrator','faculty'=>'Faculty','hod'=>'HOD','student'=>'Student'];
if ($_SERVER['REQUEST_METHOD'] == 'GET' && !isset($_GET['role'])) { include 'home.php'; exit; }
$role = $_POST['role'] ?? $_GET['role'] ?? 'student'; if (!isset($roles[$role])) $role = 'student';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $id = trim($_POST['email']);
  $q = $db->prepare("SELECT * FROM users WHERE email=? OR (usn<>'' AND usn=?)"); $q->bind_param('ss', $id, $id); $q->execute();
  $u = null;
  foreach ($q->get_result() as $r) if (password_verify($_POST['password'], $r['password']) && (!$u || $r['role'] == $role)) $u = $r;
  if (!$u) $err = 'Incorrect USN / ID or password. Please check your details and try again.';
  elseif ($u['role'] != $role) $err = 'This account is not a '.ucfirst($role).' account. Please select the correct role and try again.';
  elseif ($u['status'] == 'pending') $err = 'Your registration is still waiting for approval from the Admin or HOD.';
  elseif ($u['status'] == 'rejected') $err = 'Your registration was not approved. Please contact the Admin.';
  else { $_SESSION['u'] = ['id'=>$u['id'], 'name'=>$u['name'], 'role'=>$u['role']];
    header('Location: ' . ['student'=>'student.php','faculty'=>'faculty.php','hod'=>'people.php','admin'=>'admin.php'][$u['role']]); exit; }
}
include 'header.php'; ?>
<div class="login">
<div class="hero"><a class="hbrand" href="index.php"><span class="logo">AT</span>AttendTrack</a>
<h1>Smarter attendance.<br>Clearer decisions.</h1>
<p>A modern attendance workspace to record classes, track student participation and identify shortages before they become a problem.</p>
<div class="feat four"><div><b>Admin</b><small>System management</small></div><div><b>HOD</b><small>Department view</small></div><div><b>Faculty</b><small>Class attendance</small></div><div><b>Student</b><small>Personal records</small></div></div></div>
<div class="formside"><div class="formbox"><p class="back"><a href="index.php">← Back to home</a></p><small class="kicker"><?= strtoupper($roles[$role]) ?> PORTAL</small>
<h2>Welcome back</h2><p class="muted">Sign in to your attendance workspace.</p>
<form method="post" action="index.php?role=<?= $role ?>"><input type="hidden" name="role" value="<?= $role ?>">
<label><?= $role=='student'?'USN':'ID' ?></label><input name="email" value="<?= h($_POST['email'] ?? '') ?>" required autofocus>
<label>Password</label><div class="field"><input id="pw" type="password" name="password" required>
<button type="button" class="eye" onclick="var i=document.getElementById('pw');i.type=i.type=='password'?'text':'password'">Show</button></div>
<button>Sign in as <?= $role=='hod'?'HOD':strtolower($roles[$role]) ?> →</button></form>
<p class="alt"><?php foreach ($roles as $k=>$v) if ($k!=$role) echo "<a class='switch' href='index.php?role=$k'>$v login</a>"; ?></p>
<p class="alt"><a href="forgot.php">Forgot password?</a> · New here? <a href="register.php?role=<?= $role ?>">Register</a></p>
</div></div></div>
<?php if ($err): ?><div class="modal" id="m"><div class="mbox"><div class="mi">✕</div><h3>Login failed</h3><p><?= h($err) ?></p>
<button onclick="document.getElementById('m').remove()">Try again</button></div></div><?php endif; ?>
<?php include 'footer.php'; ?>

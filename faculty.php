<?php require 'config.php'; need(['faculty','hod','admin']);
$subs = $db->query("SELECT * FROM subjects ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$sid = (int)($_REQUEST['subject'] ?? 0); $date = $_REQUEST['date'] ?? date('Y-m-d'); $msg = '';
if ($_SERVER['REQUEST_METHOD']=='POST' && $sid && isset($_POST['st'])) {
  $q = $db->prepare("INSERT INTO attendance (student_id,subject_id,class_date,status) VALUES (?,?,?,?)
    ON DUPLICATE KEY UPDATE status=VALUES(status)");
  foreach ($_POST['st'] as $stu => $s) { $stu=(int)$stu; $s = $s=='P'?'P':'A'; $q->bind_param('iiss',$stu,$sid,$date,$s); $q->execute(); }
  $msg = 'Attendance saved for '.h($date).'.';
}
$students = $db->query("SELECT u.id,u.name,u.usn,(SELECT status FROM attendance WHERE student_id=u.id AND subject_id=$sid AND class_date='".$db->real_escape_string($date)."') cur
  FROM users u WHERE role='student' ORDER BY u.name")->fetch_all(MYSQLI_ASSOC);
include 'header.php'; ?>
<h2>Mark Attendance</h2><?php if ($msg) echo "<p class='good'>$msg</p>"; ?>
<form method="get" class="row"><select name="subject" required><option value="">-- Subject --</option>
<?php foreach ($subs as $s) echo "<option value='{$s['id']}'".($s['id']==$sid?' selected':'').">".h($s['name'])."</option>"; ?></select>
<input type="date" name="date" value="<?= h($date) ?>"><button>Load students</button></form>
<?php if ($sid): ?><form method="post"><input type="hidden" name="subject" value="<?= $sid ?>"><input type="hidden" name="date" value="<?= h($date) ?>">
<table><tr><th>USN</th><th>Name</th><th>Present</th><th>Absent</th></tr>
<?php foreach ($students as $s): ?><tr><td><?= h($s['usn']) ?></td><td><?= h($s['name']) ?></td>
<td><input type="radio" name="st[<?= $s['id'] ?>]" value="P" <?= $s['cur']!='A'?'checked':'' ?>></td>
<td><input type="radio" name="st[<?= $s['id'] ?>]" value="A" <?= $s['cur']=='A'?'checked':'' ?>></td></tr><?php endforeach; ?></table>
<button>Save attendance</button></form><?php endif; include 'footer.php'; ?>

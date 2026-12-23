<?php require 'config.php'; need(['faculty','hod','admin']);
$sid=(int)($_GET['subject']??0); $rows=shortage_rows($db,$sid);
if (isset($_GET['csv'])) { header('Content-Type: text/csv'); header('Content-Disposition: attachment; filename=shortage_report.csv');
  $o=fopen('php://output','w'); fputcsv($o,['Name','USN','Subject','Conducted','Attended','Percentage','Classes needed']);
  foreach ($rows as $r) fputcsv($o,[$r['name'],$r['usn'],$r['sub'],$r['t'],$r['p'],$r['pct'],$r['need']]); exit; }
$subs=$db->query("SELECT * FROM subjects ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$people=count(array_unique(array_column($rows,'usn')));
include 'header.php'; ?>
<div class="stats">
<div class="stat"><span>Shortage cases</span><b class="<?= $rows?'bad':'good' ?>"><?= count($rows) ?></b></div>
<div class="stat"><span>Students affected</span><b><?= $people ?></b></div>
<div class="stat"><span>Minimum required</span><b><?= minpct($db) ?>%</b></div></div>
<div class="card"><form method="get" class="row"><select name="subject"><option value="0">All subjects</option>
<?php foreach ($subs as $s) echo "<option value='{$s['id']}'".($s['id']==$sid?' selected':'').">".h($s['name'])."</option>"; ?></select>
<button>Filter</button><button name="csv" value="1">Download CSV</button></form>
<table><tr><th>Name</th><th>USN</th><th>Subject</th><th>Conducted</th><th>Attended</th><th>Percentage</th><th>Classes needed</th></tr>
<?php foreach ($rows as $r) echo "<tr><td><b>".h($r['name'])."</b></td><td>".h($r['usn'])."</td><td>".h($r['sub'])."</td><td>{$r['t']}</td><td>{$r['p']}</td><td><span class='badge low'>{$r['pct']}%</span></td><td>{$r['need']}</td></tr>";
if (!$rows) echo "<tr><td colspan=7>No shortage cases</td></tr>"; ?></table></div>
<?php include 'footer.php'; ?>

<?php
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES); }
function login_taken($db, $id, $except = 0){
  $q = $db->prepare("SELECT id FROM users WHERE (email=? OR usn=?) AND id<>?"); $q->bind_param('ssi', $id, $id, $except); $q->execute();
  return (bool)$q->get_result()->fetch_row();
}
function need($roles){
  if (empty($_SESSION['u']) || !in_array($_SESSION['u']['role'], (array)$roles)) { header('Location: index.php'); exit; }
}
function minpct($db){ return (float)$db->query("SELECT value FROM settings WHERE name='min_percent'")->fetch_row()[0]; }
// Classes still needed (consecutively attended) to reach minimum %
function classes_needed($att, $tot, $min){
  if ($tot == 0 || $att * 100 >= $min * $tot) return 0;
  return (int)ceil(($min * $tot - 100 * $att) / (100 - $min));
}
function student_stats($db, $sid){
  $min = minpct($db);
  $q = $db->prepare("SELECT s.name, s.code, COUNT(a.id) t, COALESCE(SUM(a.status='P'),0) p
    FROM subjects s JOIN attendance a ON a.subject_id=s.id AND a.student_id=? GROUP BY s.id ORDER BY s.name");
  $q->bind_param('i', $sid); $q->execute();
  $rows = [];
  foreach ($q->get_result() as $r) {
    $r['pct'] = $r['t'] ? round($r['p'] * 100 / $r['t'], 2) : 0;
    $r['short'] = $r['pct'] < $min;
    $r['need'] = classes_needed($r['p'], $r['t'], $min);
    $rows[] = $r;
  }
  return $rows;
}
function shortage_rows($db, $subject = 0){
  $min = minpct($db);
  $sql = "SELECT u.name, u.usn, s.name sub, COUNT(*) t, SUM(a.status='P') p
    FROM attendance a JOIN users u ON u.id=a.student_id JOIN subjects s ON s.id=a.subject_id
    WHERE (? = 0 OR a.subject_id = ?) GROUP BY a.student_id, a.subject_id
    HAVING p*100/t < ? ORDER BY u.name, s.name";
  $q = $db->prepare($sql); $q->bind_param('iid', $subject, $subject, $min); $q->execute();
  $rows = [];
  foreach ($q->get_result() as $r) { $r['pct'] = round($r['p']*100/$r['t'], 2); $r['need'] = classes_needed($r['p'], $r['t'], $min); $rows[] = $r; }
  return $rows;
}

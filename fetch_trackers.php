<?php
session_start();
include 'db_connect.php';
header('Content-Type: application/json');
$username = $_SESSION['username'] ?? null;
if (!$username) { echo json_encode([]); exit; }
$res = $conn->query("SELECT id,title,roadmap_json,progress_json,created_at,updated_at FROM trackers WHERE username='".$conn->real_escape_string($username)."' ORDER BY updated_at DESC");
$out = [];
while ($r = $res->fetch_assoc()) {
  $r['roadmap'] = json_decode($r['roadmap_json'], true);
  $r['progress'] = json_decode($r['progress_json'], true);
  unset($r['roadmap_json'],$r['progress_json']);
  $out[] = $r;
}
echo json_encode($out);
?>

<?php
header('Content-Type: application/json');
session_start();
include 'db_connect.php';

if (!$conn) {
  echo json_encode([]);
  exit;
}
$username = isset($_SESSION['username']) ? $_SESSION['username'] : (isset($_SESSION['email']) ? $_SESSION['email'] : null);
if(!$username){
  echo json_encode([]);
  exit;
}

$stmt = $conn->prepare("SELECT id, username, career_path, roadmap_json, created_at FROM history WHERE username = ? ORDER BY created_at DESC");
$stmt->bind_param('s', $username);
$stmt->execute();
$res = $stmt->get_result();
$out = [];
while($row = $res->fetch_assoc()){
  $out[] = $row;
}

echo json_encode($out);
exit;
?>

<?php
session_start();
include 'db_connect.php'; // your existing DB connection
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) { echo json_encode(['success'=>false,'error'=>'No data']); exit; }
$username = $_SESSION['username'] ?? null;
if (!$username) { echo json_encode(['success'=>false,'error'=>'Not authenticated']); exit; }

$title = $conn->real_escape_string(trim($data['title'] ?? 'My Roadmap'));
$roadmap = $conn->real_escape_string(json_encode($data['roadmap'] ?? []));
$progress = [];

// Initialize progress: for each stage create all false entries for steps (we treat steps as list items)
$stages = $data['roadmap']['stages'] ?? [];
foreach ($stages as $i => $stage) {
  // if stage contains 'projects' or 'items' we treat them as steps; else create step placeholders
  $steps = [];
  // prefer explicit 'steps' field if present
  if (!empty($stage['steps']) && is_array($stage['steps'])) {
    foreach ($stage['steps'] as $j => $s) $steps[$j] = false;
  } else {
    // fallback: use projects + core_skills combined
    $count = 0;
    if (!empty($stage['projects'])) $count += count((array)$stage['projects']);
    if (!empty($stage['core_skills'])) $count += count((array)$stage['core_skills']);
    if ($count === 0) $count = 1; // at least one
    for ($j=0;$j<$count;$j++) $steps[$j] = false;
  }
  $progress[$i] = $steps;
}

$progress_json = $conn->real_escape_string(json_encode($progress));
$sql = "INSERT INTO trackers (username,title,roadmap_json,progress_json) VALUES ('$username','$title','$roadmap','$progress_json')";
if ($conn->query($sql)) {
  echo json_encode(['success'=>true,'id'=>$conn->insert_id]);
} else {
  echo json_encode(['success'=>false,'error'=>$conn->error]);
}
?>

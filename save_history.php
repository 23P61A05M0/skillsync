<?php
header('Content-Type: application/json');
session_start();
include 'db_connect.php'; // make sure this sets $conn (mysqli)

if (!$conn) {
  echo json_encode(['success'=>false,'error'=>'DB connection missing']);
  exit;
}

// require session identity: prefer username, fallback to email
$username = isset($_SESSION['username']) ? $_SESSION['username'] : (isset($_SESSION['email']) ? $_SESSION['email'] : null);

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if(!$data){
  echo json_encode(['success'=>false,'error'=>'Invalid JSON body', 'raw'=>$raw]);
  exit;
}

$action = isset($data['action']) ? $data['action'] : null;

if($action === 'delete'){
  $id = intval($data['id'] ?? 0);
  if($id <= 0) {
    echo json_encode(['success'=>false,'error'=>'Invalid id']);
    exit;
  }
  $stmt = $conn->prepare("DELETE FROM history WHERE id = ? AND username = ?");
  $stmt->bind_param('is', $id, $username);
  $ok = $stmt->execute();
  echo json_encode(['success'=> (bool)$ok]);
  exit;
}

// Save action (insert)
if($action === 'save'){
  if(!$username) {
    echo json_encode(['success'=>false,'error'=>'No session username/email found']);
    exit;
  }
  $career = $data['career'] ?? '';
  $roadmap = isset($data['roadmap']) ? json_encode($data['roadmap'], JSON_UNESCAPED_UNICODE) : '{}';

  // Basic checks
  if(trim($career) === ''){
    echo json_encode(['success'=>false,'error'=>'Missing career']);
    exit;
  }

  // Insert safely
  $stmt = $conn->prepare("INSERT INTO history (username, career_path, roadmap_json, created_at) VALUES (?, ?, ?, NOW())");
  if(!$stmt){
    echo json_encode(['success'=>false,'error'=>'Prepare failed: '.$conn->error]);
    exit;
  }
  $stmt->bind_param('sss', $username, $career, $roadmap);
  $ok = $stmt->execute();
  if(!$ok){
    echo json_encode(['success'=>false,'error'=>'Execute failed: '.$stmt->error]);
    exit;
  }
  echo json_encode(['success'=>true,'id'=>$stmt->insert_id]);
  exit;
}

// If we reach here, unknown action
echo json_encode(['success'=>false,'error'=>'Unsupported action']);
exit;
?>

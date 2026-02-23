<?php
session_start();
include 'db_connect.php';
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);
if (!$data || empty($data['id'])) { echo json_encode(['success'=>false]); exit; }
$username = $_SESSION['username'] ?? null;
$id = intval($data['id']);
$progress = json_encode($data['progress'] ?? []);
$sql = "UPDATE trackers SET progress_json='".$conn->real_escape_string($progress)."' WHERE id=$id AND username='".$conn->real_escape_string($username)."'";
if ($conn->query($sql)) echo json_encode(['success'=>true]);
else echo json_encode(['success'=>false,'error'=>$conn->error]);
?>

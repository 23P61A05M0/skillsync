<?php
session_start();
include 'db_connect.php';
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);
$id = intval($data['id'] ?? 0);
$username = $_SESSION['username'] ?? null;
if (!$id || !$username) { echo json_encode(['success'=>false]); exit; }
if ($conn->query("DELETE FROM trackers WHERE id=$id AND username='".$conn->real_escape_string($username)."'")) echo json_encode(['success'=>true]);
else echo json_encode(['success'=>false,'error'=>$conn->error]);
?>

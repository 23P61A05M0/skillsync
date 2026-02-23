<?php
session_start();
include 'db_connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

$username = $_SESSION['username'];
$data = json_decode(file_get_contents("php://input"), true);

// Validate and sanitize input (basic)
$newname = isset($data['username']) ? trim($data['username']) : null;
$bio     = isset($data['bio']) ? trim($data['bio']) : null;
$college = isset($data['college']) ? trim($data['college']) : null;
$course  = isset($data['course']) ? trim($data['course']) : null;
$grad    = isset($data['grad_year']) ? intval($data['grad_year']) : null;
$skills  = isset($data['skills']) ? trim($data['skills']) : null;
$github  = isset($data['github']) ? trim($data['github']) : null;

if (!$newname) {
    echo json_encode(['success' => false, 'error' => 'Name required']);
    exit;
}

$stmt = $conn->prepare("UPDATE users SET username=?, bio=?, college=?, course=?, grad_year=?, skills=?, github=? WHERE username=?");
$stmt->bind_param('ssssisss', $newname, $bio, $college, $course, $grad, $skills, $github, $username);
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
    $_SESSION['username'] = $newname;
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $conn->error]);
}
?>

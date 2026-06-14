<?php
session_start();
header('Content-Type: application/json');
require_once '../../config/db.php';

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

switch ($action) {
  case 'get':
    $r = $conn->query("SELECT * FROM about_us ORDER BY id DESC LIMIT 1");
    echo json_encode($r->fetch_assoc() ?: ['mission'=>'','vision'=>'','org_chart_json'=>'[]']);
    break;

  case 'save':
    if ($method !== 'POST') { echo json_encode(['error'=>'POST required']); break; }
    // Only admin can edit
    if (($_SESSION['role'] ?? '') !== 'admin') {
      echo json_encode(['error'=>'Unauthorized']); break;
    }
    $data = json_decode(file_get_contents('php://input'),true) ?: $_POST;
    $mission = $conn->real_escape_string($data['mission'] ?? '');
    $vision  = $conn->real_escape_string($data['vision']  ?? '');
    $orgJson = $conn->real_escape_string($data['org_chart_json'] ?? '[]');
    $uid     = (int)($_SESSION['user_id'] ?? 0);

    $exists = $conn->query("SELECT id FROM about_us LIMIT 1")->num_rows;
    if ($exists) {
      $conn->query("UPDATE about_us SET mission='$mission', vision='$vision', org_chart_json='$orgJson', updated_by=$uid");
    } else {
      $conn->query("INSERT INTO about_us (mission,vision,org_chart_json,updated_by) VALUES ('$mission','$vision','$orgJson',$uid)");
    }
    echo json_encode(['success'=>true,'message'=>'About Us updated.']);
    break;

  default:
    echo json_encode(['error'=>'Unknown action']);
}
$conn->close();

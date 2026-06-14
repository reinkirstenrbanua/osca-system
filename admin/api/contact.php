<?php
session_start();
header('Content-Type: application/json');
require_once '../../config/db.php';

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

switch ($action) {
  case 'get':
    $r = $conn->query("SELECT * FROM contact_us ORDER BY id DESC LIMIT 1");
    $row = $r->fetch_assoc() ?: [];
    echo json_encode(['success'=>true,'data'=>$row]);
    break;

  case 'save':
    if ($method !== 'POST') { echo json_encode(['error'=>'POST required']); break; }
    if (($_SESSION['role'] ?? '') !== 'admin') {
      echo json_encode(['error'=>'Unauthorized']); break;
    }
    $data   = json_decode(file_get_contents('php://input'),true) ?: $_POST;
    $fields = ['fb_page','email','telephone','phone','address','office_hours'];
    $set    = [];
    foreach ($fields as $f) {
      $val  = $conn->real_escape_string($data[$f] ?? '');
      $set[] = "`$f` = '$val'";
    }
    $uid = (int)($_SESSION['user_id'] ?? 0);
    $set[] = "`updated_by` = $uid";

    $exists = $conn->query("SELECT id FROM contact_us LIMIT 1")->num_rows;
    if ($exists) {
      $conn->query("UPDATE contact_us SET ".implode(', ',$set));
    } else {
      $conn->query("INSERT INTO contact_us SET ".implode(', ',$set));
    }
    echo json_encode(['success'=>true,'message'=>'Contact info updated.']);
    break;

  default:
    echo json_encode(['error'=>'Unknown action']);
}
$conn->close();

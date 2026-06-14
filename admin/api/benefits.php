<?php
session_start();
header('Content-Type: application/json');
require_once '../../config/db.php';

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

switch ($action) {
  case 'list':
    $search   = $conn->real_escape_string($_GET['search']??'');
    $category = $conn->real_escape_string($_GET['category']??'');
    $type     = $conn->real_escape_string($_GET['type']??'');
    $active   = $_GET['active'] ?? '';

    $where = "WHERE 1=1";
    if ($search)   $where .= " AND (name LIKE '%$search%' OR description LIKE '%$search%')";
    if ($category) $where .= " AND category='$category'";
    if ($type)     $where .= " AND type='$type'";
    if ($active !== '') $where .= " AND is_active=".(int)$active;

    $result = $conn->query("SELECT * FROM benefits_services $where ORDER BY category, type, name");
    $rows = [];
    while ($row = $result->fetch_assoc()) $rows[] = $row;
    echo json_encode(['data'=>$rows,'total'=>count($rows)]);
    break;

  case 'get':
    $id = (int)($_GET['id']??0);
    $r = $conn->query("SELECT * FROM benefits_services WHERE id=$id");
    echo json_encode($r->fetch_assoc() ?: ['error'=>'Not found']);
    break;

  case 'save':
    if ($method !== 'POST') { echo json_encode(['error'=>'POST required']); break; }
    $data = json_decode(file_get_contents('php://input'),true) ?: $_POST;
    $id = (int)($data['id']??0);

    $fields = ['name','category','type','description','amount','unit','frequency',
               'eligibility_criteria','required_documents','start_date','end_date','is_active'];
    $set = [];
    foreach ($fields as $f) {
      if (array_key_exists($f, $data)) {
        $val = $conn->real_escape_string($data[$f]);
        $set[] = "`$f` = '$val'";
      }
    }

    if ($id > 0) {
      $conn->query("UPDATE benefits_services SET ".implode(', ',$set)." WHERE id=$id");
      echo json_encode(['success'=>true,'message'=>'Updated successfully.']);
    } else {
      $set[] = "`created_by` = '".(int)($_SESSION['user_id']??0)."'";
      $conn->query("INSERT INTO benefits_services SET ".implode(', ',$set));
      echo json_encode(['success'=>true,'id'=>$conn->insert_id,'message'=>'Benefit/Service added.']);
    }
    break;

  case 'delete':
    $data = json_decode(file_get_contents('php://input'),true);
    $id = (int)($data['id']??0);
    $conn->query("DELETE FROM benefits_services WHERE id=$id");
    echo json_encode(['success'=>true,'message'=>'Deleted.']);
    break;

  case 'toggle_active':
    $data = json_decode(file_get_contents('php://input'),true);
    $id = (int)($data['id']??0);
    $conn->query("UPDATE benefits_services SET is_active = NOT is_active WHERE id=$id");
    $r = $conn->query("SELECT is_active FROM benefits_services WHERE id=$id")->fetch_assoc();
    echo json_encode(['success'=>true,'is_active'=>(int)$r['is_active']]);
    break;

  default:
    echo json_encode(['error'=>'Unknown action']);
}
$conn->close();

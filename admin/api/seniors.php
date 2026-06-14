<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../../config/db.php';

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

// Handle preflight
if ($method === 'OPTIONS') { http_response_code(200); exit; }

switch ($action) {
  case 'list':
    $search    = $conn->real_escape_string($_GET['search'] ?? '');
    $gender    = $conn->real_escape_string($_GET['gender'] ?? '');
    $status    = $conn->real_escape_string($_GET['status'] ?? '');
    $barangay  = $conn->real_escape_string($_GET['barangay'] ?? '');
    $page      = max(1, (int)($_GET['page'] ?? 1));
    $limit     = 10;
    $offset    = ($page - 1) * $limit;

    $where = "WHERE 1=1";
    if ($search)   $where .= " AND (last_name LIKE '%$search%' OR first_name LIKE '%$search%' OR osca_id LIKE '%$search%' OR sc_id_no LIKE '%$search%')";
    if ($gender)   $where .= " AND gender = '$gender'";
    if ($status)   $where .= " AND health_status = '$status'";
    if ($barangay) $where .= " AND barangay LIKE '%$barangay%'";

    $total = $conn->query("SELECT COUNT(*) AS c FROM senior_citizens $where")->fetch_assoc()['c'];
    $result = $conn->query("SELECT * FROM senior_citizens $where ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
    $rows = [];
    while ($row = $result->fetch_assoc()) $rows[] = $row;

    echo json_encode(['data' => $rows, 'total' => (int)$total, 'page' => $page, 'limit' => $limit]);
    break;

  case 'get':
    $id = (int)($_GET['id'] ?? 0);
    $r = $conn->query("SELECT * FROM senior_citizens WHERE id = $id");
    if ($row = $r->fetch_assoc()) echo json_encode($row);
    else echo json_encode(['error' => 'Not found']);
    break;

  case 'stats':
    $total  = $conn->query("SELECT COUNT(*) AS c FROM senior_citizens")->fetch_assoc()['c'];
    $male   = $conn->query("SELECT COUNT(*) AS c FROM senior_citizens WHERE gender='Male'")->fetch_assoc()['c'];
    $female = $conn->query("SELECT COUNT(*) AS c FROM senior_citizens WHERE gender='Female'")->fetch_assoc()['c'];
    $active = $conn->query("SELECT COUNT(*) AS c FROM senior_citizens WHERE health_status='Active'")->fetch_assoc()['c'];
    $month  = $conn->query("SELECT COUNT(*) AS c FROM senior_citizens WHERE MONTH(registration_date)=MONTH(CURDATE()) AND YEAR(registration_date)=YEAR(CURDATE())")->fetch_assoc()['c'];
    $avgAge = $conn->query("SELECT AVG(age) AS a FROM senior_citizens")->fetch_assoc()['a'];
    echo json_encode(['total'=>(int)$total,'male'=>(int)$male,'female'=>(int)$female,'active'=>(int)$active,'this_month'=>(int)$month,'avg_age'=>round($avgAge,1)]);
    break;

  case 'save':
    if ($method !== 'POST') { echo json_encode(['error'=>'POST required']); break; }
    $data = json_decode(file_get_contents('php://input'), true) ?: $_POST;

    $id = (int)($data['id'] ?? 0);
    $fields = [
      'osca_id','sc_id_no','date_issued',
      'last_name','first_name','middle_name','suffix',
      'birth_date','age','place_of_birth','civil_status','gender','religion','nationality',
      'street_no','barangay','city','contact_no',
      'annual_income','income_source',
      'living_arrangement','receiving_pension','permanent_income',
      'educational_attainment','occupation','other_skills',
      'health_status','with_existing_illness','illness_specify','qualified_national_benefits',
      'skills_training_attended','starter_kit_beneficiary','assistance_received','assistive_device_received',
      'caregiver_name','caregiver_relationship','caregiver_age','caregiver_occupation','caregiver_annual_income',
      'spouse_name','spouse_age','spouse_occupation','spouse_annual_income',
      'registration_date'
    ];

    $set = [];
    foreach ($fields as $f) {
      if (isset($data[$f])) {
        $val = $conn->real_escape_string($data[$f]);
        $set[] = "`$f` = '$val'";
      }
    }

    if (empty($set)) { echo json_encode(['error'=>'No data']); break; }

    if ($id > 0) {
      $conn->query("UPDATE senior_citizens SET " . implode(', ', $set) . " WHERE id = $id");
      echo json_encode(['success'=>true,'id'=>$id,'message'=>'Senior citizen record updated.']);
    } else {
      // Auto-generate OSCA ID
      $yr = date('Y');
      $cnt = $conn->query("SELECT COUNT(*) AS c FROM senior_citizens WHERE YEAR(created_at)=$yr")->fetch_assoc()['c'];
      $autoId = 'OSCA-'.$yr.'-'.str_pad($cnt+1, 4, '0', STR_PAD_LEFT);
      $set[] = "`osca_id` = '$autoId'";
      $set[] = "`created_by` = '" . (int)($_SESSION['user_id'] ?? 0) . "'";
      $conn->query("INSERT INTO senior_citizens SET " . implode(', ', $set));
      echo json_encode(['success'=>true,'id'=>$conn->insert_id,'osca_id'=>$autoId,'message'=>'Senior citizen registered successfully.']);
    }
    break;

  case 'delete':
    if ($method !== 'POST') { echo json_encode(['error'=>'POST required']); break; }
    $data = json_decode(file_get_contents('php://input'), true);
    $id = (int)($data['id'] ?? 0);
    $conn->query("DELETE FROM senior_citizens WHERE id = $id");
    echo json_encode(['success'=>true,'message'=>'Record deleted.']);
    break;

  default:
    echo json_encode(['error'=>'Unknown action']);
}

$conn->close();

<?php
session_start();
header('Content-Type: application/json');
require_once '../../config/db.php';

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

switch ($action) {
  case 'list':
    $search    = $conn->real_escape_string($_GET['search'] ?? '');
    $gender    = $conn->real_escape_string($_GET['gender'] ?? '');
    $type      = $conn->real_escape_string($_GET['disability_type'] ?? '');
    $status    = $conn->real_escape_string($_GET['status'] ?? '');
    $page      = max(1,(int)($_GET['page']??1));
    $limit     = 10;
    $offset    = ($page-1)*$limit;

    $where = "WHERE 1=1";
    if ($search) $where .= " AND (last_name LIKE '%$search%' OR first_name LIKE '%$search%' OR pwd_id LIKE '%$search%' OR pwd_card_no LIKE '%$search%')";
    if ($gender) $where .= " AND gender='$gender'";
    if ($type)   $where .= " AND disability_type LIKE '%$type%'";
    if ($status) $where .= " AND health_status='$status'";

    $total = $conn->query("SELECT COUNT(*) AS c FROM pwd_records $where")->fetch_assoc()['c'];
    $result = $conn->query("SELECT * FROM pwd_records $where ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
    $rows = [];
    while ($row = $result->fetch_assoc()) $rows[] = $row;
    echo json_encode(['data'=>$rows,'total'=>(int)$total,'page'=>$page,'limit'=>$limit]);
    break;

  case 'get':
    $id = (int)($_GET['id']??0);
    $r = $conn->query("SELECT * FROM pwd_records WHERE id=$id");
    echo json_encode($r->fetch_assoc() ?: ['error'=>'Not found']);
    break;

  case 'stats':
    $total    = $conn->query("SELECT COUNT(*) AS c FROM pwd_records")->fetch_assoc()['c'];
    $male     = $conn->query("SELECT COUNT(*) AS c FROM pwd_records WHERE gender='Male'")->fetch_assoc()['c'];
    $female   = $conn->query("SELECT COUNT(*) AS c FROM pwd_records WHERE gender='Female'")->fetch_assoc()['c'];
    $active   = $conn->query("SELECT COUNT(*) AS c FROM pwd_records WHERE health_status='Active'")->fetch_assoc()['c'];
    $month    = $conn->query("SELECT COUNT(*) AS c FROM pwd_records WHERE MONTH(registration_date)=MONTH(CURDATE()) AND YEAR(registration_date)=YEAR(CURDATE())")->fetch_assoc()['c'];
    $dtResult = $conn->query("SELECT disability_type, COUNT(*) AS c FROM pwd_records GROUP BY disability_type ORDER BY c DESC LIMIT 5");
    $dt = [];
    while ($r = $dtResult->fetch_assoc()) $dt[] = $r;
    echo json_encode(['total'=>(int)$total,'male'=>(int)$male,'female'=>(int)$female,'active'=>(int)$active,'this_month'=>(int)$month,'by_disability'=>$dt]);
    break;

  case 'save':
    if ($method !== 'POST') { echo json_encode(['error'=>'POST required']); break; }
    $data = json_decode(file_get_contents('php://input'),true) ?: $_POST;
    $id = (int)($data['id']??0);

    $fields = [
      'pwd_id','pwd_card_no','date_issued',
      'last_name','first_name','middle_name','suffix',
      'birth_date','age','place_of_birth','civil_status','gender','blood_type','nationality',
      'street_no','barangay','city','contact_no',
      'disability_type','disability_cause','disability_since',
      'educational_attainment','employment_status','occupation','monthly_income',
      'caregiver_name','caregiver_relationship','caregiver_contact',
      'health_status','with_existing_illness','illness_specify',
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
      $conn->query("UPDATE pwd_records SET ".implode(', ',$set)." WHERE id=$id");
      echo json_encode(['success'=>true,'id'=>$id,'message'=>'PWD record updated.']);
    } else {
      $yr = date('Y');
      $cnt = $conn->query("SELECT COUNT(*) AS c FROM pwd_records WHERE YEAR(created_at)=$yr")->fetch_assoc()['c'];
      $autoId = 'PWD-'.$yr.'-'.str_pad($cnt+1,4,'0',STR_PAD_LEFT);
      $set[] = "`pwd_id` = '$autoId'";
      $set[] = "`created_by` = '".(int)($_SESSION['user_id']??0)."'";
      $conn->query("INSERT INTO pwd_records SET ".implode(', ',$set));
      echo json_encode(['success'=>true,'id'=>$conn->insert_id,'pwd_id'=>$autoId,'message'=>'PWD registered successfully.']);
    }
    break;

  case 'delete':
    $data = json_decode(file_get_contents('php://input'),true);
    $id = (int)($data['id']??0);
    $conn->query("DELETE FROM pwd_records WHERE id=$id");
    echo json_encode(['success'=>true,'message'=>'Record deleted.']);
    break;

  default:
    echo json_encode(['error'=>'Unknown action']);
}
$conn->close();

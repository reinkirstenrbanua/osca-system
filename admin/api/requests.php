<?php
session_start();
header('Content-Type: application/json');
require_once '../../config/db.php';

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

switch ($action) {
  case 'list':
    $search = $conn->real_escape_string($_GET['search']??'');
    $status = $conn->real_escape_string($_GET['status']??'');
    $type   = $conn->real_escape_string($_GET['type']??'');
    $page   = max(1,(int)($_GET['page']??1));
    $limit  = 10;
    $offset = ($page-1)*$limit;

    $where = "WHERE 1=1";
    if ($status) $where .= " AND br.status='$status'";
    if ($type)   $where .= " AND br.beneficiary_type='$type'";
    if ($search) $where .= " AND (br.request_no LIKE '%$search%' OR br.benefit_name LIKE '%$search%'
                              OR sc.last_name LIKE '%$search%' OR sc.first_name LIKE '%$search%'
                              OR pw.last_name LIKE '%$search%' OR pw.first_name LIKE '%$search%')";

    $sql = "SELECT br.*,
              CASE br.beneficiary_type
                WHEN 'Senior' THEN CONCAT(sc.last_name,', ',sc.first_name,' ',IFNULL(sc.middle_name,''))
                WHEN 'PWD'    THEN CONCAT(pw.last_name,', ',pw.first_name,' ',IFNULL(pw.middle_name,''))
              END AS beneficiary_name,
              CASE br.beneficiary_type
                WHEN 'Senior' THEN sc.osca_id
                WHEN 'PWD'    THEN pw.pwd_id
              END AS beneficiary_ref,
              CASE br.beneficiary_type
                WHEN 'Senior' THEN sc.barangay
                WHEN 'PWD'    THEN pw.barangay
              END AS barangay,
              CASE br.beneficiary_type
                WHEN 'Senior' THEN sc.age
                WHEN 'PWD'    THEN pw.age
              END AS age,
              u.name AS evaluator_name
            FROM benefit_requests br
            LEFT JOIN senior_citizens sc ON br.beneficiary_type='Senior' AND br.beneficiary_id=sc.id
            LEFT JOIN pwd_records pw     ON br.beneficiary_type='PWD'    AND br.beneficiary_id=pw.id
            LEFT JOIN users u ON br.evaluated_by=u.id
            $where ORDER BY br.created_at DESC LIMIT $limit OFFSET $offset";

    $totalSql = "SELECT COUNT(*) AS c FROM benefit_requests br
                 LEFT JOIN senior_citizens sc ON br.beneficiary_type='Senior' AND br.beneficiary_id=sc.id
                 LEFT JOIN pwd_records pw ON br.beneficiary_type='PWD' AND br.beneficiary_id=pw.id
                 $where";

    $total = $conn->query($totalSql)->fetch_assoc()['c'];
    $result = $conn->query($sql);
    $rows = [];
    while ($row = $result->fetch_assoc()) $rows[] = $row;
    echo json_encode(['data'=>$rows,'total'=>(int)$total,'page'=>$page,'limit'=>$limit]);
    break;

  case 'pending_count':
    $r = $conn->query("SELECT COUNT(*) AS c FROM benefit_requests WHERE status='Pending'");
    echo json_encode(['count'=>(int)$r->fetch_assoc()['c']]);
    break;

  case 'stats':
    $total   = $conn->query("SELECT COUNT(*) AS c FROM benefit_requests")->fetch_assoc()['c'];
    $pending = $conn->query("SELECT COUNT(*) AS c FROM benefit_requests WHERE status='Pending'")->fetch_assoc()['c'];
    $approved= $conn->query("SELECT COUNT(*) AS c FROM benefit_requests WHERE status='Approved'")->fetch_assoc()['c'];
    $denied  = $conn->query("SELECT COUNT(*) AS c FROM benefit_requests WHERE status='Denied'")->fetch_assoc()['c'];
    $released= $conn->query("SELECT COUNT(*) AS c FROM benefit_requests WHERE status='Released'")->fetch_assoc()['c'];
    echo json_encode(['total'=>(int)$total,'pending'=>(int)$pending,'approved'=>(int)$approved,'denied'=>(int)$denied,'released'=>(int)$released]);
    break;

  case 'save':
    if ($method !== 'POST') { echo json_encode(['error'=>'POST required']); break; }
    $data = json_decode(file_get_contents('php://input'),true) ?: $_POST;
    $id = (int)($data['id']??0);

    $fields = ['beneficiary_type','beneficiary_id','benefit_id','benefit_name','request_date',
               'status','evaluation_date','remarks','denial_reason','release_date'];
    $set = [];
    foreach ($fields as $f) {
      if (array_key_exists($f,$data)) {
        $val = $conn->real_escape_string($data[$f]);
        $set[] = "`$f` = '$val'";
      }
    }

    if ($id > 0) {
      // If evaluating, set evaluator
      if (isset($data['status']) && in_array($data['status'],['Approved','Denied'])) {
        $uid = (int)($_SESSION['user_id']??0);
        $set[] = "`evaluated_by` = '$uid'";
        $set[] = "`evaluation_date` = CURDATE()";
      }
      $conn->query("UPDATE benefit_requests SET ".implode(', ',$set)." WHERE id=$id");
      echo json_encode(['success'=>true,'message'=>'Request updated.']);
    } else {
      $yr   = date('Y');
      $cnt  = $conn->query("SELECT COUNT(*) AS c FROM benefit_requests WHERE YEAR(created_at)=$yr")->fetch_assoc()['c'];
      $rno  = 'REQ-'.$yr.'-'.str_pad($cnt+1,5,'0',STR_PAD_LEFT);
      $set[] = "`request_no` = '$rno'";
      $conn->query("INSERT INTO benefit_requests SET ".implode(', ',$set));
      echo json_encode(['success'=>true,'id'=>$conn->insert_id,'request_no'=>$rno,'message'=>'Request submitted.']);
    }
    break;

  case 'delete':
    $data = json_decode(file_get_contents('php://input'),true);
    $id = (int)($data['id']??0);
    $conn->query("DELETE FROM benefit_requests WHERE id=$id");
    echo json_encode(['success'=>true]);
    break;

  default:
    echo json_encode(['error'=>'Unknown action']);
}
$conn->close();

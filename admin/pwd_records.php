<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>List of PWD's | OSCA-CSWDO</title>
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body{background-color:#f8fafc;color:#1e293b;font-family:ui-sans-serif,system-ui,sans-serif;}
    .page-header{margin-bottom:20px;padding-bottom:10px;border-bottom:1px solid #e2e8f0;}
    .page-title{font-size:24px;font-weight:700;color:#0f172a;}
    .page-sub{font-size:14px;color:#64748b;}
    .card{background:white;border:1px solid #e2e8f0;border-radius:12px;padding:14px;box-shadow:0 1px 3px rgba(0,0,0,0.05);}
    .tbl{width:100%;border-collapse:collapse;text-align:left;font-size:13px;letter-spacing:-0.01em;}
    .tbl th{background:#f1f5f9;padding:12px 16px;font-weight:600;color:#475569;border-bottom:2px solid #e2e8f0;white-space:nowrap;}
    .tbl td{padding:12px 16px;border-bottom:1px solid #e2e8f0;vertical-align:middle;line-height:1.5;}
    .tbl tbody tr.data-row{cursor:pointer;transition:background 0.15s ease;}
    .tbl tbody tr.data-row:hover{background:#f8fafc;}
    .tbl tbody tr.sel{background:#f0fdf4!important;}
    .hint-bar{background:#f8fafc;padding:10px 16px;font-size:12px;color:#64748b;border-top:1px solid #e2e8f0;}
    .badge{display:inline-block;padding:2px 8px;font-size:11px;font-weight:600;border-radius:99px;}
    .badge-blue{background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;}
    .all-btn{display:flex;align-items:center;gap:6px;padding:8px 14px;border:2px solid #16a34a;border-radius:7px;background:#fff;font-size:14px;font-weight:700;cursor:pointer;color:#16a34a;white-space:nowrap;user-select:none;}
    .all-btn:hover{background:#f0fdf4;}
    .filter-menu{position:absolute;top:44px;left:0;background:#fff;border:1px solid #e2e8f0;border-radius:8px;min-width:220px;z-index:300;overflow:hidden;box-shadow:0 6px 20px rgba(0,0,0,.12);}
    .fmenu-item{padding:10px 14px;cursor:pointer;font-size:13.5px;color:#0f172a;display:flex;align-items:center;gap:10px;border-bottom:1px solid #f8fafc;}
    .fmenu-item:last-child{border-bottom:none;}
    .fmenu-item:hover{background:#f1f5f9;}
    .fmenu-item.active{background:#f0fdf4;color:#16a34a;font-weight:700;}
    .param-group{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
    .param-ctrl{padding:8px 12px;border:2px solid #16a34a;border-radius:7px;font-size:14px;outline:none;background:#fff;color:#0f172a;min-width:220px;}
    .param-ctrl:focus{box-shadow:0 0 0 3px rgba(22,163,74,.13);}
    .combo-wrapper{position:relative;display:inline-block;}
    .combo-box-btn{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:8px 14px;border:2px solid #16a34a;border-radius:7px;background:#fff;font-size:14px;color:#0f172a;cursor:pointer;min-width:220px;user-select:none;}
    .combo-dropdown{position:absolute;top:44px;left:0;background:#fff;border:1px solid #e2e8f0;border-radius:8px;min-width:250px;max-height:280px;z-index:400;box-shadow:0 6px 20px rgba(0,0,0,.12);display:flex;flex-direction:column;}
    .combo-search-container{padding:8px;border-bottom:1px solid #e2e8f0;background:#f8fafc;position:sticky;top:0;}
    .combo-search-input{width:100%;padding:6px 10px;font-size:13px;border:1px solid #cbd5e1;border-radius:5px;outline:none;}
    .combo-search-input:focus{border-color:#16a34a;box-shadow:0 0 0 2px rgba(22,163,74,.1);}
    .combo-options-list{overflow-y:auto;flex-grow:1;max-height:200px;}
    .combo-opt-item{padding:9px 14px;font-size:13px;color:#334155;cursor:pointer;}
    .combo-opt-item:hover{background:#f1f5f9;color:#0f172a;}
    .combo-opt-item.selected{background:#f0fdf4;color:#16a34a;font-weight:600;}
    .combo-no-results{display:none;padding:20px 14px;text-align:center;border-top:1px solid #f1f5f9;}
    .date-input{padding:7px 10px;border:2px solid #16a34a;border-radius:7px;font-size:13.5px;outline:none;color:#0f172a;background:#fff;}
    .date-label{font-size:12px;font-weight:600;color:#475569;}
    .clr-btn{padding:7px 13px;border:1px solid #e2e8f0;border-radius:7px;font-size:13px;cursor:pointer;background:#f8fafc;color:#475569;}
    .clr-btn:hover{background:#f1f5f9;}
    .no-results-cell{text-align:center;padding:40px 20px;}
    .modal-bg{position:fixed;inset:0;background:rgba(15,23,42,.6);backdrop-filter:blur(4px);display:flex;align-items:flex-start;justify-content:center;padding:40px 16px;overflow-y:auto;opacity:0;pointer-events:none;transition:opacity 0.2s ease;z-index:50;}
    .modal-bg.open{opacity:1;pointer-events:auto;}
    .modal-box{background:white;border-radius:16px;width:100%;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);overflow:hidden;transform:translateY(-20px);transition:transform 0.2s ease;}
    .modal-bg.open .modal-box{transform:translateY(0);}
    .sec-title{font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;padding-bottom:6px;margin-bottom:10px;border-bottom:1px solid;display:flex;align-items:center;gap:8px;}
    .field-wrap{padding:10px 14px;background:#fff;border-right:1px solid #f1f5f9;border-bottom:1px solid #f1f5f9;}
    .field-lbl{font-size:11px;text-transform:uppercase;color:#94a3b8;font-weight:600;letter-spacing:0.02em;}
    .field-val{font-size:13.5px;color:#334155;font-weight:500;margin-top:2px;}
    .btn{padding:8px 16px;font-size:14px;font-weight:600;border-radius:6px;cursor:pointer;transition:all 0.15s;}
    .btn-gray{background:#e2e8f0;color:#475569;}.btn-gray:hover{background:#cbd5e1;}
  </style>
</head>
<body class="p-6">
<?php 
if(file_exists('layout/sidebar.php')) include 'layout/sidebar.php';
if(file_exists('layout/header.php'))  include 'layout/header.php';
?>
<main id="mainContent" class="max-w-7xl mx-auto">
<div class="page-header">
  <div>
    <h1 class="page-title">List of PWD's</h1>
    <p class="page-sub">Registered persons with disability — single-click to select, double-click to view</p>
  </div>
</div>

<div class="card" style="margin-bottom:14px;padding:12px 16px;">
  <div style="display:flex;align-items:center;gap:9px;flex-wrap:wrap;position:relative;" id="filterRow">
    <button class="all-btn" id="allBtn" onclick="toggleMenu(event)">
      <i class="fas fa-sliders-h" style="font-size:13px;"></i>
      <span id="allBtnLabel">All</span>
      <i class="fas fa-chevron-down" id="chevIcon" style="font-size:11px;transition:transform .18s;"></i>
    </button>
    <div class="filter-menu" id="filterMenu" style="display:none;">
      <div class="fmenu-item" data-filter="pwdid"      onclick="selectFilter('pwdid')"><i class="fas fa-id-badge" style="color:#16a34a;"></i> PWD ID Number</div>
      <div class="fmenu-item" data-filter="regdate"    onclick="selectFilter('regdate')"><i class="fas fa-calendar-alt" style="color:#16a34a;"></i> Date Registered</div>
      <div class="fmenu-item" data-filter="name"       onclick="selectFilter('name')"><i class="fas fa-user" style="color:#16a34a;"></i> Full Name</div>
      <div class="fmenu-item" data-filter="disability" onclick="selectFilter('disability')"><i class="fas fa-wheelchair" style="color:#16a34a;"></i> Type of Disability</div>
      <div class="fmenu-item" data-filter="cause"      onclick="selectFilter('cause')"><i class="fas fa-notes-medical" style="color:#16a34a;"></i> Cause of Disability</div>
      <div class="fmenu-item" data-filter="brgy"       onclick="selectFilter('brgy')"><i class="fas fa-map-marker-alt" style="color:#16a34a;"></i> Barangay Address</div>
      <div class="fmenu-item" data-filter="employment" onclick="selectFilter('employment')"><i class="fas fa-briefcase" style="color:#16a34a;"></i> Employment Status</div>
    </div>
    <div id="paramSlot"></div>
    <button class="clr-btn" id="clearBtn" onclick="clearFilter()" style="display:none;"><i class="fas fa-times"></i> Clear</button>
    <span id="rc" style="font-size:12px;color:#94a3b8;font-style:italic;margin-left:4px;"></span>
  </div>
</div>

<div class="card" style="padding:0;overflow:hidden;">
<div style="overflow-x:auto;">
<table class="tbl">
<thead id="th"><tr>
  <th>PWD ID Number</th>
  <th>Date Registered</th>
  <th>Full Name</th>
  <th>Type of Disability</th>
  <th>Cause of Disability</th>
  <th>Address (Full)</th>
  <th>Contact No.</th>
  <th>Date of Birth</th>
  <th>Sex</th>
  <th>Civil Status</th>
  <th>Educational Attainment</th>
  <th>Employment Status</th>
</tr></thead>
<tbody id="tb">
<?php
$rows=[
  ['PWD-2025-0374','01/20/2025','Cruz, Marilou Bautista','Physical Disability','Congenital Inborn','Purok 2, Balangasan, Pagadian City','0917-001-1122','03/08/1991','Female','Single','College Level','Unemployed','None','P0/month','Cruz, Ana B. (Mother)','PWD Assistive Device Grant','DSWD Cash Assistance','PWDIC-PGD-2025-0374','01/20/2025','O+'],
  ['PWD-2025-0373','01/18/2025','Fernandez, Ramon Castillo Jr.','Visual Disability','Illness','Purok 4, Sta. Maria, Pagadian City','0918-002-2233','07/14/1980','Male','Married','College Graduate','Employed','Private','Massage Therapist','P8,500/month','Fernandez, Lina C. (Wife)','20% Discount on Medicines','Livelihood Assistance','PWDIC-PGD-2025-0373','01/18/2025','A+'],
  ['PWD-2025-0372','01/15/2025','Abad, Grace Tumaob','Hearing Impairment','Congenital Inborn','Block 3, Lot 9, Tiguma, Pagadian City','0919-003-3344','02/22/1997','Female','Single','College Graduate','Employed','Government','Office Staff','P15,000/month','Abad, Roberto T. (Father)','Educational Assistance','None','PWDIC-PGD-2025-0372','01/15/2025','B+'],
  ['PWD-2025-0371','01/10/2025','Ramos, Eduardo Lumba','Psychosocial Disability','Illness','Purok 5, Dao, Pagadian City','0920-004-4455','10/30/1973','Male','Married','Highschool Graduate','Unemployed','None','P0/month','Ramos, Patricia L. (Wife)','Free Medical Consultation','PhilHealth NHTS Enrolled','PWDIC-PGD-2025-0371','01/10/2025','O-'],
  ['PWD-2025-0360','12/22/2024','Santos, Florencia Villanueva','Mental/Intellectual','Congenital Inborn','Purok 1, San Jose, Pagadian City','0921-005-5566','09/05/1984','Female','Single','Elementary Graduate','Unemployed','None','P0/month','Santos, Elvira V. (Mother)','Quarterly Cash Assistance','DSWD Cash Assistance','PWDIC-PGD-2025-0360','12/22/2024','AB+'],
  ['PWD-2025-0355','12/10/2024','Orquiza, Miguel Orada','Physical Disability','Injury','Block 4, Lot 6, Buenavista, Pagadian City','0922-006-6677','04/17/1987','Male','Married','Vocational','Employed','Self-Employed','Welding Shop Owner','P12,000/month','Orquiza, Mercy O. (Wife)','10% Discount on Transport','Livelihood Tools Grant','PWDIC-PGD-2025-0355','12/10/2024','B-'],
  ['PWD-2025-0350','11/05/2024','Dumandan, Jeffrey Panganiban','Orthopedic Disability','Injury','Purok 3, Gumiac, Pagadian City','0935-123-4567','11/12/1993','Male','Single','Highschool Graduate','Employed','Private','Utility Worker','P9,000/month','Dumandan, Maria P. (Mother)','Medical Subsidy','None','PWDIC-PGD-2025-0350','11/05/2024','A-'],
  ['PWD-2025-0348','10/19/2024','Mercado, Clara Delos Santos','Learning Disability','Congenital Inborn','Purok 6, Kawit, Pagadian City','0947-765-4321','05/24/2002','Female','Single','Highschool Level','Unemployed','None','P0/month','Mercado, Tomas D. (Father)','TESDA Scholarship Priority','None','PWDIC-PGD-2025-0348','10/19/2024','O+'],
  ['PWD-2025-0342','09/03/2024','Aquino, Reynaldo Garcia','Visual Disability','Illness','Purok 1, Tuburan, Pagadian City','0915-888-9900','01/05/1965','Male','Married','Elementary Graduate','Unemployed','None','P0/month','Aquino, Elena G. (Wife)','Senior-PWD Dual Support','DSWD Social Pension','PWDIC-PGD-2025-0342','09/03/2024','B+'],
  ['PWD-2025-0339','08/14/2024','Torres, Blessie Alcantara','Physical Disability','Congenital Inborn','Block 1, San Francisco, Pagadian City','0927-444-5566','08/30/1999','Female','Single','College Graduate','Employed','Government','Data Encoder','P16,500/month','Torres, Jaime A. (Father)','Free Therapy Sessions','None','PWDIC-PGD-2025-0339','08/14/2024','AB-']
];
foreach($rows as $r):
  $parts=explode(',',$r[5]); $brgy=isset($parts[0])?trim($parts[0]):'';
?>
<tr class="data-row" onclick="selRow(this)" ondblclick="openViewFromRow(this)"
    data-pwdid="<?=strtolower($r[0])?>"
    data-regdate="<?=$r[1]?>"
    data-name="<?=strtolower($r[2])?>"
    data-disability="<?=strtolower($r[3])?>"
    data-cause="<?=strtolower($r[4])?>"
    data-barangay="<?=strtolower($brgy)?>"
    data-address="<?=$r[5]?>"
    data-contact="<?=$r[6]?>"
    data-dob="<?=$r[7]?>"
    data-sex="<?=$r[8]?>"
    data-civil="<?=$r[9]?>"
    data-education="<?=$r[10]?>"
    data-employment="<?=$r[11]?>"
    data-emptype="<?=$r[12]?>"
    data-occupation="<?=$r[13]?>"
    data-income="<?=$r[14]?>"
    data-caregiver="<?=$r[15]?>"
    data-benefits="<?=$r[16]?>"
    data-assistance="<?=$r[17]?>"
    data-cardno="<?=$r[18]?>"
    data-issued="<?=$r[19]?>"
    data-blood="<?=$r[20]?>">
  <td style="font-weight:700;color:#16a34a;white-space:nowrap;"><?=$r[0]?></td>
  <td style="color:#64748b;white-space:nowrap;"><?=$r[1]?></td>
  <td style="font-weight:600;white-space:nowrap;"><?=explode(',',$r[2])[0].(isset(explode(',',$r[2])[1])?', '.explode(',',$r[2])[1]:'')?></td>
  <td><span class="badge badge-blue"><?=$r[3]?></span></td>
  <td style="color:#475569;white-space:nowrap;"><?=$r[4]?></td>
  <td style="color:#475569;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?=$r[5]?></td>
  <td style="color:#64748b;white-space:nowrap;"><?=$r[6]?></td>
  <td style="white-space:nowrap;"><?=$r[7]?></td>
  <td><?=$r[8]?></td>
  <td><?=$r[9]?></td>
  <td style="color:#475569;white-space:nowrap;"><?=$r[10]?></td>
  <td><span style="font-weight:600;color:<?=$r[11]==='Employed'?'#16a34a':'#d97706'?>;"><?=$r[11]?></span></td>
</tr>
<?php endforeach;?>
<tr id="noRecordsRow" style="display:none;background:#fff;">
  <td colspan="12" class="no-results-cell">
    <div style="display:flex;flex-direction:column;align-items:center;gap:10px;">
      <div style="width:52px;height:52px;background:#f1f5f9;border-radius:50%;display:flex;align-items:center;justify-content:center;"><i class="fas fa-search" style="font-size:20px;color:#cbd5e1;"></i></div>
      <div style="font-size:15px;font-weight:600;color:#475569;">No Matching Records Found</div>
      <div style="font-size:12px;color:#94a3b8;">Try a different search or clear the filter.</div>
    </div>
  </td>
</tr>
</tbody>
</table>
</div>
<div class="hint-bar" id="hintBar"><i class="fas fa-mouse-pointer" style="margin-right:5px;"></i>Double-click any row to view full profile insights</div>
</div>
</main>

<!-- VIEW MODAL -->
<div id="viewModal" class="modal-bg" onclick="if(event.target===this)this.classList.remove('open')">
<div class="modal-box" style="max-width:720px;margin-bottom:40px;">
  <div style="background:linear-gradient(135deg,#14532d,#16a34a);padding:22px 28px;display:flex;align-items:center;justify-content:space-between;">
    <div style="display:flex;align-items:center;gap:16px;">
      <div style="width:56px;height:56px;background:rgba(255,255,255,.18);border-radius:50%;display:flex;align-items:center;justify-content:center;border:2px solid rgba(255,255,255,.3);">
        <i class="fas fa-file-alt" style="font-size:22px;color:#fff;"></i></div>
      <div>
        <div style="font-size:10px;color:rgba(255,255,255,.6);font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px;">PAGADIAN CITY REGISTRY FORM</div>
        <div style="font-size:18px;font-weight:800;color:#fff;line-height:1.2;" id="mName">—</div>
        <div style="font-size:12px;color:rgba(255,255,255,.7);margin-top:3px;" id="mPwdId">PWD ID NUMBER: —</div>
      </div>
    </div>
    <div style="text-align:right;">
      <div id="mDisBadge" style="display:inline-block;padding:5px 13px;border-radius:99px;font-size:11px;font-weight:700;background:rgba(255,255,255,.2);color:#fff;margin-bottom:4px;"></div>
      <div style="font-size:11px;color:rgba(255,255,255,.6);">ID REF NO: <span id="mCardNo">—</span></div>
      <div style="font-size:11px;color:rgba(255,255,255,.6);">Blood Type: <span id="mBlood">—</span></div>
      <button onclick="document.getElementById('viewModal').classList.remove('open')" style="background:rgba(255,255,255,.15);border:none;color:#fff;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:18px;margin-top:6px;">×</button>
    </div>
  </div>
  <div style="padding:24px 28px;max-height:65vh;overflow-y:auto;">
    <div style="margin-bottom:18px;">
      <div class="sec-title" style="color:#166534;border-color:#bbf7d0;"><i class="fas fa-notes-medical"></i> Disability Assessment</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;border:1px solid #f1f5f9;border-radius:8px;overflow:hidden;">
        <div class="field-wrap"><div class="field-lbl">Type of Disability</div><div class="field-val" id="mDisType">—</div></div>
        <div class="field-wrap"><div class="field-lbl">Cause of Disability</div><div class="field-val" id="mCause">—</div></div>
      </div>
    </div>
    <div style="margin-bottom:18px;">
      <div class="sec-title" style="color:#166534;border-color:#bbf7d0;"><i class="fas fa-id-card"></i> Personal Details</div>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;border:1px solid #f1f5f9;border-radius:8px;overflow:hidden;">
        <div class="field-wrap" style="grid-column:span 3"><div class="field-lbl">Full Name (Last Name, First Name, Middle Name)</div><div class="field-val" id="mFullName">—</div></div>
        <div class="field-wrap" style="grid-column:span 2"><div class="field-lbl">Address (House No./Street/Barangay/Municipality/Province)</div><div class="field-val" id="mAddress">—</div></div>
        <div class="field-wrap"><div class="field-lbl">Contact Details (Mobile)</div><div class="field-val" id="mContact">—</div></div>
        <div class="field-wrap"><div class="field-lbl">Date of Birth</div><div class="field-val" id="mDob">—</div></div>
        <div class="field-wrap"><div class="field-lbl">Sex</div><div class="field-val" id="mSex">—</div></div>
        <div class="field-wrap"><div class="field-lbl">Civil Status</div><div class="field-val" id="mCivil">—</div></div>
      </div>
    </div>
    <div style="margin-bottom:18px;">
      <div class="sec-title" style="color:#d97706;border-color:#fde68a;"><i class="fas fa-user-graduate"></i> Educational &amp; Socio-Economic Status</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;border:1px solid #f1f5f9;border-radius:8px;overflow:hidden;">
        <div class="field-wrap" style="grid-column:span 2"><div class="field-lbl">Educational Attainment</div><div class="field-val" id="mEdu">—</div></div>
        <div class="field-wrap"><div class="field-lbl">Employment Status</div><div class="field-val" id="mEmp">—</div></div>
        <div class="field-wrap"><div class="field-lbl">Type of Employment / Employer</div><div class="field-val" id="mEmpType">—</div></div>
        <div class="field-wrap" style="grid-column:span 2"><div class="field-lbl">Occupation / Monthly Income</div><div class="field-val" id="mOccInc">—</div></div>
      </div>
    </div>
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:11px 16px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:6px;">
      <div style="display:flex;align-items:center;gap:7px;"><i class="fas fa-building" style="color:#16a34a;font-size:13px;"></i>
      <span style="font-size:12px;font-weight:600;color:#166534;">City Government of Pagadian · PWD Affairs Office</span></div>
      <div style="font-size:11px;color:#64748b;">Date Registered: <span id="mRegDate" style="font-weight:700;color:#0f172a;">—</span></div>
    </div>
  </div>
  <div style="padding:14px 28px;border-top:1px solid #f1f5f9;background:#f8fafc;display:flex;justify-content:flex-end;">
    <button onclick="document.getElementById('viewModal').classList.remove('open')" class="btn btn-gray">Close</button>
  </div>
</div>
</div>

<script>
var _sel=null,_menuOpen=false,_activeFilter=null;
var _activeValue='',_dateFrom='',_dateTo='',_comboOpen=false;

var FILTER_LABELS={pwdid:'PWD ID Number',regdate:'Date Registered',name:'Full Name',disability:'Type of Disability',cause:'Cause of Disability',brgy:'Barangay Address',employment:'Employment Status'};
var FILTER_PH={pwdid:'Search PWD ID number...',name:'Enter full name search...',brgy:'Enter barangay name...'};
var DISABILITY_OPTIONS=['Psychosocial Disability','Visual Disability','Hearing Impairment','Mental/Intellectual','Learning Disability','Physical Disability','Orthopedic Disability'];
var CAUSE_OPTIONS=['Congenital Inborn','Illness','Injury'];

function selRow(tr){if(_sel)_sel.classList.remove('sel');if(_sel===tr){_sel=null;return;}tr.classList.add('sel');_sel=tr;}

function openViewFromRow(tr){
  var cells=tr.getElementsByTagName('td');
  var formattedName=cells[2]?cells[2].textContent.trim():'';
  document.getElementById('mName').textContent=formattedName;
  document.getElementById('mPwdId').textContent='PWD ID NUMBER: '+(tr.dataset.pwdid||'').toUpperCase();
  document.getElementById('mCardNo').textContent=(tr.dataset.cardno||'').toUpperCase();
  document.getElementById('mBlood').textContent=tr.dataset.blood||'—';
  document.getElementById('mDisBadge').textContent=tr.dataset.disability.toUpperCase();
  document.getElementById('mFullName').textContent=formattedName;
  document.getElementById('mAddress').textContent=tr.dataset.address||'';
  document.getElementById('mContact').textContent=tr.dataset.contact||'';
  document.getElementById('mDob').textContent=tr.dataset.dob||'';
  document.getElementById('mSex').textContent=tr.dataset.sex||'';
  document.getElementById('mCivil').textContent=tr.dataset.civil||'';
  document.getElementById('mDisType').textContent=tr.dataset.disability||'';
  document.getElementById('mCause').textContent=tr.dataset.cause||'';
  document.getElementById('mEdu').textContent=tr.dataset.education||'—';
  document.getElementById('mEmp').textContent=tr.dataset.employment||'';
  document.getElementById('mEmpType').textContent=tr.dataset.emptype||'—';
  var occ=tr.dataset.occupation||'None';
  var inc=tr.dataset.income||'P0/month';
  document.getElementById('mOccInc').textContent=occ+' ('+inc+')';
  document.getElementById('mRegDate').textContent=tr.dataset.regdate||'';
  document.getElementById('viewModal').classList.add('open');
}

function toggleMenu(e){
  e.stopPropagation();_menuOpen=!_menuOpen;
  document.getElementById('filterMenu').style.display=_menuOpen?'block':'none';
  document.getElementById('chevIcon').style.transform=_menuOpen?'rotate(180deg)':'';
}
document.addEventListener('click',function(e){
  var r=document.getElementById('filterRow');
  if(r&&!r.contains(e.target)){_menuOpen=false;document.getElementById('filterMenu').style.display='none';document.getElementById('chevIcon').style.transform='';}
  var cw=document.getElementById('comboWrapper');
  var cd=document.getElementById('comboDropdownMenu');
  if(cd&&cw&&!cw.contains(e.target)){_comboOpen=false;cd.style.display='none';}
});

function selectFilter(type){
  _activeFilter=type;_activeValue='';_dateFrom='';_dateTo='';_menuOpen=false;_comboOpen=false;
  document.getElementById('filterMenu').style.display='none';
  document.getElementById('chevIcon').style.transform='';
  document.querySelectorAll('.fmenu-item').forEach(function(el){el.classList.toggle('active',el.dataset.filter===type);});
  document.getElementById('allBtnLabel').textContent=FILTER_LABELS[type];
  var slot=document.getElementById('paramSlot');

  if(type==='regdate'){
    slot.innerHTML='<div class="param-group"><span class="date-label">From:</span><input type="date" id="dateFrom" class="date-input" onchange="onDateRangeChange()"><span class="date-label">To:</span><input type="date" id="dateTo" class="date-input" onchange="onDateRangeChange()"></div>';

  }else if(type==='disability'||type==='cause'){
    var opts=(type==='disability')?DISABILITY_OPTIONS:CAUSE_OPTIONS;
    var optHTML=opts.map(function(o){return '<div class="combo-opt-item" onclick="selectComboOpt(\''+o+'\')">'+o+'</div>';}).join('');
    slot.innerHTML=
      '<div class="combo-wrapper" id="comboWrapper">'+
        '<div class="combo-box-btn" onclick="toggleComboDropdown(event)">'+
          '<span id="comboSelectedLabel">— Choose —</span>'+
          '<i class="fas fa-chevron-down" style="font-size:11px;color:#94a3b8;"></i>'+
        '</div>'+
        '<div class="combo-dropdown" id="comboDropdownMenu" style="display:none;">'+
          '<div class="combo-search-container">'+
            '<input type="text" id="comboSearchInput" class="combo-search-input" placeholder="Type to search..." oninput="filterComboOptions(this.value)">'+
          '</div>'+
          '<div class="combo-options-list" id="comboOptionsList">'+
            optHTML+
            /* ── No-results message (hidden by default) ── */
            '<div id="comboNoResults" class="combo-no-results">'+
              '<i class="fas fa-search" style="font-size:24px;color:#e2e8f0;display:block;margin-bottom:8px;"></i>'+
              '<div style="font-size:13px;font-weight:600;color:#64748b;">No matching options</div>'+
              '<div style="font-size:11px;color:#94a3b8;margin-top:3px;">Try a different keyword</div>'+
            '</div>'+
          '</div>'+
        '</div>'+
      '</div>';

  }else if(type==='employment'){
    slot.innerHTML='<select id="paramCtrl" class="param-ctrl" style="cursor:pointer;" onchange="onParamChange(this.value)"><option value="">Select Status...</option><option>Employed</option><option>Unemployed</option></select>';
  }else{
    slot.innerHTML='<input id="paramCtrl" type="text" class="param-ctrl" placeholder="'+(FILTER_PH[type]||'Search...')+'" oninput="onParamChange(this.value)">';
    setTimeout(function(){var i=document.getElementById('paramCtrl');if(i)i.focus();},40);
  }
  document.getElementById('clearBtn').style.display='inline-flex';
  ft();
}

function toggleComboDropdown(e){
  e.stopPropagation();_comboOpen=!_comboOpen;
  var menu=document.getElementById('comboDropdownMenu');
  menu.style.display=_comboOpen?'flex':'none';
  if(_comboOpen){
    var inp=document.getElementById('comboSearchInput');
    if(inp){inp.value='';inp.focus();}
    filterComboOptions('');
  }
}

/* ── ONLY CHANGE: show "No matching options" when search finds nothing ── */
function filterComboOptions(text){
  var lower=text.toLowerCase();
  var items=document.querySelectorAll('.combo-opt-item');
  var visible=0;
  items.forEach(function(item){
    var match=item.textContent.toLowerCase().includes(lower);
    item.style.display=match?'block':'none';
    if(match) visible++;
  });
  var noRes=document.getElementById('comboNoResults');
  if(noRes) noRes.style.display=(visible===0)?'block':'none';
}

function selectComboOpt(val){
  document.getElementById('comboSelectedLabel').textContent=val;
  document.querySelectorAll('.combo-opt-item').forEach(function(item){item.classList.toggle('selected',item.textContent===val);});
  _activeValue=val;_comboOpen=false;
  document.getElementById('comboDropdownMenu').style.display='none';
  ft();
}

function onParamChange(val){_activeValue=val;ft();}
function onDateRangeChange(){
  _dateFrom=document.getElementById('dateFrom').value;
  _dateTo=document.getElementById('dateTo').value;
  ft();
}
function clearFilter(){
  _activeFilter=null;_activeValue='';_dateFrom='';_dateTo='';
  document.getElementById('paramSlot').innerHTML='';
  document.getElementById('clearBtn').style.display='none';
  document.getElementById('allBtnLabel').textContent='All';
  document.querySelectorAll('.fmenu-item').forEach(function(el){el.classList.remove('active');});
  ft();
}

function parseFormDate(str){
  if(!str) return null;
  var p=str.split('/');if(p.length!==3)return null;
  return new Date(p[2],p[0]-1,p[1]);
}

function ft(){
  var allRows=document.querySelectorAll('#tb tr.data-row');var v=0;
  allRows.forEach(function(r){
    var ok=true;
    if(_activeFilter){
      if(_activeFilter==='regdate'){
        if(_dateFrom||_dateTo){
          var rowDate=parseFormDate(r.dataset.regdate);
          if(!rowDate){ok=false;}else{
            if(_dateFrom){var dFrom=new Date(_dateFrom);dFrom.setHours(0,0,0,0);if(rowDate<dFrom)ok=false;}
            if(_dateTo){var dTo=new Date(_dateTo);dTo.setHours(23,59,59,999);if(rowDate>dTo)ok=false;}
          }
        }
      }else if(_activeValue){
        var val=_activeValue.toLowerCase();
        if(_activeFilter==='pwdid')          ok=r.dataset.pwdid.includes(val);
        else if(_activeFilter==='name')      ok=r.dataset.name.includes(val);
        else if(_activeFilter==='disability')ok=r.dataset.disability.includes(val);
        else if(_activeFilter==='cause')     ok=r.dataset.cause.includes(val);
        else if(_activeFilter==='brgy')      ok=r.dataset.barangay.includes(val);
        else if(_activeFilter==='employment')ok=r.dataset.employment.toLowerCase()===val;
      }
    }
    r.style.display=ok?'':'none';if(ok)v++;
  });
  var nr=document.getElementById('noRecordsRow');
  var th=document.getElementById('th');var hb=document.getElementById('hintBar');
  var total=allRows.length;
  if(v===0&&_activeFilter){
    if(nr)nr.style.display='';if(th)th.style.display='none';if(hb)hb.style.visibility='hidden';
    document.getElementById('rc').textContent='No matching records found';
  }else{
    if(nr)nr.style.display='none';if(th)th.style.display='';if(hb)hb.style.visibility='visible';
    document.getElementById('rc').textContent='Showing '+v+' of '+total+' records';
  }
}
document.addEventListener('DOMContentLoaded',ft);
</script>
</body>
</html>
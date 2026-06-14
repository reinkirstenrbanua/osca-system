<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>List of Senior Citizens | OSCA-CSWDO</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body{background-color:#f8fafc;color:#1e293b;font-family:ui-sans-serif,system-ui,sans-serif;}
        .page-header{margin-bottom:24px;padding-bottom:12px;border-bottom:1px solid #e2e8f0;}
        .page-title{font-size:24px;font-weight:700;color:#0f172a;}
        .page-sub{font-size:14px;color:#64748b;}
        .card{background:white;border:1px solid #e2e8f0;border-radius:12px;padding:16px;box-shadow:0 1px 3px rgba(0,0,0,0.05);}
        .tbl{width:100%;border-collapse:collapse;text-align:left;font-size:14px;}
        .tbl th{background:#f1f5f9;padding:12px 16px;font-weight:600;color:#475569;border-bottom:2px solid #e2e8f0;}
        .tbl td{padding:12px 16px;border-bottom:1px solid #f1f5f9;vertical-align:middle;}
        .tbl tbody tr.data-row{cursor:pointer;transition:background 0.15s;}
        .tbl tbody tr.data-row:hover{background:#f8fafc;}
        .tbl tbody tr.sel{background:#eff6ff!important;}
        .hint-bar{background:#f8fafc;padding:10px 16px;font-size:12px;color:#64748b;border-top:1px solid #e2e8f0;}
        /* ── All-button dropdown (blue for Senior Citizens) ── */
        .all-btn{display:flex;align-items:center;gap:6px;padding:8px 14px;border:2px solid #1d4ed8;border-radius:7px;background:#fff;font-size:14px;font-weight:700;cursor:pointer;color:#1d4ed8;white-space:nowrap;user-select:none;}
        .all-btn:hover{background:#eff6ff;}
        .filter-menu{position:absolute;top:44px;left:0;background:#fff;border:1px solid #e2e8f0;border-radius:9px;min-width:210px;z-index:300;overflow:hidden;box-shadow:0 6px 20px rgba(0,0,0,.12);}
        .fmenu-item{padding:11px 16px;cursor:pointer;font-size:14px;color:#0f172a;display:flex;align-items:center;gap:10px;border-bottom:1px solid #f8fafc;}
        .fmenu-item:last-child{border-bottom:none;}
        .fmenu-item:hover{background:#f1f5f9;}
        .fmenu-item.active{background:#eff6ff;color:#1d4ed8;font-weight:700;}
        .clr-btn{padding:7px 13px;border:1px solid #e2e8f0;border-radius:7px;font-size:13px;cursor:pointer;background:#f8fafc;color:#475569;}
        .clr-btn:hover{background:#f1f5f9;}
        /* Modals */
        .modal-bg{position:fixed;inset:0;background:rgba(15,23,42,.6);backdrop-filter:blur(4px);display:flex;align-items:flex-start;justify-content:center;padding:40px 16px;overflow-y:auto;opacity:0;pointer-events:none;transition:opacity 0.2s;z-index:50;}
        .modal-bg.open{opacity:1;pointer-events:auto;}
        .modal-box{background:white;border-radius:16px;width:100%;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);overflow:hidden;transform:translateY(-20px);transition:transform 0.2s;}
        .modal-bg.open .modal-box{transform:translateY(0);}
        .sec-title{font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;padding-bottom:6px;margin-bottom:10px;border-bottom:1px solid;display:flex;align-items:center;gap:8px;}
        .field-wrap{padding:10px 14px;background:#fff;border-right:1px solid #f1f5f9;border-bottom:1px solid #f1f5f9;}
        .field-lbl{font-size:11px;text-transform:uppercase;color:#94a3b8;font-weight:600;letter-spacing:0.02em;}
        .field-val{font-size:13.5px;color:#334155;font-weight:500;margin-top:2px;}
        .btn{padding:8px 16px;font-size:14px;font-weight:600;border-radius:6px;cursor:pointer;}
        .btn-gray{background:#e2e8f0;color:#475569;border:none;}
        .btn-gray:hover{background:#cbd5e1;}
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
    <h1 class="page-title">List of Senior Citizens</h1>
    <p class="page-sub">Registered senior citizens in Pagadian City — single-click to select, double-click to view</p>
  </div>
</div>

<!-- All-button dropdown filter (blue) -->
<div class="card" style="margin-bottom:14px;padding:12px 16px;">
  <div style="display:flex;align-items:center;gap:9px;flex-wrap:wrap;position:relative;" id="filterRow">
    <button class="all-btn" id="allBtn" onclick="toggleMenu(event)">
      <i class="fas fa-sliders-h" style="font-size:13px;"></i>
      <span id="allBtnLabel">All</span>
      <i class="fas fa-chevron-down" id="chevIcon" style="font-size:11px;transition:transform .18s;"></i>
    </button>
    <div class="filter-menu" id="filterMenu" style="display:none;">
      <div class="fmenu-item" data-filter="oscaid"  onclick="selectFilter('oscaid')"><i class="fas fa-id-badge" style="color:#1d4ed8;"></i> OSCA ID #</div>
      <div class="fmenu-item" data-filter="name"    onclick="selectFilter('name')"><i class="fas fa-user" style="color:#1d4ed8;"></i> Name</div>
      <div class="fmenu-item" data-filter="sex"     onclick="selectFilter('sex')"><i class="fas fa-venus-mars" style="color:#1d4ed8;"></i> Sex</div>
      <div class="fmenu-item" data-filter="civil"   onclick="selectFilter('civil')"><i class="fas fa-heart" style="color:#1d4ed8;"></i> Civil Status</div>
      <div class="fmenu-item" data-filter="brgy"    onclick="selectFilter('brgy')"><i class="fas fa-map-marker-alt" style="color:#1d4ed8;"></i> Barangay</div>
      <div class="fmenu-item" data-filter="regdate" onclick="selectFilter('regdate')"><i class="fas fa-calendar-alt" style="color:#1d4ed8;"></i> Date Registered</div>
    </div>
    <div id="paramSlot"></div>
    <button class="clr-btn" id="clearBtn" onclick="clearFilter()" style="display:none;"><i class="fas fa-times"></i> Clear</button>
    <span id="rc" style="font-size:12px;color:#94a3b8;font-style:italic;margin-left:4px;"></span>
  </div>
</div>

<!-- Table -->
<div class="card" style="padding:0;overflow:hidden;" id="tblCard">
<div style="overflow-x:auto;">
<table class="tbl">
<thead id="th"><tr>
  <th>OSCA ID</th><th>Date Registered</th><th>Full Name</th><th>Date of Birth</th>
  <th>Sex</th><th>Civil Status</th><th>Address (Full)</th><th>Contact No.</th>
</tr></thead>
<tbody id="tb">
<?php
$rows=[
  ['OSCA-2025-1248','January 15, 2025','Vidal, Carmelita Aguilar','March 12, 1957','Female','Widowed','Purok 3, Buenavista, Pagadian City','0917-111-2233','68','Roman Catholic','Filipino','March 12, 1957','Pagadian City, ZDS','Retired Teacher','P36,000/year','GSIS Pension','With Family','Yes — GSIS','Active','Yes — Hypertension, Arthritis','Monthly Pension, 20% Discount on Medicines, Grocery Subsidy Pack','None','Vidal, Maria R. (Daughter, 42, Employed)','SC-PGD-2025-0248','January 15, 2025'],
  ['OSCA-2025-1247','January 14, 2025','Montoya, Rodrigo Santos Sr.','June 5, 1953','Male','Married','Purok 1, Sta. Maria, Pagadian City','0918-222-3344','72','Roman Catholic','Filipino','June 5, 1953','Molave, ZDS','Retired Farmer','P18,000/year','Family Support','With Spouse','Yes — SSS','Active','Yes — Diabetes Type 2','Monthly Pension, Grocery Subsidy Pack, Free Medical Consultation','Vegetable Gardening (2023)','Montoya, Lourdes S. (Spouse, 68, Housewife)','SC-PGD-2025-0247','January 14, 2025'],
  ['OSCA-2025-1246','January 12, 2025','Lim, Adoracion Torres','August 20, 1960','Female','Married','Block 5, Lot 3, Tiguma, Pagadian City','0919-333-4455','65','Roman Catholic','Filipino','August 20, 1960','Pagadian City, ZDS','Retired Nurse','P48,000/year','GSIS Pension','With Family','Yes — GSIS','Active','No','Monthly Pension, 20% Discount on Medicines, Free Annual Physical Exam','None','Lim, Roberto T. (Spouse, 67, Retired)','SC-PGD-2025-0246','January 12, 2025'],
  ['OSCA-2025-1245','January 10, 2025','Daquigan, Jose Fernandez Jr.','February 28, 1945','Male','Widowed','Purok 4, Dao, Pagadian City','0920-444-5566','80','Iglesia ni Cristo','Filipino','February 28, 1945','Pagadian City, ZDS','Retired Fisherman','P6,000/year','Children Support','With Family','Yes — DSWD','Active','Yes — COPD, Hypertension','Monthly Pension — DSWD, Grocery Subsidy Pack','None','Daquigan, Ana F. (Daughter, 52, Self-employed)','SC-PGD-2025-0245','January 10, 2025'],
  ['OSCA-2025-1244','January 8, 2025','Señon, Natividad Cruz','October 14, 1955','Female','Single','Purok 2, Balangasan, Pagadian City','0921-555-6677','70','Roman Catholic','Filipino','October 14, 1955','Pagadian City, ZDS','Retired Vendor','P12,000/year','Family Support, DSWD Pension','With Relative','Yes — DSWD','Active','Yes — Hypertension','Monthly Pension — DSWD, Free Medical Consultation, 20% Discount on Medicines','Basket Weaving (2022)','Señon, Ramon C. (Brother, 65, Retired)','SC-PGD-2024-0244','January 8, 2025'],
  ['OSCA-2025-1230','December 20, 2024','Bantilan, Rosa Lumba','May 4, 1950','Female','Widowed','Purok 1, San Jose, Pagadian City','0922-666-7788','75','Roman Catholic','Filipino','May 4, 1950','Pagadian City, ZDS','None (Housewife)','P0/year','Children Support','With Family','Yes — DSWD','Active','Yes — Diabetes Type 2, Heart Disease','Monthly Pension — DSWD, Free Medical Consultation, Grocery Subsidy Pack','None','Bantilan, Pedro R. (Son, 48, Driver)','SC-PGD-2025-0230','December 20, 2024'],
  ['OSCA-2025-1215','December 5, 2024','Quimno, Ernesto Villanueva','September 18, 1957','Male','Married','Purok 5, Dumagoc, Pagadian City','0923-777-8899','68','Protestant','Filipino','September 18, 1957','Pagadian City, ZDS','Retired Carpenter','P24,000/year','SSS Pension','With Spouse','Yes — SSS','Active','Yes — Arthritis','Monthly Pension — SSS, 20% Discount on Medicines, Free Annual Physical Exam','Furniture Making (2021)','Quimno, Teresa V. (Spouse, 65, Housewife)','SC-PGD-2025-0215','December 5, 2024'],
  ['OSCA-2025-1200','November 18, 2024','Gabato, Lydia Palermo','April 2, 1943','Female','Widowed','Block 2, Lot 7, Taguiti, Pagadian City','0924-888-9900','82','Roman Catholic','Filipino','April 2, 1943','Pagadian City, ZDS','None','P0/year','DSWD Pension, Family Support','With Family','Yes — DSWD','Active','Yes — Stroke (2022), Hypertension, Cataracts','Monthly Pension — DSWD, Free Medical Consultation, Grocery Subsidy Pack','None','Gabato, Cristina P. (Daughter, 55, Teacher)','SC-PGD-2025-0200','November 18, 2024'],
  ['OSCA-2024-1150','September 3, 2024','Solis, Domingo Tejano','July 11, 1948','Male','Married','Purok 3, Lumbia, Pagadian City','0925-999-0011','77','Roman Catholic','Filipino','July 11, 1948','Dumingag, ZDS','Retired Farmer','P15,000/year','Rice Farm (seasonal)','With Family','No','Active','Yes — Hypertension','20% Discount on Medicines, Free Medical Consultation','Organic Farming (2023)','Solis, Maricel T. (Daughter-in-law, 44, Housewife)','SC-PGD-2024-0150','September 3, 2024'],
  ['OSCA-2024-1100','July 25, 2024','Cariño, Elena Manrique','December 3, 1959','Female','Single','Purok 6, Buenavista, Pagadian City','0926-000-1122','66','Roman Catholic','Filipino','December 3, 1959','Pagadian City, ZDS','Retired Accountant','P72,000/year','GSIS Pension','Alone','Yes — GSIS','Active','No','GSIS Pension, 20% Discount on Medicines, Free Annual Physical Exam','None','None (Lives alone)','SC-PGD-2024-0100','July 25, 2024'],
  ['OSCA-2024-1050','June 1, 2024','Tan, Florencio Go','January 15, 1935','Male','Widowed','Purok 1, Dao, Pagadian City','—','90','Roman Catholic','Filipino','January 15, 1935','Pagadian City, ZDS','None (Deceased)','N/A','N/A','N/A','N/A','Deceased','Yes — Multiple organ failure','Monthly Pension — DSWD (ceased), Burial Assistance (released June 2024)','None','Tan, Rosario G. (Daughter, 60, Homemaker)','SC-PGD-2024-0050','June 1, 2024'],
  ['OSCA-2024-1001','May 10, 2024','Ilustre, Milagros Ocampo','November 7, 1952','Female','Married','Block 1, Lot 2, Tiguma, Pagadian City','0927-111-2233','73','Roman Catholic','Filipino','November 7, 1952','Pagadian City, ZDS','Retired Principal (DepEd)','P84,000/year','GSIS Pension','With Spouse','Yes — GSIS','Active','Yes — Osteoporosis','GSIS Pension, 20% Discount on Medicines, Free Annual Physical Exam','None','Ilustre, Roberto O. (Spouse, 75, Retired)','SC-PGD-2024-0001','May 10, 2024'],
];
foreach($rows as $r):
  $parts=explode(',',$r[6]);$brgy=isset($parts[1])?trim($parts[1]):'';
  $d=htmlspecialchars(json_encode(['osca'=>$r[0],'regDate'=>$r[1],'name'=>$r[2],'dob'=>$r[3],'sex'=>$r[4],'civil'=>$r[5],'address'=>$r[6],'contact'=>$r[7],'age'=>$r[8],'religion'=>$r[9],'nationality'=>$r[10],'birthdate'=>$r[11],'pob'=>$r[12],'occupation'=>$r[13],'income'=>$r[14],'incSrc'=>$r[15],'living'=>$r[16],'pension'=>$r[17],'status'=>$r[18],'illness'=>$r[19],'benefits'=>$r[20],'training'=>$r[21],'caregiver'=>$r[22],'scId'=>$r[23],'issued'=>$r[24]]),ENT_QUOTES);
?>
<tr class="data-row" onclick="selRow(this)"
    ondblclick="openView(<?=$d?>)"
    data-oscaid="<?=strtolower($r[0])?>"
    data-name="<?=strtolower($r[2])?>"
    data-sex="<?=$r[4]?>"
    data-civil="<?=$r[5]?>"
    data-barangay="<?=strtolower($brgy)?>"
    data-regdate="<?=strtolower($r[1])?>"
    title="Double-click to view full record">
  <td style="font-weight:700;color:#1d4ed8;font-size:12px;white-space:nowrap;"><?=$r[0]?></td>
  <td style="font-size:12px;color:#64748b;white-space:nowrap;"><?=$r[1]?></td>
  <td style="font-weight:600;"><?=$r[2]?></td>
  <td style="font-size:12px;white-space:nowrap;"><?=$r[3]?></td>
  <td style="font-size:12px;"><?=$r[4]?></td>
  <td style="font-size:12px;"><?=$r[5]?></td>
  <td style="font-size:12px;color:#475569;"><?=$r[6]?></td>
  <td style="font-size:12px;color:#64748b;white-space:nowrap;"><?=$r[7]?></td>
</tr>
<?php endforeach;?>
<tr id="noRecordsRow" style="display:none;background:#fff;">
  <td colspan="8" style="padding:48px 16px;text-align:center;">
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
<div class="hint-bar" id="hintBar"><i class="fas fa-mouse-pointer" style="margin-right:5px;"></i>Double-click any row to view the complete OSCA record</div>
</div>
</main>

<!-- VIEW MODAL -->
<div id="viewModal" class="modal-bg" onclick="if(event.target===this)this.classList.remove('open')">
<div class="modal-box" style="max-width:680px;margin-bottom:40px;">
  <div style="background:linear-gradient(135deg,#1e3a5f,#1d4ed8);padding:20px 24px;display:flex;justify-content:space-between;align-items:center;">
    <div style="display:flex;align-items:center;gap:16px;">
      <div style="width:56px;height:56px;background:rgba(255,255,255,.18);border-radius:50%;display:flex;align-items:center;justify-content:center;border:2px solid rgba(255,255,255,.3);">
        <i class="fas fa-user" style="font-size:22px;color:#fff;"></i></div>
      <div>
        <div style="font-size:10px;color:rgba(255,255,255,.6);font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px;">Senior Citizen — OSCA-CSWDO</div>
        <div style="font-size:18px;font-weight:800;color:#fff;line-height:1.2;" id="mName">—</div>
        <div style="font-size:12px;color:rgba(255,255,255,.7);margin-top:3px;" id="mOsca">—</div>
      </div>
    </div>
    <div style="text-align:right;">
      <div id="mStatusBadge" style="display:inline-block;padding:5px 13px;border-radius:99px;font-size:12px;font-weight:700;margin-bottom:6px;"></div>
      <div style="font-size:11px;color:rgba(255,255,255,.6);">SC ID: <span id="mScId">—</span></div>
      <div style="font-size:11px;color:rgba(255,255,255,.6);">Issued: <span id="mIssued">—</span></div>
    </div>
  </div>
  <div style="padding:24px;max-height:65vh;overflow-y:auto;">
    <div style="margin-bottom:18px;">
      <div class="sec-title" style="color:#1e40af;border-color:#dbeafe;"><i class="fas fa-id-card" style="color:#1d4ed8;"></i>Personal Information</div>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;border:1px solid #f1f5f9;border-radius:8px;overflow:hidden;">
        <?php foreach([['Full Name','mFullName','grid-column:span 3'],['Date of Birth','mDob',''],['Age','mAge',''],['Place of Birth','mPob',''],['Sex','mSex',''],['Civil Status','mCivil',''],['Religion','mReligion',''],['Nationality','mNationality',''],['Contact No.','mContact','']] as $f): ?>
        <div class="field-wrap" style="<?=$f[2]?>"><div class="field-lbl"><?=$f[0]?></div><div class="field-val" id="<?=$f[1]?>">—</div></div>
        <?php endforeach;?>
      </div>
    </div>
    <div style="margin-bottom:18px;">
      <div class="sec-title" style="color:#dc2626;border-color:#fecaca;"><i class="fas fa-map-marker-alt" style="color:#dc2626;"></i>Address</div>
      <div style="border:1px solid #f1f5f9;border-radius:8px;"><div class="field-wrap"><div class="field-lbl">Full Address</div><div class="field-val" id="mAddress">—</div></div></div>
    </div>
    <div style="margin-bottom:18px;">
      <div class="sec-title" style="color:#d97706;border-color:#fde68a;"><i class="fas fa-briefcase" style="color:#d97706;"></i>Socio-Economic Information</div>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;border:1px solid #f1f5f9;border-radius:8px;overflow:hidden;">
        <?php foreach([['Educational Attainment','mEdu',''],['Occupation','mOcc',''],['Annual Income','mInc',''],['Income Source','mIncSrc',''],['Living Arrangement','mLiving',''],['Receiving Pension','mPension','']] as $f): ?>
        <div class="field-wrap"><div class="field-lbl"><?=$f[0]?></div><div class="field-val" id="<?=$f[1]?>">—</div></div>
        <?php endforeach;?>
      </div>
    </div>
    <div style="margin-bottom:18px;">
      <div class="sec-title" style="color:#dc2626;border-color:#fecaca;"><i class="fas fa-heartbeat" style="color:#dc2626;"></i>Health Information</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;border:1px solid #f1f5f9;border-radius:8px;overflow:hidden;">
        <div class="field-wrap"><div class="field-lbl">Health Status</div><div class="field-val" id="mHealth">—</div></div>
        <div class="field-wrap"><div class="field-lbl">Existing Illness / Condition</div><div class="field-val" id="mIllness">—</div></div>
      </div>
    </div>
    <div style="margin-bottom:18px;">
      <div class="sec-title" style="color:#7c3aed;border-color:#e9d5ff;"><i class="fas fa-hand-holding-heart" style="color:#7c3aed;"></i>Benefits & Services</div>
      <div style="border:1px solid #f1f5f9;border-radius:8px;">
        <div class="field-wrap"><div class="field-lbl">Qualified / Availed Benefits</div><div class="field-val" id="mBenefits">—</div></div>
        <div class="field-wrap"><div class="field-lbl">Skills Training Attended</div><div class="field-val" id="mTraining">—</div></div>
        <div class="field-wrap"><div class="field-lbl">Caregiver / Emergency Contact</div><div class="field-val" id="mCaregiver">—</div></div>
      </div>
    </div>
    <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:11px 16px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:6px;">
      <div style="display:flex;align-items:center;gap:7px;"><i class="fas fa-landmark" style="color:#1d4ed8;font-size:13px;"></i>
      <span style="font-size:12px;font-weight:600;color:#1e40af;">OSCA-CSWDO — Pagadian City · Official Record</span></div>
      <div style="font-size:11px;color:#64748b;">Date Registered: <span id="mRegDate" style="font-weight:700;color:#0f172a;">—</span></div>
    </div>
  </div>
  <div style="padding:16px 24px;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;background:#f8fafc;">
    <button onclick="document.getElementById('viewModal').classList.remove('open')" class="btn btn-gray">Close</button>
  </div>
</div>
</div>

<script>
var _sel=null,_menuOpen=false,_activeFilter=null,_activeValue='';
var FILTER_LABELS={oscaid:'OSCA ID #',name:'Name',sex:'Sex',civil:'Civil Status',brgy:'Barangay',regdate:'Date Registered'};

function selRow(tr){if(_sel)_sel.classList.remove('sel');if(_sel===tr){_sel=null;return;}tr.classList.add('sel');_sel=tr;}

function openView(d){
  document.getElementById('mName').textContent=d.name;
  document.getElementById('mOsca').textContent='OSCA ID: '+d.osca;
  document.getElementById('mScId').textContent=d.scId;
  document.getElementById('mIssued').textContent=d.issued;
  var sc={'Active':'color:#166534;background:#dcfce7','Deceased':'color:#475569;background:#f1f5f9','Transferred':'color:#854d0e;background:#fef9c3'};
  var b=document.getElementById('mStatusBadge');b.textContent=d.status;b.style.cssText='display:inline-block;padding:5px 13px;border-radius:99px;font-size:12px;font-weight:700;'+(sc[d.status]||'color:#475569;background:#f1f5f9');
  document.getElementById('mFullName').textContent=d.name;
  document.getElementById('mDob').textContent=d.dob;
  document.getElementById('mAge').textContent=(d.age||'—')+' years old';
  document.getElementById('mPob').textContent=d.pob||'—';
  document.getElementById('mSex').textContent=d.sex;
  document.getElementById('mCivil').textContent=d.civil;
  document.getElementById('mReligion').textContent=d.religion||'—';
  document.getElementById('mNationality').textContent=d.nationality||'Filipino';
  document.getElementById('mContact').textContent=d.contact;
  document.getElementById('mAddress').textContent=d.address;
  document.getElementById('mEdu').textContent=d.education||'—';
  document.getElementById('mOcc').textContent=d.occupation||'—';
  document.getElementById('mInc').textContent=d.income||'—';
  document.getElementById('mIncSrc').textContent=d.incSrc||'—';
  document.getElementById('mLiving').textContent=d.living||'—';
  document.getElementById('mPension').textContent=d.pension||'—';
  document.getElementById('mHealth').textContent=d.status;
  document.getElementById('mIllness').textContent=d.illness||'None reported';
  document.getElementById('mBenefits').textContent=d.benefits||'—';
  document.getElementById('mTraining').textContent=d.training||'None';
  document.getElementById('mCaregiver').textContent=d.caregiver||'—';
  document.getElementById('mRegDate').textContent=d.regDate;
  document.getElementById('viewModal').classList.add('open');
  document.getElementById('viewModal').scrollTop=0;
}

/* ── All-btn dropdown logic ── */
function toggleMenu(e){
  e.stopPropagation();
  _menuOpen=!_menuOpen;
  document.getElementById('filterMenu').style.display=_menuOpen?'block':'none';
  document.getElementById('chevIcon').style.transform=_menuOpen?'rotate(180deg)':'';
}
document.addEventListener('click',function(e){
  var row=document.getElementById('filterRow');
  if(row&&!row.contains(e.target)){
    _menuOpen=false;
    document.getElementById('filterMenu').style.display='none';
    document.getElementById('chevIcon').style.transform='';
  }
});

function selectFilter(type){
  _activeFilter=type;_activeValue='';
  _menuOpen=false;
  document.getElementById('filterMenu').style.display='none';
  document.getElementById('chevIcon').style.transform='';
  document.querySelectorAll('.fmenu-item').forEach(function(el){el.classList.toggle('active',el.dataset.filter===type);});
  document.getElementById('allBtnLabel').textContent=FILTER_LABELS[type];
  var slot=document.getElementById('paramSlot');
  var IS = 'padding:8px 12px;border:2px solid #1d4ed8;border-radius:7px;font-size:14px;outline:none;background:#fff;color:#0f172a;min-width:200px;';
  var SS = IS+'cursor:pointer;';
  if(type==='sex'){
    slot.innerHTML='<select id="paramCtrl" style="'+SS+'" onchange="onParamChange(this.value)"><option value="">Select sex...</option><option>Male</option><option>Female</option></select>';
  }else if(type==='civil'){
    slot.innerHTML='<select id="paramCtrl" style="'+SS+'" onchange="onParamChange(this.value)"><option value="">Select civil status...</option><option>Single</option><option>Married</option><option>Widowed</option><option>Separated</option></select>';
  }else{
    var ph={oscaid:'e.g. OSCA-2025-1248',name:'Last name, First name...',brgy:'Barangay name...',regdate:'e.g. January 2025'};
    slot.innerHTML='<input id="paramCtrl" type="text" style="'+IS+'" placeholder="'+(ph[type]||'Search...')+'" oninput="onParamChange(this.value)">';
    setTimeout(function(){var i=document.getElementById('paramCtrl');if(i)i.focus();},40);
  }
  document.getElementById('clearBtn').style.display='inline-flex';
  ft();
}

function onParamChange(val){_activeValue=val;ft();}

function clearFilter(){
  _activeFilter=null;_activeValue='';
  document.getElementById('paramSlot').innerHTML='';
  document.getElementById('clearBtn').style.display='none';
  document.getElementById('allBtnLabel').textContent='All';
  document.querySelectorAll('.fmenu-item').forEach(function(el){el.classList.remove('active');});
  ft();
}

function ft(){
  var allRows=document.querySelectorAll('#tb tr.data-row');var v=0;
  allRows.forEach(function(r){
    var ok=true;
    if(_activeFilter&&_activeValue){
      var val=_activeValue.toLowerCase();
      if(_activeFilter==='oscaid')    ok=r.dataset.oscaid.includes(val);
      else if(_activeFilter==='name') ok=r.dataset.name.includes(val);
      else if(_activeFilter==='sex')  ok=r.dataset.sex===_activeValue;
      else if(_activeFilter==='civil')ok=r.dataset.civil===_activeValue;
      else if(_activeFilter==='brgy') ok=r.dataset.barangay.includes(val);
      else if(_activeFilter==='regdate') ok=r.dataset.regdate.includes(val);
    }
    r.style.display=ok?'':'none';if(ok)v++;
  });
  var nr=document.getElementById('noRecordsRow');
  var th=document.getElementById('th');var hb=document.getElementById('hintBar');
  var total=allRows.length;
  if(v===0&&_activeFilter&&_activeValue){
    if(nr)nr.style.display='';if(th)th.style.display='none';if(hb)hb.style.visibility='hidden';
    document.getElementById('rc').textContent='No records matching criteria';
  }else{
    if(nr)nr.style.display='none';if(th)th.style.display='';if(hb)hb.style.visibility='visible';
    document.getElementById('rc').textContent='Showing '+v+' of '+total+' record'+(total!==1?'s':'')+' — double-click to view';
  }
}
document.addEventListener('DOMContentLoaded',ft);
</script>
</body>
</html>
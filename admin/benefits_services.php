<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Benefits & Services | OSCA-CSWDO</title>
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* ── Filter dropdown ── */
.all-btn{display:flex;align-items:center;gap:6px;padding:8px 14px;border:2px solid #1d4ed8;border-radius:7px;background:#fff;font-size:15px;font-weight:700;cursor:pointer;color:#1d4ed8;white-space:nowrap;user-select:none;}
.all-btn:hover{background:#eff6ff;}
.filter-menu{position:absolute;top:44px;left:0;background:#fff;border:1px solid #e2e8f0;border-radius:9px;min-width:190px;z-index:300;overflow:hidden;box-shadow:0 6px 20px rgba(0,0,0,.12);}
.fmenu-item{padding:11px 16px;cursor:pointer;font-size:15px;color:#0f172a;display:flex;align-items:center;gap:10px;border-bottom:1px solid #f8fafc;}
.fmenu-item:last-child{border-bottom:none;}
.fmenu-item:hover{background:#f1f5f9;}
.fmenu-item.active{background:#eff6ff;color:#1d4ed8;font-weight:700;}
.param-ctrl{padding:8px 12px;border:2px solid #1d4ed8;border-radius:7px;font-size:15px;outline:none;background:#fff;color:#0f172a;min-width:200px;}
.param-ctrl:focus{box-shadow:0 0 0 3px rgba(29,78,216,.13);}
.clr-btn{padding:7px 13px;border:1px solid #e2e8f0;border-radius:7px;font-size:14px;cursor:pointer;background:#f8fafc;color:#475569;}
.clr-btn:hover{background:#f1f5f9;}

/* ── Cards ── */
.record-card{border-left:4px solid transparent;transition:background .12s;cursor:pointer;border-bottom:2px solid #e2e8f0;}
.record-card:last-child{border-bottom:none;}
.record-card:hover{background:#fafbfc;}
.record-card.sel{background:#eff6ff!important;border-left-color:#1d4ed8;}
.field-row{display:flex;align-items:flex-start;padding:5px 0;border-bottom:1px solid #f8fafc;font-size:15px;line-height:1.5;}
.field-row:last-child{border-bottom:none;}
.field-key{width:150px;flex-shrink:0;font-size:14px;font-weight:700;color:#475569;}
.field-data{flex:1;font-size:15px;font-weight:500;color:#0f172a;}

/* ── Modals ── */
.modal-bg{position:fixed;inset:0;z-index:500;background:rgba(15,23,42,.55);display:none;align-items:flex-start;justify-content:center;padding:40px 16px;overflow-y:auto;}
.modal-bg.open{display:flex;}
.modal-box{background:#fff;border-radius:16px;width:100%;overflow:hidden;box-shadow:0 32px 64px rgba(0,0,0,.22);}
.modal-hdr{padding:20px 28px;display:flex;align-items:center;justify-content:space-between;}
.modal-hdr h3{color:#fff;font-size:18px;font-weight:700;margin:0;}
.modal-body{padding:24px 28px;max-height:65vh;overflow-y:auto;}
.modal-foot{padding:14px 28px;border-top:1px solid #f1f5f9;background:#f8fafc;display:flex;justify-content:flex-end;gap:10px;}
.sec-title{font-size:12px;font-weight:800;letter-spacing:.09em;text-transform:uppercase;margin-bottom:12px;padding-bottom:7px;border-bottom:1px solid #e2e8f0;display:flex;align-items:center;gap:7px;}
.field-wrap{padding:11px 14px;border-bottom:1px solid #f8fafc;}
.field-lbl{font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.07em;margin-bottom:4px;}
.field-val{font-size:15px;font-weight:600;color:#0f172a;line-height:1.6;}
.badge{display:inline-block;padding:3px 11px;border-radius:99px;font-size:13px;font-weight:700;}
.btn{border:none;padding:10px 28px;border-radius:8px;font-size:15px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:7px;}
.btn-blue{background:#1d4ed8;color:#fff;}
.btn-gray{background:#6b7280;color:#fff;}
.alert-success{background:#dcfce7;border:1px solid #bbf7d0;color:#166534;padding:11px 15px;border-radius:7px;font-size:15px;}
</style>
</head>
<body>
<?php 
if(file_exists('layout/sidebar.php')) include 'layout/sidebar.php'; 
if(file_exists('layout/header.php'))  include 'layout/header.php'; 
?>
<main id="mainContent">

<div class="card" style="padding:0; margin-bottom:14px; overflow:hidden; background:white; border:1px solid #e2e8f0; border-radius:8px;">
  <div style="background:#f8fafc; padding:18px 24px; text-align:left;">
    <div style="font-size:22px; font-weight:800; color:#0f172a;">List of Benefits and Services</div>
    <div style="font-size:14px; color:#64748b; margin-top:2px;">OSCA-CSWDO · Pagadian City</div>
    <p style="font-size:13px; color:#94a3b8; margin-top:4px; font-style:italic;">Single-click to select · Double-click to view full details</p>
  </div>
</div>

<div id="saveMsg" style="display:none;margin-bottom:14px;"></div>

<div class="card" style="margin-bottom:14px; padding:10px 16px; background:white; border:1px solid #e2e8f0; border-radius:8px;">
  <div style="display:flex; align-items:center; gap:9px; flex-wrap:wrap; position:relative;" id="filterRow">
    <button class="all-btn" id="allBtn" onclick="toggleMenu(event)">
      <i class="fas fa-sliders-h" style="font-size:14px;"></i>
      <span id="allBtnLabel">All</span>
      <i class="fas fa-chevron-down" id="chevIcon" style="font-size:12px; transition:transform .18s;"></i>
    </button>
    <div class="filter-menu" id="filterMenu" style="display:none;">
      <div class="fmenu-item" data-filter="name"     onclick="selectFilter('name')"><i class="fas fa-tag" style="color:#1d4ed8;"></i> Name / Description</div>
      <div class="fmenu-item" data-filter="category" onclick="selectFilter('category')"><i class="fas fa-users" style="color:#1d4ed8;"></i> Category</div>
      <div class="fmenu-item" data-filter="type"     onclick="selectFilter('type')"><i class="fas fa-list" style="color:#1d4ed8;"></i> Type</div>
    </div>
    <div id="paramSlot"></div>
    <button class="clr-btn" id="clearBtn" onclick="clearFilter()" style="display:none;"><i class="fas fa-times"></i> Clear</button>
    <span id="rc" style="font-size:13px; color:#94a3b8; font-style:italic; margin-left:4px;"></span>
  </div>
</div>

<div class="card" style="padding:0; overflow:hidden; background:white; border:1px solid #e2e8f0; border-radius:8px;">
  <div id="recordList" style="overflow-y:auto; max-height:68vh;">
<?php
$rows=[
  ['1','20% Discount on Medicines','Senior Citizen','Benefit','20% off on all medicines at accredited pharmacies. Valid on prescription medicines for personal use only.','20% off on medicines','Valid OSCA Senior Citizen ID, Doctor\'s Prescription','Ongoing','RA 9994, Sec. 4(a)','All registered senior citizens with valid OSCA ID. No income requirement. For personal use only.','Present valid OSCA ID at any accredited pharmacy together with doctor\'s prescription. The 20% discount is automatically applied at the counter.','Active','All DTI-accredited pharmacies'],
  ['2','Monthly Pension — DSWD','Senior Citizen','Benefit','Monthly pension for indigent senior citizens aged 60 and above who are not receiving any pension from SSS, GSIS, or similar agencies.','P500.00 / month','PSA Birth Certificate, Barangay Certificate of Indigency, Valid Government ID, 2x2 Photo (2 copies), Certificate of No Pension','Monthly','RA 9994; DSWD MC No. 2012-03','Must be 60 years old and above, indigent, and not receiving any government pension.','File application at the CSWDO office. Social worker conducts home visit. Released quarterly through DSWD SocPen list.','Active','DSWD — Social Pension Program (SocPen)'],
  ['3','Free Medical Consultation','Both','Service','Free medical consultation at City Health Office satellite clinics. Covers general check-up, blood pressure monitoring, and primary health care.','Free of charge','Valid OSCA Senior Citizen ID or PWD ID','As Needed','RA 9994, Sec. 5(c); RA 7277, Sec. 10','All registered senior citizens and PWDs with valid ID.','Proceed to nearest CHO Satellite Clinic. Present valid ID. Available Monday to Friday, 8:00 AM to 5:00 PM.','Active','City Health Office (CHO) — Pagadian City'],
  ['4','Burial Assistance','Senior Citizen','Benefit','One-time burial assistance for the legal heirs of a deceased registered senior citizen in Pagadian City.','P3,000.00 (one-time)','Death Certificate (PSA), OSCA ID of deceased, Valid ID of claimant, Proof of relationship','One-time','RA 9994; OSCA-CSWDO Local Policy 2021','The deceased must be a registered senior citizen. Claim within 30 days from date of death.','File claim at the CSWDO office. Submit documents. Processed within 5 working days.','Active','OSCA-CSWDO — Pagadian City'],
  ['5','PWD Assistive Device Grant','PWD','Benefit','Provision of assistive devices (wheelchairs, crutches, prosthetics, hearing aids) to indigent PWDs.','Device provided (subject to availability)','Valid PWD ID, Medical Certificate, Physician\'s Prescription, Barangay Certificate of Indigency, 2x2 Photo','One-time','RA 7277, Sec. 13','Must be a registered PWD, indigent, and the device must match the disability.','File application at CSWDO. Social worker assesses. Device released upon availability.','Active','CSWDO Pagadian / DSWD Region IX'],
  ['6','Skills Training Program','Both','Service','Livelihood and vocational skills training in partnership with TESDA, DOLE, and DTI.','Free training (with TESDA certificate)','Valid OSCA or PWD ID, Barangay Certificate of Residency, Accomplished Registration Form','Quarterly','RA 9994, Sec. 5(g); RA 7277, Sec. 5','All registered SCs and PWDs physically capable of completing training.','Register at CSWDO during open enrollment. Selection based on capability and availability.','Active','CSWDO in coordination with TESDA Region IX / DOLE'],
  ['7','Priority Lane Access','Both','Service','Mandatory priority queuing in all government offices, hospitals, pharmacies, banks, and commercial establishments.','Service privilege (no monetary value)','Valid OSCA Senior Citizen ID or PWD ID','Ongoing','RA 9994, Sec. 4(i); RA 7277, Sec. 32; RA 10754','All senior citizens and PWDs with valid ID.','Present ID at establishment. Report violations to OSCA-CSWDO.','Active','All government and private establishments'],
  ['8','10% Discount on Public Transport','Both','Benefit','10% discount on regular fares in all PUVs including PUJ, trisikad, tricycle, and inter-city buses.','10% off on transport fares','Valid OSCA Senior Citizen ID or PWD ID','Ongoing','RA 9994, Sec. 4(d); RA 10754','All registered SCs and PWDs. Non-transferable.','Present ID to driver or conductor when boarding. Discount deducted from regular fare.','Active','All LTFRB-accredited PUV operators'],
  ['9','Free Annual Physical Exam','Senior Citizen','Service','Comprehensive annual physical exam including lab work-up, blood pressure monitoring, and ECG at SPMC.','Free of charge (annual)','Valid OSCA ID, OSCA Registration Form (accomplished)','Annual','RA 9994, Sec. 5(c)','All registered SCs with valid OSCA ID in Pagadian City. Limited slots per schedule.','Monitor OSCA-CSWDO announcements for schedule. Register to secure a slot.','Active','SPMC Pagadian / City Health Office'],
  ['10','PWD Quarterly Cash Assistance','PWD','Benefit','Quarterly cash assistance for indigent PWDs released every January, April, July, and October.','P1,000.00 / quarter (P4,000/year)','Valid PWD ID, Barangay Certificate of Indigency, Barangay Certificate of Residency, Certificate of No Income','Quarterly','RA 7277; CSWDO Local Appropriation','Must be registered PWD, indigent, not employed, and not receiving equivalent assistance elsewhere.','File at CSWDO. Social worker conducts means test. PWD must personally claim.','Active','CSWDO — Pagadian City'],
  ['11','Educational Assistance','PWD','Benefit','Annual educational assistance covering school supplies and partial tuition subsidy for PWD students.','Up to P3,500.00 / school year','Valid PWD ID, Certificate of Enrollment, School ID, Barangay Certificate of Indigency, Grades/Report Card','Annual','RA 7277, Sec. 8; Local Appropriation','Must be registered PWD, currently enrolled, and indigent.','File at CSWDO at the start of each school year (June–August). Submit enrollment documents.','Active','CSWDO — Pagadian City'],
  ['12','Grocery Subsidy Pack','Senior Citizen','Benefit','Monthly grocery subsidy pack (rice, canned goods, cooking oil, condiments) for indigent senior citizens.','P600.00 worth of goods / month','Valid OSCA ID, Barangay Certificate of Indigency, Accomplished Application Form, 2x2 Photo','Monthly','RA 9994; CSWDO Local Appropriation','Must be registered SC, indigent, and not regularly receiving food assistance from other programs.','File at CSWDO. Distribution at CSWDO or designated barangay hall. Personal claim required.','Active','CSWDO — Pagadian City'],
];
foreach($rows as $r):
  $catBadge=$r[2]==='Senior Citizen'?'background:#dbeafe;color:#1e40af':($r[2]==='PWD'?'background:#dcfce7;color:#166534':'background:#fef9c3;color:#854d0e');
  $typBadge=$r[3]==='Benefit'?'background:#ede9fe;color:#6d28d9':'background:#ecfeff;color:#0e7490';
  $borderColor=$r[2]==='Senior Citizen'?'#1d4ed8':($r[2]==='PWD'?'#16a34a':'#d97706');
  $d=htmlspecialchars(json_encode([
    'num'=>$r[0],'name'=>$r[1],'category'=>$r[2],'type'=>$r[3],'description'=>$r[4],
    'value'=>$r[5],'requirements'=>$r[6],'frequency'=>$r[7],'legal'=>$r[8],
    'eligibility'=>$r[9],'howto'=>$r[10],'status'=>$r[11],'agency'=>$r[12]
  ]),ENT_QUOTES);
?>
<div class="record-card"
     onclick="selCard(this)"
     ondblclick="openView(JSON.parse(this.dataset.record))"
     data-record="<?=$d?>"
     data-search="<?=strtolower($r[1].' '.$r[4])?>"
     data-category="<?=$r[2]?>"
     data-type="<?=$r[3]?>"
     style="padding:14px 20px; border-left:4px solid <?=$borderColor?>;">
  <div style="display:flex; align-items:center; gap:10px; margin-bottom:6px;">
    <span style="font-size:14px; font-weight:800; color:#94a3b8; min-width:28px;">#<?=$r[0]?></span>
    <span class="badge" style="<?=$catBadge?>"><?=$r[2]?></span>
    <span class="badge" style="<?=$typBadge?>"><?=$r[3]?></span>
    <span style="font-size:13px; color:#64748b; margin-left:auto;">Frequency: <?=$r[7]?></span>
  </div>
  <div style="padding-left:38px;">
    <div class="field-row"><span class="field-key">Name:</span><span class="field-data" style="font-weight:700; font-size:17px; color:#1d4ed8;"><?=$r[1]?></span></div>
    <div class="field-row"><span class="field-key">Category:</span><span class="field-data"><?=$r[2]?></span></div>
    <div class="field-row"><span class="field-key">Type:</span><span class="field-data"><?=$r[3]?></span></div>
    <div class="field-row"><span class="field-key">Description:</span><span class="field-data" style="color:#374151;"><?=$r[4]?></span></div>
    <div class="field-row"><span class="field-key">Amount:</span><span class="field-data" style="font-weight:700; color:#1d4ed8;"><?=$r[5]?></span></div>
    <div class="field-row"><span class="field-key">Requirements:</span><span class="field-data" style="color:#475569;"><?=$r[6]?></span></div>
  </div>
</div>
<?php endforeach; ?>
    <div id="emptyState" style="display:none; padding:40px; text-align:center; color:#94a3b8;">
      <i class="fas fa-clipboard-list" style="font-size:40px; display:block; margin-bottom:14px; color:#e2e8f0;"></i>
      <div style="font-size:15px; font-weight:600; color:#64748b;">No records match your filter</div>
    </div>
  </div>
  <div style="border-top:2px solid #e2e8f0; padding:14px 24px; display:flex; justify-content:center; background:#f8fafc;">
    <button onclick="openAdd()" class="btn btn-blue" style="padding:10px 40px; font-size:15px;"><i class="fas fa-plus"></i> ADD</button>
  </div>
</div>
</main>

<div id="viewModal" class="modal-bg">
<div class="modal-box" style="max-width:660px; margin-bottom:40px;">
  <div class="modal-hdr" id="vHdr" style="background:linear-gradient(135deg,#1e3a5f,#1d4ed8);">
    <div style="display:flex; align-items:center; gap:16px;">
      <div style="width:52px; height:52px; background:rgba(255,255,255,.18); border-radius:12px; display:flex; align-items:center; justify-content:center; border:2px solid rgba(255,255,255,.3);">
        <i id="vIcon" class="fas fa-hand-holding-heart" style="font-size:22px; color:#fff;"></i>
      </div>
      <div>
        <div id="vSubtitle" style="font-size:12px; color:rgba(255,255,255,.6); font-weight:700; text-transform:uppercase; letter-spacing:.08em; margin-bottom:4px;"></div>
        <div id="vName" style="font-size:20px; font-weight:800; color:#fff; line-height:1.2;"></div>
        <div id="vLegal" style="font-size:13px; color:rgba(255,255,255,.7); margin-top:3px;"></div>
      </div>
    </div>
    <div style="text-align:right;">
      <button onclick="closeView()" style="background:none; border:none; color:#fff; cursor:pointer; font-size:26px;">&times;</button>
    </div>
  </div>
  <div class="modal-body">
    <div style="margin-bottom:14px;">
      <div class="sec-title" style="color:#374151;"><i class="fas fa-info-circle" style="color:#1d4ed8;"></i>Overview</div>
      <div style="display:grid; grid-template-columns:1fr 1fr 1fr; border:1px solid #f1f5f9; border-radius:8px; overflow:hidden;">
        <div class="field-wrap"><div class="field-lbl">Category</div><div class="field-val" id="vCat"></div></div>
        <div class="field-wrap"><div class="field-lbl">Type</div><div class="field-val" id="vType"></div></div>
        <div class="field-wrap"><div class="field-lbl">Status</div><div class="field-val" id="vStatus"></div></div>
        <div class="field-wrap"><div class="field-lbl">Amount / Value</div><div class="field-val" id="vVal"></div></div>
        <div class="field-wrap"><div class="field-lbl">Frequency</div><div class="field-val" id="vFreq"></div></div>
        <div class="field-wrap"><div class="field-lbl">Implementing Agency</div><div class="field-val" id="vAgency"></div></div>
        <div class="field-wrap" style="grid-column:span 3"><div class="field-lbl">Full Description</div><div class="field-val" id="vDesc"></div></div>
      </div>
    </div>
    <div style="margin-bottom:14px;">
      <div class="sec-title" style="color:#166534;"><i class="fas fa-user-check" style="color:#16a34a;"></i>Eligibility Requirements</div>
      <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:8px; padding:12px 14px;"><div class="field-val" id="vElig"></div></div>
    </div>
    <div style="margin-bottom:14px;">
      <div class="sec-title" style="color:#92400e;"><i class="fas fa-list-ol" style="color:#d97706;"></i>How to Avail</div>
      <div style="background:#fefce8; border:1px solid #fde68a; border-radius:8px; padding:12px 14px;"><div class="field-val" id="vHow"></div></div>
    </div>
    <div style="margin-bottom:14px;">
      <div class="sec-title" style="color:#5b21b6;"><i class="fas fa-file-alt" style="color:#7c3aed;"></i>Requirements</div>
      <div style="background:#faf5ff; border:1px solid #e9d5ff; border-radius:8px; padding:10px 14px;" id="vReqList"></div>
    </div>
  </div>
  <div class="modal-foot"><button onclick="closeView()" class="btn btn-gray">Close</button></div>
</div>
</div>

<div id="addModal" class="modal-bg">
<div class="modal-box" style="max-width:600px; margin-bottom:40px;">
  <div class="modal-hdr" style="background:#1e3a5f;">
    <h3><i class="fas fa-plus" style="margin-right:8px;"></i>Add Benefit / Service</h3>
    <button onclick="document.getElementById('addModal').classList.remove('open')" style="background:none; border:none; color:#fff; cursor:pointer; font-size:26px;">&times;</button>
  </div>
  <div class="modal-body">
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
      <div style="grid-column:span 2"><label class="field-lbl">Name <span style="color:#dc2626;">*</span></label><input id="fName" style="width:100%; padding:9px 12px; border:1px solid #d1d5db; border-radius:6px; font-size:15px; outline:none;" placeholder="Benefit or service name"></div>
      <div><label class="field-lbl">Category</label><select id="fCat" style="width:100%; padding:9px 12px; border:1px solid #d1d5db; border-radius:6px; font-size:15px; background:white;"><option value="">Select...</option><option>Senior Citizen</option><option>PWD</option><option>Both</option></select></div>
      <div><label class="field-lbl">Type</label><select id="fTyp" style="width:100%; padding:9px 12px; border:1px solid #d1d5db; border-radius:6px; font-size:15px; background:white;"><option value="">Select...</option><option>Benefit</option><option>Service</option></select></div>
      <div style="grid-column:span 2"><label class="field-lbl">Description</label><textarea id="fDesc" rows="2" style="width:100%; padding:9px 12px; border:1px solid #d1d5db; border-radius:6px; font-size:15px; resize:vertical;" placeholder="Describe the benefit or service..."></textarea></div>
      <div><label class="field-lbl">Amount / Value</label><input id="fVal" style="width:100%; padding:9px 12px; border:1px solid #d1d5db; border-radius:6px; font-size:15px; outline:none;" placeholder="e.g. P500.00/month"></div>
      <div><label class="field-lbl">Frequency</label><select id="fFreq" style="width:100%; padding:9px 12px; border:1px solid #d1d5db; border-radius:6px; font-size:15px; background:white;"><option>Ongoing</option><option>Monthly</option><option>Quarterly</option><option>Annual</option><option>One-time</option><option>As Needed</option></select></div>
      <div style="grid-column:span 2"><label class="field-lbl">Requirements (one per line)</label><textarea id="fReqs" rows="3" style="width:100%; padding:9px 12px; border:1px solid #d1d5db; border-radius:6px; font-size:15px; resize:vertical;" placeholder="Valid OSCA ID&#10;Doctor's Prescription"></textarea></div>
    </div>
  </div>
  <div class="modal-foot" style="justify-content:center; gap:14px;">
    <button onclick="saveBS()" class="btn btn-blue" style="padding:10px 40px;"><i class="fas fa-save"></i> ADD</button>
    <button onclick="document.getElementById('addModal').classList.remove('open')" class="btn btn-gray" style="padding:10px 40px;">EXIT</button>
  </div>
</div>
</div>

<script>
var _sel=null, _menuOpen=false, _activeFilter=null, _activeValue='';

function selCard(el){if(_sel)_sel.classList.remove('sel');if(_sel===el){_sel=null;return;}el.classList.add('sel');_sel=el;}
function clearSel(){if(_sel)_sel.classList.remove('sel');_sel=null;}

function toggleMenu(e){
  e.stopPropagation();
  _menuOpen=!_menuOpen;
  document.getElementById('filterMenu').style.display=_menuOpen?'block':'none';
  document.getElementById('chevIcon').style.transform=_menuOpen?'rotate(180deg)':'';
}
document.addEventListener('click',function(e){
  var row=document.getElementById('filterRow');
  if(row&&!row.contains(e.target)){_menuOpen=false;document.getElementById('filterMenu').style.display='none';document.getElementById('chevIcon').style.transform='';}
});

function selectFilter(type){
  _activeFilter=type;_activeValue='';_menuOpen=false;
  document.getElementById('filterMenu').style.display='none';
  document.getElementById('chevIcon').style.transform='';
  document.querySelectorAll('.fmenu-item').forEach(function(el){el.classList.toggle('active',el.dataset.filter===type);});
  document.getElementById('allBtnLabel').textContent={name:'Name / Description',category:'Category',type:'Type'}[type];
  var slot=document.getElementById('paramSlot');
  var IS='padding:8px 12px;border:2px solid #1d4ed8;border-radius:7px;font-size:15px;outline:none;background:#fff;color:#0f172a;min-width:200px;'; var SS=IS+'cursor:pointer;';
  if(type==='category'){
    slot.innerHTML='<select id="paramCtrl" style="'+SS+'" onchange="onParamChange(this.value)"><option value="">Select category...</option><option>Senior Citizen</option><option>PWD</option><option>Both</option></select>';
  }else if(type==='type'){
    slot.innerHTML='<select id="paramCtrl" style="'+SS+'" onchange="onParamChange(this.value)"><option value="">Select type...</option><option>Benefit</option><option>Service</option></select>';
  }else{
    slot.innerHTML='<input id="paramCtrl" type="text" style="'+IS+'" placeholder="Search name or description..." oninput="onParamChange(this.value)">';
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
  var cards=document.querySelectorAll('.record-card');var visible=0;
  cards.forEach(function(c){
    var ok=true;
    if(_activeFilter&&_activeValue){
      if(_activeFilter==='name')          ok=c.dataset.search.includes(_activeValue.toLowerCase());
      else if(_activeFilter==='category') ok=c.dataset.category===_activeValue;
      else if(_activeFilter==='type')     ok=c.dataset.type===_activeValue;
    }
    c.style.display=ok?'':'none';if(ok)visible++;
  });
  var total=document.querySelectorAll('.record-card').length;
  document.getElementById('emptyState').style.display=visible===0?'block':'none';
  document.getElementById('rc').textContent=visible+' of '+total+' record'+(total!==1?'s':'')+' — double-click to view';
}

function openView(d){
  var grads={'Senior Citizen':'linear-gradient(135deg,#1e3a5f,#1d4ed8)','PWD':'linear-gradient(135deg,#14532d,#16a34a)','Both':'linear-gradient(135deg,#7c2d12,#d97706)'};
  document.getElementById('vHdr').style.background=grads[d.category]||grads['Both'];
  document.getElementById('vIcon').className='fas '+(d.type==='Benefit'?'fa-hand-holding-heart':'fa-concierge-bell');
  document.getElementById('vSubtitle').textContent=d.category+' — '+d.type;
  document.getElementById('vName').textContent=d.name;
  document.getElementById('vLegal').textContent='Legal Basis: '+d.legal;
  document.getElementById('vCat').textContent=d.category;
  document.getElementById('vType').textContent=d.type;
  document.getElementById('vStatus').textContent=d.status;
  document.getElementById('vVal').textContent=d.value;
  document.getElementById('vFreq').textContent=d.frequency;
  document.getElementById('vAgency').textContent=d.agency;
  document.getElementById('vDesc').textContent=d.description;
  document.getElementById('vElig').textContent=d.eligibility;
  document.getElementById('vHow').textContent=d.howto;
  var reqs=d.requirements ? d.requirements.split(',') : [];
  var html='';
  reqs.forEach(function(r){if(r.trim()) html+='<div style="display:flex;align-items:flex-start;gap:8px;padding:6px 0;border-bottom:1px solid #f3e8ff;"><i class="fas fa-check-circle" style="color:#7c3aed;margin-top:2px;flex-shrink:0;font-size:13px;"></i><span style="font-size:15px;font-weight:600;color:#0f172a;">'+r.trim()+'</span></div>';});
  document.getElementById('vReqList').innerHTML=html;
  document.getElementById('viewModal').classList.add('open');
}
function closeView(){document.getElementById('viewModal').classList.remove('open');}

function openAdd(){
  ['fName','fDesc','fVal','fReqs'].forEach(function(id){
    document.getElementById(id).value='';
  }); 
  document.getElementById('fCat').selectedIndex=0;
  document.getElementById('fTyp').selectedIndex=0;
  document.getElementById('fFreq').selectedIndex=0;
  document.getElementById('addModal').classList.add('open');
}
function saveBS(){
  var name = document.getElementById('fName').value.trim();
  if(!name){alert('Name is required.');return;}
  
  var cat = document.getElementById('fCat').value || 'Both';
  var typ = document.getElementById('fTyp').value || 'Benefit';
  var desc = document.getElementById('fDesc').value.trim();
  var val = document.getElementById('fVal').value.trim() || 'Free of charge';
  var freq = document.getElementById('fFreq').value;
  var reqsLines = document.getElementById('fReqs').value.split('\n').map(r => r.trim()).filter(r => r);
  var reqsComma = reqsLines.join(', ') || 'None';

  var totalCards = document.querySelectorAll('.record-card').length;
  var nextId = totalCards + 1;

  var catBadge = cat==='Senior Citizen'?'background:#dbeafe;color:#1e40af':(cat==='PWD'?'background:#dcfce7;color:#166534':'background:#fef9c3;color:#854d0e');
  var typBadge = typ==='Benefit'?'background:#ede9fe;color:#6d28d9':'background:#ecfeff;color:#0e7490';
  var borderColor = cat==='Senior Citizen'?'#1d4ed8':(cat==='PWD'?'#16a34a':'#d97706');

  var recordObj = {
    'num': String(nextId), 'name': name, 'category': cat, 'type': typ, 'description': desc,
    'value': val, 'requirements': reqsComma, 'frequency': freq, 'legal': 'Local Directive / Appropriation',
    'eligibility': 'Registered occupants matching category specifications.', 'howto': 'File application at CSWDO Office.', 'status': 'Active', 'agency': 'OSCA-CSWDO — Pagadian City'
  };

  var newCard = document.createElement('div');
  newCard.className = 'record-card';
  newCard.setAttribute('onclick', 'selCard(this)');
  newCard.setAttribute('ondblclick', 'openView(JSON.parse(this.dataset.record))');
  newCard.setAttribute('data-record', JSON.stringify(recordObj));
  newCard.setAttribute('data-search', (name + ' ' + desc).toLowerCase());
  newCard.setAttribute('data-category', cat);
  newCard.setAttribute('data-type', typ);
  newCard.style.cssText = 'padding:14px 20px; border-left:4px solid ' + borderColor + ';';

  newCard.innerHTML = 
    '<div style="display:flex; align-items:center; gap:10px; margin-bottom:6px;">' +
    '  <span style="font-size:14px; font-weight:800; color:#94a3b8; min-width:28px;">#' + nextId + '</span>' +
    '  <span class="badge" style="' + catBadge + '">' + cat + '</span>' +
    '  <span class="badge" style="' + typBadge + '">' + typ + '</span>' +
    '  <span style="font-size:13px; color:#64748b; margin-left:auto;">Frequency: ' + freq + '</span>' +
    '</div>' +
    '<div style="padding-left:38px;">' +
    '  <div class="field-row"><span class="field-key">Name:</span><span class="field-data" style="font-weight:700; font-size:17px; color:#1d4ed8;">' + name + '</span></div>' +
    '  <div class="field-row"><span class="field-key">Category:</span><span class="field-data">' + cat + '</span></div>' +
    '  <div class="field-row"><span class="field-key">Type:</span><span class="field-data">' + typ + '</span></div>' +
    '  <div class="field-row"><span class="field-key">Description:</span><span class="field-data" style="color:#374151;">' + desc + '</span></div>' +
    '  <div class="field-row"><span class="field-key">Amount:</span><span class="field-data" style="font-weight:700; color:#1d4ed8;">' + val + '</span></div>' +
    '  <div class="field-row"><span class="field-key">Requirements:</span><span class="field-data" style="color:#475569;">' + reqsComma + '</span></div>' +
    '</div>';

  var container = document.getElementById('recordList');
  var emptyState = document.getElementById('emptyState');
  container.insertBefore(newCard, emptyState);

  document.getElementById('addModal').classList.remove('open');
  var m=document.getElementById('saveMsg');
  m.className='alert-success';
  m.textContent='✓ Benefit / Service saved successfully.';
  m.style.display='block';
  setTimeout(function(){m.style.display='none';},4000);
  ft();
}

document.addEventListener('DOMContentLoaded',ft);
</script>
</body>
</html>
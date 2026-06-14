<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">
<title>Assistance &amp; Benefits | OSCA-CSWDO</title>
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<script>localStorage.setItem('osca_assistance_records',JSON.stringify([{recNo:1,date:'2025-01-08',name:'Bantilan, Rosa Lumba',type:'Senior Citizen',idNo:'OSCA-2025-1230',dob:'May 4, 1950',address:'Purok 1, San Jose, Pagadian City',benefit:'Monthly Pension - DSWD',amount:'500.00',mode:'Cash',status:'Paid',encodedBy:'SW: C. Navarro',remarks:'Q1 2025 regular release'},{recNo:2,date:'2025-01-10',name:'Cruz, Marilou Bautista',type:'PWD',idNo:'PWD-2025-0374',dob:'March 8, 1991',address:'Purok 2, Balangasan, Pagadian City',benefit:'PWD Assistive Device Grant',amount:'3500.00',mode:'Non-Cash',status:'Released',encodedBy:'SW: C. Navarro',remarks:'Wheelchair released'},{recNo:3,date:'2025-01-12',name:'Gabato, Lydia Palermo',type:'Senior Citizen',idNo:'OSCA-2025-1200',dob:'April 2, 1943',address:'Block 2, Lot 7, Taguiti, Pagadian City',benefit:'Burial Assistance',amount:'3000.00',mode:'Cash',status:'Claimed',encodedBy:'SW: C. Navarro',remarks:'Claimed by daughter'},{recNo:4,date:'2025-01-15',name:'Fernandez, Ramon Castillo Jr.',type:'PWD',idNo:'PWD-2025-0373',dob:'July 14, 1980',address:'Purok 4, Sta. Maria, Pagadian City',benefit:'PWD Quarterly Cash Assistance',amount:'1000.00',mode:'Cash',status:'Paid',encodedBy:'SW: C. Navarro',remarks:'Q1 2025 disbursement'},{recNo:5,date:'2025-01-18',name:'Vidal, Carmelita Aguilar',type:'Senior Citizen',idNo:'OSCA-2025-1248',dob:'March 12, 1957',address:'Purok 3, Buenavista, Pagadian City',benefit:'Grocery Subsidy Pack',amount:'600.00',mode:'Non-Cash',status:'Released',encodedBy:'SW: C. Navarro',remarks:'January grocery pack'},{recNo:6,date:'2025-01-20',name:'Solis, Domingo Tejano',type:'Senior Citizen',idNo:'OSCA-2024-1150',dob:'July 11, 1948',address:'Purok 3, Lumbia, Pagadian City',benefit:'Free Medical Consultation',amount:'0.00',mode:'Non-Cash',status:'Claimed',encodedBy:'SW: C. Navarro',remarks:'City Health Office'},{recNo:7,date:'2025-01-22',name:'Abad, Grace Tumaob',type:'PWD',idNo:'PWD-2025-0372',dob:'February 22, 1997',address:'Block 3, Lot 9, Tiguma, Pagadian City',benefit:'Educational Assistance',amount:'2500.00',mode:'Cash',status:'Released',encodedBy:'SW: C. Navarro',remarks:'School year 2024-2025'},{recNo:8,date:'2025-01-25',name:'Quimno, Ernesto Villanueva',type:'Senior Citizen',idNo:'OSCA-2025-1215',dob:'September 18, 1957',address:'Purok 5, Dumagoc, Pagadian City',benefit:'20% Discount on Medicines',amount:'120.00',mode:'Non-Cash',status:'Paid',encodedBy:'SW: C. Navarro',remarks:'Medicine voucher'},{recNo:9,date:'2025-01-28',name:'Santos, Florencia Villanueva',type:'PWD',idNo:'PWD-2025-0360',dob:'September 5, 1984',address:'Purok 1, San Jose, Pagadian City',benefit:'Skills Training Program',amount:'0.00',mode:'Non-Cash',status:'Released',encodedBy:'SW: C. Navarro',remarks:'TESDA dressmaking course'},{recNo:10,date:'2025-02-01',name:'Lim, Adoracion Torres',type:'Senior Citizen',idNo:'OSCA-2025-1246',dob:'August 20, 1960',address:'Block 5, Lot 3, Tiguma, Pagadian City',benefit:'Monthly Pension - DSWD',amount:'500.00',mode:'Cash',status:'Paid',encodedBy:'SW: C. Navarro',remarks:'February pension'}]));</script>
<script src="https://cdn.tailwindcss.com"></script>
<style>
.all-btn{display:flex;align-items:center;gap:6px;padding:8px 14px;border:2px solid #1d4ed8;border-radius:7px;background:#fff;font-size:14px;font-weight:700;cursor:pointer;color:#1d4ed8;white-space:nowrap;}
.all-btn:hover{background:#eff6ff;}
.filter-menu{position:absolute;top:44px;left:0;background:#fff;border:1px solid #e2e8f0;border-radius:9px;min-width:200px;z-index:300;overflow:hidden;box-shadow:0 6px 20px rgba(0,0,0,.12);}
.fmenu-item{padding:11px 16px;cursor:pointer;font-size:14px;color:#0f172a;display:flex;align-items:center;gap:10px;border-bottom:1px solid #f8fafc;}
.fmenu-item:last-child{border-bottom:none;}
.fmenu-item:hover{background:#f1f5f9;}
.fmenu-item.active{background:#eff6ff;color:#1d4ed8;font-weight:700;}
.param-ctrl{padding:8px 12px;border:2px solid #1d4ed8;border-radius:7px;font-size:14px;outline:none;background:#fff;color:#0f172a;min-width:190px;}
.param-ctrl:focus{box-shadow:0 0 0 3px rgba(29,78,216,.13);}
.clr-btn{padding:7px 13px;border:1px solid #e2e8f0;border-radius:7px;font-size:13px;cursor:pointer;background:#f8fafc;color:#475569;}
.clr-btn:hover{background:#f1f5f9;}
.tbl{width:100%;border-collapse:collapse;font-size:13px;line-height:1.3;}
.tbl th{background:#f8fafc;text-align:left;padding:4px 10px;font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#64748b;border-bottom:2px solid #e2e8f0;border-right:1px solid #e2e8f0;white-space:nowrap;}
.tbl th:last-child{border-right:none;}
.tbl td{padding:4px 10px;border-bottom:1px solid #e2e8f0;border-right:1px solid #f1f5f9;color:#1e293b;vertical-align:middle;line-height:1.3;}
.tbl td:last-child{border-right:none;}
.tbl tbody tr{cursor:pointer;}
.tbl tbody tr:hover td{background:#fafbfc;}
.tbl tbody tr.sel td{background:#eff6ff!important;box-shadow:inset 4px 0 0 #1d4ed8;}
.card{background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:20px;}
.page-title{font-size:22px;font-weight:700;color:#0f172a;}
.page-sub{font-size:14px;color:#64748b;}
.page-header{margin-bottom:20px;display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:12px;}
</style>
</head><body>
<?php include 'layout/sidebar.php'; include 'layout/header.php'; ?>
<main id="mainContent">
<div class="page-header">
  <div><h1 class="page-title">List of Assistance &amp; Benefits</h1>
  <p class="page-sub">Records of assistance and benefits — single-click to select, double-click to view</p></div>
</div>
<div id="saveMsg" style="display:none;margin-bottom:14px;padding:11px 15px;border-radius:7px;font-size:14px;"></div>
<!-- Filter -->
<div class="card" style="margin-bottom:16px;padding:13px 18px;">
  <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;position:relative;" id="filterRow">
    <button class="all-btn" id="allBtn" onclick="toggleMenu(event)"><i class="fas fa-sliders-h"></i><span id="allBtnLabel">All</span><i class="fas fa-chevron-down" id="chevIcon" style="font-size:12px;transition:transform .18s;"></i></button>
    <div class="filter-menu" id="filterMenu" style="display:none;">
      <div class="fmenu-item" data-filter="daterange" onclick="selectFilter('daterange')"><i class="fas fa-calendar-alt" style="color:#1d4ed8;"></i> Date Range</div>
      <div class="fmenu-item" data-filter="name" onclick="selectFilter('name')"><i class="fas fa-user" style="color:#1d4ed8;"></i> Name</div>
      <div class="fmenu-item" data-filter="type" onclick="selectFilter('type')"><i class="fas fa-tag" style="color:#1d4ed8;"></i> Type</div>
      <div class="fmenu-item" data-filter="brgy" onclick="selectFilter('brgy')"><i class="fas fa-map-marker-alt" style="color:#1d4ed8;"></i> Barangay</div>
      <div class="fmenu-item" data-filter="mode" onclick="selectFilter('mode')"><i class="fas fa-exchange-alt" style="color:#1d4ed8;"></i> Mode</div>
      <div class="fmenu-item" data-filter="status" onclick="selectFilter('status')"><i class="fas fa-info-circle" style="color:#1d4ed8;"></i> Status</div>
    </div>
    <div id="paramSlot"></div>
    <button class="clr-btn" id="clearBtn" onclick="clearFilter()" style="display:none;"><i class="fas fa-times"></i> Clear</button>
    <span id="rc" style="font-size:13px;color:#94a3b8;font-style:italic;margin-left:6px;"></span>
  </div>
</div>
<!-- Table -->
<div class="card" style="padding:0;overflow:hidden;">
<div style="overflow-x:auto;"><table class="tbl">
<thead><tr><th style="width:44px;">#</th><th>Date</th><th>Name of Beneficiary</th><th>Type</th><th>ID No.</th><th>Date of Birth</th><th>Address</th><th>Type of Assistance / Benefit</th><th>Amount</th><th>Mode</th><th>Status</th></tr></thead>
<tbody id="tBody"></tbody>
</table>
<div id="emptyState" style="display:none;padding:60px;text-align:center;">
  <i class="fas fa-hand-holding-heart" style="font-size:40px;display:block;margin-bottom:14px;color:#e2e8f0;"></i>
  <div style="font-size:15px;font-weight:600;color:#64748b;">No records found</div>
  <div style="font-size:13px;color:#94a3b8;margin-top:4px;">Adjust your filter or add a new record</div>
</div>
</div>
<div style="padding:18px 20px;border-top:1px solid #f1f5f9;display:flex;justify-content:center;gap:12px;flex-wrap:wrap;">
  <span style="font-size:13px;color:#94a3b8;font-style:italic;"><i class="fas fa-mouse-pointer" style="margin-right:5px;"></i>Double-click any row to view full details</span>
</div>
</div>
</main>
<!-- VIEW MODAL -->
<div id="viewModal" style="position:fixed;inset:0;z-index:500;background:rgba(15,23,42,.55);display:none;align-items:flex-start;justify-content:center;padding:40px 16px;overflow-y:auto;">
<div style="background:#fff;border-radius:16px;width:100%;max-width:660px;overflow:hidden;box-shadow:0 32px 64px rgba(0,0,0,.22);margin-bottom:40px;">
  <div style="background:linear-gradient(135deg,#1e3a5f,#1d4ed8);padding:22px 28px;display:flex;align-items:center;justify-content:space-between;">
    <div style="display:flex;align-items:center;gap:14px;">
      <div style="width:52px;height:52px;background:rgba(255,255,255,.18);border-radius:50%;display:flex;align-items:center;justify-content:center;border:2px solid rgba(255,255,255,.3);flex-shrink:0;"><i class="fas fa-hand-holding-heart" style="font-size:20px;color:#fff;"></i></div>
      <div>
        <div style="font-size:11px;color:rgba(255,255,255,.6);font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px;">Assistance Record — OSCA-CSWDO</div>
        <div style="font-size:17px;font-weight:800;color:#fff;" id="vName">—</div>
        <div style="font-size:12px;color:rgba(255,255,255,.7);margin-top:3px;" id="vRecNo">—</div>
      </div>
    </div>
    <div style="text-align:right;">
      <div id="vStatusBadge" style="display:inline-block;padding:5px 13px;border-radius:99px;font-size:12px;font-weight:700;margin-bottom:6px;"></div>
      <br><button onclick="document.getElementById('viewModal').style.display='none'" style="background:rgba(255,255,255,.15);border:none;color:#fff;width:32px;height:32px;border-radius:50%;cursor:pointer;font-size:19px;">×</button>
    </div>
  </div>
  <div style="padding:24px 28px;max-height:65vh;overflow-y:auto;">
    <div style="margin-bottom:16px;">
      <div style="font-size:11px;font-weight:800;letter-spacing:.09em;text-transform:uppercase;color:#1e40af;margin-bottom:10px;padding-bottom:6px;border-bottom:1px solid #dbeafe;display:flex;align-items:center;gap:7px;"><i class="fas fa-user" style="color:#1d4ed8;"></i>Beneficiary Information</div>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;border:1px solid #f1f5f9;border-radius:8px;overflow:hidden;">
        <div style="grid-column:span 3;padding:11px 14px;border-bottom:1px solid #f8fafc;background:#fafbfc;"><div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;margin-bottom:3px;">Full Name</div><div style="font-size:14px;font-weight:600;color:#0f172a;" id="vFullName">—</div></div>
        <div style="padding:11px 14px;border-bottom:1px solid #f8fafc;"><div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;margin-bottom:3px;">Type</div><div style="font-size:14px;font-weight:600;color:#0f172a;" id="vType">—</div></div>
        <div style="padding:11px 14px;border-bottom:1px solid #f8fafc;background:#fafbfc;"><div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;margin-bottom:3px;">ID No.</div><div style="font-size:14px;font-weight:600;color:#0f172a;" id="vIdNo">—</div></div>
        <div style="padding:11px 14px;border-bottom:1px solid #f8fafc;"><div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;margin-bottom:3px;">Date of Birth</div><div style="font-size:14px;font-weight:600;color:#0f172a;" id="vDob">—</div></div>
        <div style="grid-column:span 3;padding:11px 14px;"><div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;margin-bottom:3px;">Full Address</div><div style="font-size:14px;font-weight:600;color:#0f172a;" id="vAddress">—</div></div>
      </div>
    </div>
    <div style="margin-bottom:16px;">
      <div style="font-size:11px;font-weight:800;letter-spacing:.09em;text-transform:uppercase;color:#0e7490;margin-bottom:10px;padding-bottom:6px;border-bottom:1px solid #a5f3fc;display:flex;align-items:center;gap:7px;"><i class="fas fa-coins" style="color:#0891b2;"></i>Assistance Details</div>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;border:1px solid #f1f5f9;border-radius:8px;overflow:hidden;">
        <div style="grid-column:span 3;padding:11px 14px;border-bottom:1px solid #f8fafc;background:#fafbfc;"><div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;margin-bottom:3px;">Type of Assistance / Benefit</div><div style="font-size:14px;font-weight:600;color:#0f172a;" id="vBenefit">—</div></div>
        <div style="padding:11px 14px;border-bottom:1px solid #f8fafc;"><div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;margin-bottom:3px;">Amount</div><div style="font-size:14px;font-weight:600;color:#0f172a;" id="vAmount">—</div></div>
        <div style="padding:11px 14px;border-bottom:1px solid #f8fafc;background:#fafbfc;"><div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;margin-bottom:3px;">Mode</div><div style="font-size:14px;font-weight:600;color:#0f172a;" id="vMode">—</div></div>
        <div style="padding:11px 14px;border-bottom:1px solid #f8fafc;"><div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;margin-bottom:3px;">Date</div><div style="font-size:14px;font-weight:600;color:#0f172a;" id="vDate">—</div></div>
        <div style="padding:11px 14px;border-bottom:1px solid #f8fafc;background:#fafbfc;"><div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;margin-bottom:3px;">Status</div><div style="font-size:14px;font-weight:600;color:#0f172a;" id="vStatus2">—</div></div>
        <div style="padding:11px 14px;border-bottom:1px solid #f8fafc;"><div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;margin-bottom:3px;">Record No.</div><div style="font-size:14px;font-weight:600;color:#0f172a;" id="vRecNo2">—</div></div>
        <div style="padding:11px 14px;background:#fafbfc;"><div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;margin-bottom:3px;">Encoded By</div><div style="font-size:14px;font-weight:600;color:#0f172a;" id="vEncoded">—</div></div>
        <div style="grid-column:span 3;padding:11px 14px;"><div style="font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;margin-bottom:3px;">Remarks</div><div style="font-size:14px;font-weight:600;color:#0f172a;" id="vRemarks">—</div></div>
      </div>
    </div>
    <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:11px 16px;display:flex;align-items:center;gap:7px;">
      <i class="fas fa-landmark" style="color:#1d4ed8;font-size:13px;"></i>
      <span style="font-size:13px;font-weight:600;color:#1e40af;">OSCA-CSWDO — Pagadian City · Official Assistance Record</span>
    </div>
  </div>
  <div style="padding:14px 28px;border-top:1px solid #f1f5f9;background:#f8fafc;display:flex;justify-content:flex-end;">
    <button onclick="document.getElementById('viewModal').style.display='none'" style="background:#6b7280;color:#fff;border:none;padding:10px 28px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;">Close</button>
  </div>
</div>
</div>

<script>
var STORE='osca_assistance_records';
var _sel=null,_menuOpen=false,_activeFilter=null,_activeValue='',_dateFrom='',_dateTo='';
var FILTER_LABELS={daterange:'Date Range',name:'Name',type:'Type',brgy:'Barangay',mode:'Mode',status:'Status'};
function selRow(tr){if(_sel)_sel.classList.remove('sel');if(_sel===tr){_sel=null;return;}tr.classList.add('sel');_sel=tr;}
function sBadge(s){var m={'For Processing':'background:#fef9c3;color:#854d0e','Released':'background:#dcfce7;color:#166534','Claimed':'background:#dbeafe;color:#1e40af','Paid':'background:#cffafe;color:#0e7490','Returned':'background:#fee2e2;color:#991b1b'};return '<span style="display:inline-block;padding:3px 10px;border-radius:99px;font-size:12px;font-weight:700;'+(m[s]||'background:#f1f5f9;color:#475569')+'">'+s+'</span>';}
function tBadge(t){return t==='Senior Citizen'?'<span style="display:inline-block;padding:3px 10px;border-radius:99px;font-size:12px;font-weight:700;background:#dbeafe;color:#1e40af;">Senior Citizen</span>':'<span style="display:inline-block;padding:3px 10px;border-radius:99px;font-size:12px;font-weight:700;background:#dcfce7;color:#166534;">PWD</span>';}
function modeBadge(m){return m==='Cash'?'<span style="display:inline-block;padding:3px 10px;border-radius:99px;font-size:12px;font-weight:700;background:#fef9c3;color:#854d0e;">Cash</span>':'<span style="display:inline-block;padding:3px 10px;border-radius:99px;font-size:12px;font-weight:700;background:#ede9fe;color:#6d28d9;">Non-Cash</span>';}
function renderTable(){
  var records=JSON.parse(localStorage.getItem(STORE)||'[]');
  var f=records.filter(function(r){
    if(_activeFilter==='daterange'){var ok=true;if(_dateFrom)ok=ok&&r.date>=_dateFrom;if(_dateTo)ok=ok&&r.date<=_dateTo;if(!ok)return false;}
    else if(_activeFilter==='name'&&_activeValue){if(!(r.name||'').toLowerCase().includes(_activeValue.toLowerCase()))return false;}
    else if(_activeFilter==='type'&&_activeValue){if(r.type!==_activeValue)return false;}
    else if(_activeFilter==='brgy'&&_activeValue){var addr=(r.address||'').toLowerCase();var parts=addr.split(',');if(!parts.some(function(p){return p.trim().includes(_activeValue.toLowerCase());}))return false;}
    else if(_activeFilter==='mode'&&_activeValue){if(r.mode!==_activeValue)return false;}
    else if(_activeFilter==='status'&&_activeValue){if(r.status!==_activeValue)return false;}
    return true;
  });
  var tbody=document.getElementById('tBody');tbody.innerHTML='';
  document.getElementById('emptyState').style.display=f.length===0?'block':'none';
  document.getElementById('rc').textContent='Showing '+f.length+' of '+records.length+' records';
  f.forEach(function(r,i){
    var tr=document.createElement('tr');tr.onclick=function(){selRow(tr);};tr.ondblclick=function(){openView(r);};tr.title='Double-click to view full details';
    tr.innerHTML='<td style="font-weight:700;color:#1d4ed8;text-align:center;">'+(i+1)+'</td>'+'<td style="font-size:13px;white-space:nowrap;">'+r.date+'</td>'+'<td style="font-weight:600;">'+r.name+'</td>'+'<td>'+tBadge(r.type)+'</td>'+'<td style="font-size:13px;color:#64748b;white-space:nowrap;">'+r.idNo+'</td>'+'<td style="font-size:13px;white-space:nowrap;">'+(r.dob||'—')+'</td>'+'<td style="font-size:13px;color:#475569;">'+(r.address||'—')+'</td>'+'<td style="font-size:13px;color:#374151;">'+r.benefit+'</td>'+'<td style="font-weight:600;white-space:nowrap;">P'+parseFloat(r.amount).toLocaleString('en-PH',{minimumFractionDigits:2})+'</td>'+'<td>'+modeBadge(r.mode)+'</td>'+'<td>'+sBadge(r.status)+'</td>';
    tbody.appendChild(tr);
  });
}
function openView(r){
  var sc={'For Processing':'color:#854d0e;background:#fef9c3','Released':'color:#166534;background:#dcfce7','Claimed':'color:#1e40af;background:#dbeafe','Paid':'color:#0e7490;background:#cffafe','Returned':'color:#991b1b;background:#fee2e2'};
  document.getElementById('vName').textContent=r.name;document.getElementById('vRecNo').textContent='Record #'+r.recNo;
  var b=document.getElementById('vStatusBadge');b.textContent=r.status;b.style.cssText='display:inline-block;padding:5px 13px;border-radius:99px;font-size:12px;font-weight:700;'+(sc[r.status]||'color:#475569;background:#f1f5f9');
  document.getElementById('vFullName').textContent=r.name;document.getElementById('vType').textContent=r.type;
  document.getElementById('vIdNo').textContent=r.idNo;document.getElementById('vDob').textContent=r.dob||'—';
  document.getElementById('vAddress').textContent=r.address||'—';document.getElementById('vBenefit').textContent=r.benefit;
  document.getElementById('vAmount').textContent='P'+parseFloat(r.amount).toLocaleString('en-PH',{minimumFractionDigits:2});
  document.getElementById('vMode').textContent=r.mode;document.getElementById('vDate').textContent=r.date;
  document.getElementById('vStatus2').textContent=r.status;document.getElementById('vEncoded').textContent=r.encodedBy||'—';
  document.getElementById('vRecNo2').textContent='#'+r.recNo;document.getElementById('vRemarks').textContent=r.remarks||'—';
  document.getElementById('viewModal').style.display='flex';
}
function toggleMenu(e){e.stopPropagation();_menuOpen=!_menuOpen;document.getElementById('filterMenu').style.display=_menuOpen?'block':'none';document.getElementById('chevIcon').style.transform=_menuOpen?'rotate(180deg)':'';}
document.addEventListener('click',function(e){var row=document.getElementById('filterRow');if(row&&!row.contains(e.target)){_menuOpen=false;document.getElementById('filterMenu').style.display='none';document.getElementById('chevIcon').style.transform='';}}); 
function selectFilter(type){_activeFilter=type;_activeValue='';_dateFrom='';_dateTo='';_menuOpen=false;
  document.getElementById('filterMenu').style.display='none';document.getElementById('chevIcon').style.transform='';
  document.querySelectorAll('.fmenu-item').forEach(function(el){el.classList.toggle('active',el.dataset.filter===type);});
  document.getElementById('allBtnLabel').textContent=FILTER_LABELS[type];
  var slot=document.getElementById('paramSlot');
  if(type==='daterange'){slot.innerHTML='<div style="display:flex;gap:8px;align-items:flex-end;"><div><label style="display:block;font-size:12px;font-weight:600;color:#374151;margin-bottom:4px;">From</label><input type="date" class="param-ctrl" id="dateFrom" style="min-width:155px;" onchange="onDateChange()"></div><div><label style="display:block;font-size:12px;font-weight:600;color:#374151;margin-bottom:4px;">To</label><input type="date" class="param-ctrl" id="dateTo" style="min-width:155px;" onchange="onDateChange()"></div></div>';}
  else if(type==='type'){slot.innerHTML='<select class="param-ctrl" id="paramCtrl" onchange="onParamChange(this.value)"><option value="">Select type...</option><option>Senior Citizen</option><option>PWD</option></select>';}
  else if(type==='mode'){slot.innerHTML='<select class="param-ctrl" id="paramCtrl" onchange="onParamChange(this.value)"><option value="">Select mode...</option><option>Cash</option><option>Non-Cash</option></select>';}
  else if(type==='status'){slot.innerHTML='<select class="param-ctrl" id="paramCtrl" onchange="onParamChange(this.value)"><option value="">Select status...</option><option>For Processing</option><option>Released</option><option>Claimed</option><option>Paid</option><option>Returned</option></select>';}
  else{var ph=type==='name'?'Type beneficiary name...':'Type barangay name...';slot.innerHTML='<input class="param-ctrl" id="paramCtrl" type="text" placeholder="'+ph+'" oninput="onParamChange(this.value)">';setTimeout(function(){var i=document.getElementById('paramCtrl');if(i)i.focus();},40);}
  document.getElementById('clearBtn').style.display='inline-flex';renderTable();}
function onParamChange(val){_activeValue=val;renderTable();}
function onDateChange(){var f=document.getElementById('dateFrom'),t=document.getElementById('dateTo');_dateFrom=f?f.value:'';_dateTo=t?t.value:'';renderTable();}
function clearFilter(){_activeFilter=null;_activeValue='';_dateFrom='';_dateTo='';document.getElementById('paramSlot').innerHTML='';document.getElementById('clearBtn').style.display='none';document.getElementById('allBtnLabel').textContent='All';document.querySelectorAll('.fmenu-item').forEach(function(el){el.classList.remove('active');});renderTable();}
function showMsg(txt,ok){var m=document.getElementById('saveMsg');m.style.cssText='display:block;margin-bottom:14px;padding:11px 15px;border-radius:7px;font-size:14px;'+(ok?'background:#dcfce7;border:1px solid #bbf7d0;color:#166534;':'background:#fee2e2;border:1px solid #fecaca;color:#991b1b;');m.textContent=(ok?'✓ ':'✗ ')+txt;setTimeout(function(){m.style.display='none';},5000);}

document.addEventListener('DOMContentLoaded',renderTable);
</script>
</body></html>
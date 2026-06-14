<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Accounts | Admin — OSCA-CSWDO</title>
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
    .tbl th{background:#f1f5f9;padding:10px 12px;font-weight:600;color:#475569;border-bottom:2px solid #e2e8f0;white-space:nowrap;}
    .tbl td{padding:9px 12px;border-bottom:1px solid #e2e8f0;vertical-align:middle;line-height:1.4;}
    .tbl tbody tr{cursor:pointer;transition:background .1s;}
    .tbl tbody tr:hover{background:#f8fafc;}
    .tbl tbody tr.sel td{background:#eff6ff!important;box-shadow:inset 4px 0 0 #1d4ed8;}
    
    .all-btn{display:flex;align-items:center;gap:6px;padding:8px 14px;border:2px solid #1d4ed8;border-radius:7px;background:#fff;font-size:14px;font-weight:700;cursor:pointer;color:#1d4ed8;white-space:nowrap;user-select:none;}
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
    
    .action-btn{border:none;padding:10px 22px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:7px;transition:opacity .15s;}
    .action-btn:disabled{opacity:.35;cursor:not-allowed;}
    .btn-primary{background:#1d4ed8;color:#fff;}
    .btn-primary:hover:not(:disabled){background:#1e40af;}
    
    .status-select-wrapper {display:inline-flex;align-items:center;position:relative;}
    .status-select-wrapper i {position:absolute;left:14px;color:#475569;pointer-events:none;font-size:13px;}
    .status-ctrl {padding:10px 32px 10px 34px;border-radius:8px;font-size:13px;font-weight:600;outline:none;cursor:pointer;appearance:none;-webkit-appearance:none;background:#f1f5f9;color:#475569;border:1px solid #cbd5e1;transition:all .15s;}
    .status-ctrl:disabled {opacity:.35;cursor:not-allowed;}
    .status-ctrl:not(:disabled) {background:#fff;border:2px solid #1d4ed8;color:#1d4ed8;}
    .status-select-wrapper .chevron {left:auto;right:14px;font-size:11px;}
    
    .alert-success{background:#dcfce7;border:1px solid #bbf7d0;color:#166534;padding:10px 14px;border-radius:8px;font-size:13px;font-weight:500;}
    .alert-error{background:#fee2e2;border:1px solid #fca5a5;color:#991b1b;padding:10px 14px;border-radius:8px;font-size:13px;font-weight:500;}
    
    .form-label{display:block;font-size:12px;font-weight:600;color:#475569;margin-bottom:4px;text-transform:uppercase;letter-spacing:0.02em;}
    .input-field{width:100%;padding:8px 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:13.5px;color:#1e293b;outline:none;}
    .input-field:focus{border-color:#1d4ed8;box-shadow:0 0 0 3px rgba(29,78,216,0.1);}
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
      <h1 class="page-title">User Accounts</h1>
      <p class="page-sub">Manage system accounts — single-click to select a user, then use the controls below</p>
    </div>
  </div>

  <div id="saveMsg" style="display:none;margin-bottom:14px;"></div>

  <div class="card" style="margin-bottom:14px;padding:12px 16px;">
    <div style="display:flex;align-items:center;gap:9px;flex-wrap:wrap;position:relative;" id="filterRow">
      <button class="all-btn" id="allBtn" onclick="toggleMenu(event)">
        <i class="fas fa-sliders-h" style="font-size:13px;"></i>
        <span id="allBtnLabel">All</span>
        <i class="fas fa-chevron-down" id="chevIcon" style="font-size:11px;transition:transform .18s;"></i>
      </button>
      <div class="filter-menu" id="filterMenu" style="display:none;">
        <div class="fmenu-item" data-filter="name"     onclick="selectFilter('name')"><i class="fas fa-user" style="color:#1d4ed8;"></i> Name</div>
        <div class="fmenu-item" data-filter="username" onclick="selectFilter('username')"><i class="fas fa-at" style="color:#1id4ed8;"></i> Username</div>
        <div class="fmenu-item" data-filter="role"     onclick="selectFilter('role')"><i class="fas fa-user-tag" style="color:#1d4ed8;"></i> Role</div>
        <div class="fmenu-item" data-filter="status"   onclick="selectFilter('status')"><i class="fas fa-toggle-on" style="color:#1d4ed8;"></i> Status</div>
      </div>
      <div id="paramSlot"></div>
      <button class="clr-btn" id="clearBtn" onclick="clearFilter()" style="display:none;"><i class="fas fa-times"></i> Clear</button>
      <span id="rc" style="font-size:12px;color:#94a3b8;font-style:italic;margin-left:4px;"></span>
    </div>
  </div>

  <div class="card" style="padding:0;overflow:hidden;">
    <div style="overflow-x:auto;">
      <table class="tbl">
        <thead>
          <tr>
            <th>User ID</th><th>Full Name</th><th>Username</th>
            <th>Role</th><th>Email</th><th>Status</th><th>Last Login</th>
          </tr>
        </thead>
        <tbody id="tBody"></tbody>
      </table>
      <div id="emptyState" style="display:none;padding:60px;text-align:center;color:#94a3b8;">
        <i class="fas fa-users-slash" style="font-size:36px;display:block;margin-bottom:12px;color:#e2e8f0;"></i>
        <div style="font-size:14px;font-weight:600;color:#64748b;">No users found</div>
      </div>
    </div>
    
    <div style="padding:12px 20px;border-top:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
      <span id="pgInfo" style="font-size:12px;color:#64748b;"></span>
      <div style="display:flex;gap:6px;">
        <button id="btnPrev" onclick="prevPage()" style="padding:5px 14px;border:1px solid #e2e8f0;border-radius:6px;font-size:12px;cursor:pointer;background:#fff;color:#374151;">← Previous</button>
        <button id="btnNext" onclick="nextPage()" style="padding:5px 14px;border:1px solid #e2e8f0;border-radius:6px;font-size:12px;cursor:pointer;background:#fff;color:#374151;">Next →</button>
      </div>
    </div>
    
    <div style="padding:18px 20px;border-top:1px solid #f1f5f9;display:flex;justify-content:center;gap:10px;flex-wrap:wrap;">
      <button onclick="openAdd()" class="action-btn btn-primary"><i class="fas fa-user-plus"></i> Add New User</button>
      <button id="btnEdit" onclick="openEdit()" disabled class="action-btn btn-primary"><i class="fas fa-edit"></i> Edit Selected</button>
      
      <div class="status-select-wrapper">
        <i class="fas fa-user-check"></i>
        <select id="statusPicker" onchange="changeStatus(this.value)" disabled class="status-ctrl">
          <option value="" disabled selected>Status</option>
          <option value="Active">Active</option>
          <option value="Inactive">Inactive</option>
        </select>
        <i class="fas fa-chevron-down chevron"></i>
      </div>
    </div>
  </div>

</main>

<div id="formModal" style="display:none;position:fixed;inset:0;z-index:200;background:rgba(15,23,42,.5);align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:14px;width:100%;max-width:520px;margin:16px;overflow:hidden;box-shadow:0 24px 48px rgba(0,0,0,.2);">
    <div style="padding:16px 22px;background:#1e3a5f;display:flex;align-items:center;justify-content:space-between;">
      <span style="font-size:15px;font-weight:700;color:#fff;" id="formTitle"><i class="fas fa-user-plus" style="margin-right:8px;"></i>Add New User</span>
      <button onclick="closeForm()" style="background:none;border:none;color:rgba(255,255,255,.8);font-size:22px;cursor:pointer;">&times;</button>
    </div>
    <div style="padding:22px;max-height:72vh;overflow-y:auto;">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
        <div style="grid-column:span 2;"><label class="form-label">Full Name <span style="color:#dc2626;">*</span></label><input id="fName" class="input-field" placeholder="e.g. Juan Dela Cruz"></div>
        <div><label class="form-label">Username <span style="color:#dc2626;">*</span></label><input id="fUsername" class="input-field" placeholder="e.g. juan.delacruz"></div>
        <div><label class="form-label">Role <span style="color:#dc2626;">*</span></label>
          <select id="fRole2" class="input-field"><option value="">Select role...</option><option>Social Worker</option><option>Clerk</option><option>Treasurer</option></select></div>
        <div style="grid-column:span 2;"><label class="form-label">Email Address <span style="color:#dc2626;">*</span></label><input id="fEmail" type="email" class="input-field" placeholder="e.g. juan@pagadian.gov.ph"></div>
        <div><label class="form-label">Password <span id="pwLabel" style="color:#dc2626;">*</span></label><input id="fPw" type="password" class="input-field" placeholder="Enter password"></div>
        <div><label class="form-label">Confirm Password</label><input id="fPw2" type="password" class="input-field" placeholder="Re-enter password"></div>
        <div style="grid-column:span 2;"><label class="form-label">Status</label>
          <select id="fStat2" class="input-field"><option>Active</option><option>Inactive</option></select></div>
      </div>
    </div>
    <div style="padding:14px 22px;background:#f8fafc;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;gap:8px;">
      <button onclick="closeForm()" style="background:#fff;color:#374151;border:1px solid #d1d5db;padding:8px 16px;border-radius:6px;font-size:13px;cursor:pointer;">Cancel</button>
      <button onclick="saveUser()" style="background:#1d4ed8;color:#fff;border:none;padding:8px 20px;border-radius:6px;font-size:13px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
        <i class="fas fa-save"></i> Save User
      </button>
    </div>
  </div>
</div>

<script>
var users=[
  {id:1,uid:'USR-2024-001',name:'Navarro, Carmela V.',   username:'sw.navarro',   email:'c.navarro@pagadian.gov.ph',  role:'Social Worker',status:'Active',  login:'Jun 8, 2026 08:32 AM',created:'2024-01-15'},
  {id:2,uid:'USR-2024-002',name:'Reyes, Ana R.',          username:'cl.reyes',     email:'a.reyes@pagadian.gov.ph',    role:'Clerk',        status:'Active',  login:'Jun 8, 2026 07:55 AM',created:'2024-01-16'},
  {id:3,uid:'USR-2024-003',name:'Lacson, Precy L.',       username:'tr.lacson',    email:'p.lacson@pagadian.gov.ph',   role:'Treasurer',    status:'Active',  login:'Jun 8, 2026 08:01 AM',created:'2024-01-17'},
  {id:4,uid:'USR-2024-004',name:'Santos, Maria T.',       username:'sw.santos',    email:'m.santos@pagadian.gov.ph',   role:'Social Worker',status:'Active',  login:'Jun 7, 2026 04:15 PM',created:'2024-01-18'},
  {id:5,uid:'USR-2024-005',name:'Reyes, John Michael',    username:'cl.jreyes',    email:'jm.reyes@pagadian.gov.ph',   role:'Clerk',        status:'Active',  login:'Jun 7, 2026 03:40 PM',created:'2024-01-19'},
  {id:6,uid:'USR-2024-006',name:'Villanueva, Carmela B.', username:'tr.villanueva',email:'c.villanueva@pagadian.gov.ph',role:'Treasurer',   status:'Active',  login:'Jun 7, 2026 05:10 PM',created:'2024-01-20'},
  {id:7,uid:'USR-2024-007',name:'Lim, Patricia A.',       username:'sw.lim',       email:'p.lim@pagadian.gov.ph',      role:'Social Worker',status:'Active',  login:'Jun 6, 2026 02:30 PM',created:'2024-01-21'},
  {id:8,uid:'USR-2024-008',name:'Mendoza, Roberto P.',    username:'cl.mendoza',   email:'r.mendoza@pagadian.gov.ph',  role:'Clerk',        status:'Inactive',login:'Apr 15, 2026 10:00 AM',created:'2024-01-22'},
  {id:9,uid:'USR-2024-009',name:'Ramos, Eduardo S.',       username:'sw.ramos',     email:'e.ramos@pagadian.gov.ph',    role:'Social Worker',status:'Active',  login:'May 30, 2026 09:45 AM',created:'2024-01-23'},
  {id:10,uid:'USR-2024-010',name:'Cruz, Luzviminda G.',   username:'cl.cruz',      email:'l.cruz@pagadian.gov.ph',     role:'Clerk',        status:'Inactive',login:'Apr 20, 2026 09:00 AM',created:'2024-01-24'},
];

var filtered=[],_selId=null,_page=1,PER_PAGE=8,_editId=null;
var _menuOpen=false,_activeFilter=null,_activeValue='';
var FILTER_LABELS={name:'Name',username:'Username',role:'Role',status:'Status'};

function roleBadge(r){
  var m={'Social Worker':'background:#dcfce7;color:#166534','Clerk':'background:#ede9fe;color:#6d28d9','Treasurer':'background:#fff7ed;color:#c2410c'};
  var ic={'Social Worker':'fa-user-shield','Clerk':'fa-file-alt','Treasurer':'fa-coins'};
  return '<span style="display:inline-block;padding:3px 10px;border-radius:99px;font-size:11px;font-weight:700;'+m[r]+'"><i class="fas '+ic[r]+'" style="font-size:10px;margin-right:3px;"></i>'+r+'</span>';
}
function statusBadge(s){
  return s==='Active'
    ?'<span style="display:inline-block;padding:3px 10px;border-radius:99px;font-size:11px;font-weight:700;background:#dcfce7;color:#166534;">Active</span>'
    :'<span style="display:inline-block;padding:3px 10px;border-radius:99px;font-size:11px;font-weight:700;background:#fee2e2;color:#991b1b;">Inactive</span>';
}

function toggleMenu(e){e.stopPropagation();_menuOpen=!_menuOpen;document.getElementById('filterMenu').style.display=_menuOpen?'block':'none';document.getElementById('chevIcon').style.transform=_menuOpen?'rotate(180deg)':'';}
document.addEventListener('click',function(e){var r=document.getElementById('filterRow');if(r&&!r.contains(e.target)){_menuOpen=false;document.getElementById('filterMenu').style.display='none';document.getElementById('chevIcon').style.transform='';}});

function selectFilter(type){
  _activeFilter=type;_activeValue='';_menuOpen=false;
  document.getElementById('filterMenu').style.display='none';document.getElementById('chevIcon').style.transform='';
  document.querySelectorAll('.fmenu-item').forEach(function(el){el.classList.toggle('active',el.dataset.filter===type);});
  document.getElementById('allBtnLabel').textContent=FILTER_LABELS[type];
  var slot=document.getElementById('paramSlot');
  if(type==='role'){
    slot.innerHTML='<select id="paramCtrl" onchange="onParamChange(this.value)" style="padding:8px 12px;border:2px solid #1d4ed8;border-radius:7px;font-size:14px;outline:none;background:#fff;color:#0f172a;min-width:200px;cursor:pointer;"><option value="">Select role...</option><option>Social Worker</option><option>Clerk</option><option>Treasurer</option></select>';
  }else if(type==='status'){
    slot.innerHTML='<select id="paramCtrl" onchange="onParamChange(this.value)" style="padding:8px 12px;border:2px solid #1d4ed8;border-radius:7px;font-size:14px;outline:none;background:#fff;color:#0f172a;min-width:200px;cursor:pointer;"><option value="">Select status...</option><option>Active</option><option>Inactive</option></select>';
  }else{
    var ph={name:'Full name...',username:'Username...'};
    slot.innerHTML='<input id="paramCtrl" type="text" placeholder="'+(ph[type]||'Search...')+'" style="padding:8px 12px;border:2px solid #1d4ed8;border-radius:7px;font-size:14px;outline:none;background:#fff;color:#0f172a;min-width:200px;" oninput="onParamChange(this.value)">';
    setTimeout(function(){var i=document.getElementById('paramCtrl');if(i)i.focus();},40);
  }
  document.getElementById('clearBtn').style.display='inline-flex';
  applyFilters();
}
function onParamChange(val){_activeValue=val;applyFilters();}
function clearFilter(){_activeFilter=null;_activeValue='';document.getElementById('paramSlot').innerHTML='';document.getElementById('clearBtn').style.display='none';document.getElementById('allBtnLabel').textContent='All';document.querySelectorAll('.fmenu-item').forEach(function(el){el.classList.remove('active');});applyFilters();}

function applyFilters(){
  filtered=users.filter(function(u){
    if(!_activeFilter||!_activeValue) return true;
    if(_activeFilter==='name')     return u.name.toLowerCase().includes(_activeValue.toLowerCase());
    if(_activeFilter==='username') return u.username.toLowerCase().includes(_activeValue.toLowerCase());
    if(_activeFilter==='role')     return u.role===_activeValue;
    if(_activeFilter==='status')   return u.status===_activeValue;
    return true;
  });
  _page=1;_selId=null;updateBtns();renderTable();
}

function renderTable(){
  var start=(_page-1)*PER_PAGE,end=start+PER_PAGE;
  var page=filtered.slice(start,end);
  var tbody=document.getElementById('tBody');tbody.innerHTML='';
  document.getElementById('emptyState').style.display=filtered.length===0?'block':'none';
  page.forEach(function(u){
    var tr=document.createElement('tr');
    if(u.id===_selId)tr.classList.add('sel');
    tr.onclick=function(){selectUser(u.id,tr);};
    tr.title='Single-click to select';
    tr.innerHTML=
      '<td style="font-weight:700;color:#1d4ed8;font-size:12px;">'+u.uid+'</td>'+
      '<td style="font-weight:600;">'+u.name+'</td>'+
      '<td style="font-size:12px;color:#64748b;">'+u.username+'</td>'+
      '<td>'+roleBadge(u.role)+'</td>'+
      '<td style="font-size:12px;color:#64748b;">'+u.email+'</td>'+
      '<td>'+statusBadge(u.status)+'</td>'+
      '<td style="font-size:12px;color:#64748b;">'+u.login+'</td>';
    tbody.appendChild(tr);
  });
  var tot=filtered.length;
  document.getElementById('pgInfo').textContent='Showing '+(tot===0?0:start+1)+' to '+Math.min(end,tot)+' of '+tot+' users';
  document.getElementById('btnPrev').disabled=_page===1;
  document.getElementById('btnNext').disabled=end>=tot;
  document.getElementById('rc').textContent=tot+' user'+(tot!==1?'s':'')+' — click a row to select';
}

function selectUser(id,tr){
  if(_selId===id){
    _selId=null;
    document.querySelectorAll('#tBody tr').forEach(function(r){r.classList.remove('sel');});
    updateBtns();
    return;
  }
  document.querySelectorAll('#tBody tr').forEach(function(r){r.classList.remove('sel');});
  tr.classList.add('sel');_selId=id;updateBtns();
}

function updateBtns(){
  var on=_selId !== null;
  document.getElementById('btnEdit').disabled = !on;
  
  var picker = document.getElementById('statusPicker');
  picker.disabled = !on;
  
  if(on){
    var u = users.find(function(x){return x.id === _selId;});
    if(u) picker.value = u.status;
  } else {
    picker.value = "";
  }
}

function prevPage(){if(_page>1){_page--;renderTable();}}
function nextPage(){var t=Math.ceil(filtered.length/PER_PAGE);if(_page<t){_page++;renderTable();}}

function openAdd(){_editId=null;document.getElementById('formTitle').innerHTML='<i class="fas fa-user-plus" style="margin-right:8px;"></i>Add New User';['fName','fUsername','fEmail','fPw','fPw2'].forEach(function(i){document.getElementById(i).value='';});document.getElementById('fRole2').value='';document.getElementById('fStat2').value='Active';document.getElementById('formModal').style.display='flex';}
function openEdit(){var u=users.find(function(x){return x.id===_selId;});if(!u)return;_editId=u.id;document.getElementById('formTitle').innerHTML='<i class="fas fa-edit" style="margin-right:8px;"></i>Edit User — '+u.uid;document.getElementById('fName').value=u.name;document.getElementById('fUsername').value=u.username;document.getElementById('fEmail').value=u.email;document.getElementById('fRole2').value=u.role;document.getElementById('fStat2').value=u.status;document.getElementById('fPw').value='';document.getElementById('fPw2').value='';document.getElementById('formModal').style.display='flex';}
function closeForm(){document.getElementById('formModal').style.display='none';}
function saveUser(){
  var n=document.getElementById('fName').value.trim(),un=document.getElementById('fUsername').value.trim(),em=document.getElementById('fEmail').value.trim(),ro=document.getElementById('fRole2').value,pw=document.getElementById('fPw').value,pw2=document.getElementById('fPw2').value,st=document.getElementById('fStat2').value;
  if(!n||!un||!em||!ro){alert('Please fill in all required fields.');return;}
  if(!_editId&&!pw){alert('Please enter a password for the new user.');return;}
  if(pw&&pw!==pw2){alert('Passwords do not match.');return;}
  if(_editId){var u=users.find(function(x){return x.id===_editId;});if(u){u.name=n;u.username=un;u.email=em;u.role=ro;u.status=st;}showMsg('User updated successfully.',true);}
  else{var newId=users.length+1;users.push({id:newId,uid:'USR-2026-'+String(newId).padStart(3,'0'),name:n,username:un,email:em,role:ro,status:st,login:'Never',created:new Date().toISOString().split('T')[0]});showMsg('New user added successfully.',true);}
  closeForm();applyFilters();
}

function changeStatus(newStatus){
  var u=users.find(function(x){return x.id===_selId;});
  if(!u || !newStatus) return;
  if(!confirm((newStatus==='Active'?'Activate':'Deactivate')+' '+u.name+'?')){
    document.getElementById('statusPicker').value = u.status;
    return;
  }
  u.status=newStatus;
  showMsg(u.name+' is now '+newStatus+'.',true);
  applyFilters();
}

function showMsg(txt,ok){var m=document.getElementById('saveMsg');m.className=ok?'alert-success':'alert-error';m.textContent=(ok?'✓ ':'✗ ')+txt;m.style.display='block';setTimeout(function(){m.style.display='none';},5000);}

document.addEventListener('DOMContentLoaded',function(){applyFilters();});
</script>
</body>
</html>
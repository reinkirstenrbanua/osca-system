<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us | OSCA-CSWDO Admin</title>
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body{background:#f1f5f9;color:#1e293b;font-family:ui-sans-serif,system-ui,sans-serif;}
    .card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.05);}
    .form-label{display:block;font-size:11px;font-weight:700;color:#475569;margin-bottom:4px;text-transform:uppercase;letter-spacing:.03em;}
    .input-field{width:100%;padding:8px 11px;border:1.5px solid #e2e8f0;border-radius:7px;font-size:13px;color:#0f172a;outline:none;}
    .input-field:focus{border-color:#1d4ed8;box-shadow:0 0 0 3px rgba(29,78,216,.1);}
    .btn-primary{background:#1d4ed8;color:#fff;border:none;padding:9px 18px;border-radius:7px;font-size:13px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;}
    .btn-primary:hover{opacity:.9;}
    .btn-secondary{background:#f8fafc;color:#374151;border:1.5px solid #e2e8f0;padding:8px 16px;border-radius:7px;font-size:13px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;}
    .btn-secondary:hover{background:#f1f5f9;}
    /* ═══ ORG CHART TREE ═══ */
    .org-wrap{overflow-x:auto;padding:24px 16px 32px;background:#f8fafc;border-radius:10px;border:1px solid #e2e8f0;}
    .org-tree{display:flex;flex-direction:column;align-items:center;}
    .org-tree ul{
      display:flex;flex-direction:row;justify-content:center;
      padding-top:24px;position:relative;
      list-style:none;margin:0;padding-left:0;
    }
    .org-tree ul::before{
      content:'';position:absolute;top:0;left:50%;
      border-left:2px solid #cbd5e1;width:0;height:24px;
    }
    .org-tree ul li{
      display:flex;flex-direction:column;align-items:center;
      position:relative;padding:24px 10px 0;
      list-style:none;
    }
    /* Horizontal connector bar */
    .org-tree ul li::before,.org-tree ul li::after{
      content:'';position:absolute;top:0;right:50%;
      border-top:2px solid #cbd5e1;width:50%;height:24px;
    }
    .org-tree ul li::after{right:auto;left:50%;border-left:2px solid #cbd5e1;}
    .org-tree ul li:only-child::before,.org-tree ul li:only-child::after{display:none;}
    .org-tree ul li:only-child{padding-top:0;}
    .org-tree ul li:first-child::before,.org-tree ul li:last-child::after{border:none;}
    .org-tree ul li:last-child::before{border-right:2px solid #cbd5e1;border-radius:0 5px 0 0;}
    .org-tree ul li:first-child::after{border-radius:5px 0 0 0;}
    /* ── Person box ── */
    .org-box{
      background:#fff;border:1px solid #e2e8f0;border-radius:10px;
      width:140px;text-align:center;padding:13px 10px 10px;
      box-shadow:0 2px 8px rgba(0,0,0,.06);position:relative;
      transition:box-shadow .15s,transform .15s;cursor:default;
    }
    .org-box:hover{box-shadow:0 6px 18px rgba(0,0,0,.12);transform:translateY(-2px);}
    .org-box .top-stripe{position:absolute;top:0;left:0;right:0;height:4px;border-radius:10px 10px 0 0;}
    .org-photo{width:56px;height:56px;border-radius:50%;object-fit:cover;border:2.5px solid #e2e8f0;margin:0 auto 8px;display:block;}
    .org-photo-ph{width:56px;height:56px;border-radius:50%;background:#f1f5f9;border:2.5px solid #e2e8f0;display:flex;align-items:center;justify-content:center;margin:0 auto 8px;}
    .org-name{font-size:11px;font-weight:700;color:#0f172a;line-height:1.4;word-break:break-word;margin-bottom:2px;}
    .org-role{font-size:10px;color:#64748b;line-height:1.3;}
    .org-actions{display:flex;justify-content:center;gap:4px;margin-top:8px;}
    .org-btn-edit{background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;padding:3px 9px;border-radius:5px;font-size:10px;font-weight:700;cursor:pointer;}
    .org-btn-del{background:#fff1f2;color:#e11d48;border:1px solid #fecdd3;padding:3px 9px;border-radius:5px;font-size:10px;font-weight:700;cursor:pointer;}
    .add-child-btn{margin-top:8px;background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;padding:3px 9px;border-radius:5px;font-size:10px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:3px;}
    /* Modals */
    .modal-over{position:fixed;inset:0;background:rgba(15,23,42,.5);backdrop-filter:blur(4px);display:flex;align-items:center;justify-content:center;z-index:600;padding:16px;}
    .modal-wrap{background:#fff;border-radius:14px;width:100%;overflow:hidden;box-shadow:0 24px 56px rgba(0,0,0,.2);}
    .modal-hdr{padding:16px 22px;display:flex;align-items:center;justify-content:space-between;}
    .modal-body{padding:20px 22px;overflow-y:auto;}
    .modal-foot{padding:13px 22px;border-top:1px solid #f1f5f9;background:#f8fafc;display:flex;justify-content:flex-end;gap:8px;}
    .modal-x{background:none;border:none;font-size:22px;cursor:pointer;color:rgba(255,255,255,.8);line-height:1;}
    .upload-circle{width:84px;height:84px;border-radius:50%;border:3px dashed #d1d5db;display:flex;flex-direction:column;align-items:center;justify-content:center;cursor:pointer;margin:0 auto;transition:border-color .15s;}
    .upload-circle:hover{border-color:#1d4ed8;}
    .alert-ok{background:#dcfce7;border:1px solid #bbf7d0;color:#166534;padding:10px 14px;border-radius:7px;font-size:13px;}
  </style>
</head>
<body class="p-6">
<?php
if(file_exists('layout/sidebar.php')) include 'layout/sidebar.php';
if(file_exists('layout/header.php'))  include 'layout/header.php';
?>
<main id="mainContent" class="max-w-6xl mx-auto">

  <div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:22px;padding-bottom:14px;border-bottom:1px solid #e2e8f0;">
    <div>
      <h1 style="font-size:23px;font-weight:800;color:#0f172a;margin:0 0 3px;">About Us</h1>
      <p style="font-size:13px;color:#64748b;margin:0;">Office profile, mission, vision, and organizational structure</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <button onclick="openInfoEdit()" class="btn-secondary"><i class="fas fa-edit"></i> Edit Office Info</button>
      <button onclick="openAddPerson(null)" class="btn-primary"><i class="fas fa-user-plus"></i> Add Person</button>
    </div>
  </div>

  <div id="saveMsg" style="display:none;margin-bottom:14px;"></div>

  <div style="background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 50%,#1d4ed8 100%);border-radius:14px;padding:28px 34px;margin-bottom:20px;display:flex;align-items:center;gap:22px;flex-wrap:wrap;">
    <div style="width:68px;height:68px;background:rgba(255,255,255,.12);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;border:2.5px solid rgba(255,255,255,.25);">
      <i class="fas fa-landmark" style="font-size:26px;color:#fff;"></i>
    </div>
    <div style="flex:1;min-width:250px;">
      <div style="font-size:11px;font-weight:700;letter-spacing:.12em;color:rgba(255,255,255,.5);text-transform:uppercase;margin-bottom:4px;">Republic of the Philippines — Pagadian City</div>
      <div style="font-size:20px;font-weight:800;color:#fff;line-height:1.25;margin-bottom:2px;">Office for Senior Citizens Affairs</div>
      <div style="font-size:13px;color:rgba(255,255,255,.7);">City Social Welfare and Development Office (CSWDO) — Pagadian City, Zamboanga del Sur</div>
    </div>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
    <div class="card" style="padding:20px 22px;">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
        <div style="width:36px;height:36px;background:#dbeafe;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-bullseye" style="color:#1d4ed8;font-size:14px;"></i></div>
        <span style="font-size:14px;font-weight:800;color:#0f172a;">Mission</span>
      </div>
      <p id="dispMission" style="font-size:13px;color:#475569;line-height:1.75;margin:0;">To promote the welfare and protect the rights of senior citizens and persons with disability in Pagadian City by providing accessible, equitable, and sustainable social services, ensuring their dignity, inclusion, and active participation in community life.</p>
    </div>
    <div class="card" style="padding:20px 22px;">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
        <div style="width:36px;height:36px;background:#dcfce7;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-eye" style="color:#16a34a;font-size:14px;"></i></div>
        <span style="font-size:14px;font-weight:800;color:#0f172a;">Vision</span>
      </div>
      <p id="dispVision" style="font-size:13px;color:#475569;line-height:1.75;margin:0;">A city where every senior citizen and person with disability lives with dignity, security, and full inclusion — empowered by a compassionate government and a caring community that values their contributions and well-being.</p>
    </div>
  </div>

  <div class="card" style="padding:20px 22px;margin-bottom:28px;">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
      <div style="width:36px;height:36px;background:#fef9c3;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-scroll" style="color:#ca8a04;font-size:14px;"></i></div>
      <span style="font-size:14px;font-weight:800;color:#0f172a;">Legal Mandate</span>
    </div>
    <p id="dispMandate" style="font-size:13px;color:#475569;line-height:1.75;margin:0;">The OSCA-CSWDO Pagadian City operates under the authority of <strong>Republic Act No. 9994</strong> (Expanded Senior Citizens Act of 2010) and <strong>Republic Act No. 7277</strong> (Magna Carta for Disabled Persons), as amended by RA 9442 and RA 10754.</p>
  </div>

  <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:16px;">
    <div style="display:flex;align-items:center;gap:12px;">
      <div style="width:36px;height:36px;background:#ede9fe;border-radius:8px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-sitemap" style="color:#7c3aed;font-size:14px;"></i></div>
      <div>
        <div style="font-size:15px;font-weight:800;color:#0f172a;">Organizational Structure</div>
        <div style="font-size:12px;color:#94a3b8;" id="orgCount">—</div>
      </div>
    </div>
    <div style="font-size:11px;color:#94a3b8;background:#f8fafc;border:1px solid #e2e8f0;padding:6px 12px;border-radius:6px;"><i class="fas fa-info-circle" style="margin-right:4px;"></i>Click <strong>Edit</strong> or <strong>+</strong> on any box to manage</div>
  </div>

  <div class="org-wrap" id="orgWrap">
    <div class="org-tree" id="orgTree"></div>
  </div>
  <div id="orgEmpty" style="display:none;padding:48px;text-align:center;">
    <i class="fas fa-users" style="font-size:44px;color:#e2e8f0;display:block;margin-bottom:12px;"></i>
    <div style="font-size:15px;font-weight:700;color:#64748b;">No organizational chart yet</div>
    <div style="font-size:13px;color:#94a3b8;margin-top:4px;">Click <strong>Add Person</strong> to start building.</div>
  </div>

</main>

<div id="infoModal" class="modal-over" style="display:none;">
  <div class="modal-wrap" style="max-width:580px;">
    <div class="modal-hdr" style="background:linear-gradient(135deg,#1e3a5f,#1d4ed8);">
      <span style="font-size:14px;font-weight:700;color:#fff;"><i class="fas fa-edit" style="margin-right:7px;"></i>Edit Office Information</span>
      <button class="modal-x" onclick="closeModal('infoModal')">&times;</button>
    </div>
    <div class="modal-body" style="max-height:72vh;">
      <div style="margin-bottom:14px;"><label class="form-label">Mission Statement</label><textarea id="editMission" class="input-field" rows="4" style="resize:vertical;line-height:1.65;"></textarea></div>
      <div style="margin-bottom:14px;"><label class="form-label">Vision Statement</label><textarea id="editVision" class="input-field" rows="4" style="resize:vertical;line-height:1.65;"></textarea></div>
      <div><label class="form-label">Legal Mandate</label><textarea id="editMandate" class="input-field" rows="4" style="resize:vertical;line-height:1.65;"></textarea></div>
    </div>
    <div class="modal-foot">
      <button onclick="closeModal('infoModal')" class="btn-secondary">Cancel</button>
      <button onclick="saveInfo()" class="btn-primary"><i class="fas fa-save"></i> Save</button>
    </div>
  </div>
</div>

<div id="personModal" class="modal-over" style="display:none;">
  <div class="modal-wrap" style="max-width:480px;">
    <div class="modal-hdr" style="background:linear-gradient(135deg,#1e3a5f,#1d4ed8);">
      <span style="font-size:14px;font-weight:700;color:#fff;" id="personModalTitle"><i class="fas fa-user-plus" style="margin-right:7px;"></i>Add Person</span>
      <button class="modal-x" onclick="closePersonModal()">&times;</button>
    </div>
    <div class="modal-body" style="max-height:76vh;">
      <div style="text-align:center;margin-bottom:20px;">
        <img id="pPhotoPreview" src="" style="width:84px;height:84px;border-radius:50%;object-fit:cover;border:3px solid #e2e8f0;display:none;margin:0 auto;">
        <div id="pPhotoPlaceholder" class="upload-circle" onclick="document.getElementById('pPhotoInput').click()">
          <i class="fas fa-camera" style="font-size:20px;color:#cbd5e1;margin-bottom:3px;"></i>
          <span style="font-size:9px;color:#94a3b8;font-weight:700;letter-spacing:.05em;">PHOTO</span>
        </div>
        <div style="margin-top:9px;display:flex;justify-content:center;gap:6px;">
          <button type="button" onclick="document.getElementById('pPhotoInput').click()" style="background:#f1f5f9;border:1px solid #e2e8f0;padding:5px 13px;border-radius:6px;font-size:11.5px;cursor:pointer;color:#374151;font-weight:600;"><i class="fas fa-upload" style="margin-right:4px;"></i>Upload Photo</button>
          <button type="button" id="pRemoveBtn" onclick="pRemovePhoto()" style="display:none;background:#fff1f2;border:1px solid #fecdd3;padding:5px 11px;border-radius:6px;font-size:11.5px;cursor:pointer;color:#e11d48;font-weight:600;"><i class="fas fa-times"></i></button>
        </div>
        <input type="file" id="pPhotoInput" accept="image/*" style="display:none;" onchange="pHandlePhoto(event)">
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:13px;">
        <div style="grid-column:span 2;"><label class="form-label">Full Name <span style="color:#e11d48;">*</span></label><input id="pName" class="input-field" placeholder="Last Name, First Name M."></div>
        <div style="grid-column:span 2;"><label class="form-label">Position / Role <span style="color:#e11d48;">*</span></label><input id="pRole" class="input-field" placeholder="e.g. Senior Citizen Focal Social Worker"></div>
        <div style="grid-column:span 2;"><label class="form-label">Reports To (Parent)</label>
          <select id="pParent" class="input-field"><option value="">— Root Level (Top of Chart) —</option></select></div>
        <div style="grid-column:span 2;"><label class="form-label">Department / Division (for color coding)</label>
          <select id="pDept" class="input-field"><option value="">— General —</option></select></div>
        <div><label class="form-label">Display Order</label><input id="pOrder" type="number" class="input-field" value="1" min="1"></div>
        <div><label class="form-label">Status</label>
          <select id="pStatus" class="input-field"><option value="Active">Active</option><option value="Inactive">Inactive</option></select></div>
      </div>
    </div>
    <div class="modal-foot">
      <button onclick="closePersonModal()" class="btn-secondary">Cancel</button>
      <button onclick="savePerson()" class="btn-primary"><i class="fas fa-save"></i> Save</button>
    </div>
  </div>
</div>

<script>
/* ════ STORAGE ════ */
var SK_P='osca_org_persons', SK_D='osca_org_depts';

var DEFAULT_DEPTS=[
  {id:'d1',name:'Office of the CSWD Officer',color:'#1e3a5f'},
  {id:'d2',name:'Family & Community Welfare Division',color:'#15803d'},
  {id:'d3',name:'Emergency Welfare Assistance Division',color:'#b45309'},
  {id:'d4',name:'Sectoral Welfare Division',color:'#7c3aed'},
  {id:'d5',name:'Alternative Care for Children & Family',color:'#0e7490'},
  {id:'d6',name:'AICS Program',color:'#be185d'},
  {id:'d7',name:'Senior Citizen Program',color:'#1d4ed8'},
  {id:'d8',name:'PWD Program',color:'#16a34a'},
  {id:'d9',name:'Women Program',color:'#db2777'},
  {id:'d10',name:'Community Based & Special Programs',color:'#0f766e'},
  {id:'d11',name:'Centers and Institutions',color:'#6d28d9'},
];

var DUMMY_PERSONS=[
  {id:'p_root1',name:'Elena V. Ramos, RSW',role:'City Social Welfare & Development Officer',parentId:null,deptId:'d1',order:1,status:'Active',photo:null},
  
  {id:'p_div1',name:'Arnel M. Mendoza',role:'Division Head - Sectoral Welfare',parentId:'p_root1',deptId:'d4',order:1,status:'Active',photo:null},
  {id:'p_div2',name:'Maria Clara B. Santos, RSW',role:'Division Head - Family Welfare',parentId:'p_root1',deptId:'d2',order:2,status:'Active',photo:null},
  
  {id:'p_prog1',name:'Juanito C. dela Cruz',role:'OSCA Head Coordinator',parentId:'p_div1',deptId:'d7',order:1,status:'Active',photo:null},
  {id:'p_prog2',name:'Grace T. Alcantara',role:'PWD Program Focal Person',parentId:'p_div1',deptId:'d8',order:2,status:'Active',photo:null},
  {id:'p_prog3',name:'Roberto S. Luna',role:'AICS Focal Assistant',parentId:'p_div2',deptId:'d6',order:1,status:'Active',photo:null},
  
  {id:'p_staff1',name:'Leonora P. Castro',role:'Senior Citizen Data Clerk',parentId:'p_prog1',deptId:'d7',order:1,status:'Active',photo:null},
  {id:'p_staff2',name:'Ricardo G. Bautista',role:'ID Issuance Officer',parentId:'p_prog1',deptId:'d7',order:2,status:'Active',photo:null},
  {id:'p_staff3',name:'Sarah Jane M. Villa',role:'Disability Welfare Assistant',parentId:'p_prog2',deptId:'d8',order:1,status:'Active',photo:null},
  {id:'p_staff4',name:'Tomas K. Dimaculangan',role:'Crisis Intervention Staff',parentId:'p_prog3',deptId:'d6',order:1,status:'Active',photo:null}
];

function loadDepts(){try{var d=JSON.parse(localStorage.getItem(SK_D));if(d&&d.length)return d;}catch(e){}localStorage.setItem(SK_D,JSON.stringify(DEFAULT_DEPTS));return DEFAULT_DEPTS;}
function loadPersons(){
  try{
    var p=JSON.parse(localStorage.getItem(SK_P));
    if(p && p.length > 0) return p;
  }catch(e){}
  localStorage.setItem(SK_P,JSON.stringify(DUMMY_PERSONS));
  return DUMMY_PERSONS;
}
function savePersons(p){localStorage.setItem(SK_P,JSON.stringify(p));}

var _persons=loadPersons(), _depts=loadDepts();
var _editId=null, _presetParentId=null, _photoB64=null;

/* ════ MISSION / VISION / MANDATE ════ */
function openInfoEdit(){
  document.getElementById('editMission').value=document.getElementById('dispMission').innerText.trim();
  document.getElementById('editVision').value=document.getElementById('dispVision').innerText.trim();
  document.getElementById('editMandate').value=document.getElementById('dispMandate').innerText.trim();
  document.getElementById('infoModal').style.display='flex';
}
function saveInfo(){
  var m=document.getElementById('editMission').value.trim();
  var v=document.getElementById('editVision').value.trim();
  var mn=document.getElementById('editMandate').value.trim();
  if(!m||!v||!mn){showMsg('All fields are required.',false);return;}
  document.getElementById('dispMission').innerText=m;
  document.getElementById('dispVision').innerText=v;
  document.getElementById('dispMandate').innerText=mn;
  closeModal('infoModal');
  showMsg('Office information updated.',true);
}

/* ════ ORG CHART TREE RENDER ════ */
function getDeptColor(deptId){
  if(!deptId) return '#64748b';
  var d=_depts.find(function(x){return x.id===deptId;});
  return d ? d.color : '#64748b';
}

function renderPersonBox(p){
  var c=getDeptColor(p.deptId);
  var photoHtml=p.photo
    ?'<img src="'+p.photo+'" class="org-photo" style="border-color:'+c+'55;">'
    :'<div class="org-photo-ph" style="border-color:'+c+'55;"><i class="fas fa-user" style="font-size:18px;color:#94a3b8;"></i></div>';
  return '<div class="org-box">'+
    '<div class="top-stripe" style="background:'+c+';"></div>'+
    photoHtml+
    '<div class="org-name">'+esc(p.name)+'</div>'+
    '<div class="org-role">'+esc(p.role)+'</div>'+
    '<div class="org-actions">'+
      '<button class="org-btn-edit" onclick="openEditPerson(\''+p.id+'\')"><i class="fas fa-edit"></i></button>'+
      '<button class="org-btn-del" onclick="deletePersonById(\''+p.id+'\')"><i class="fas fa-trash-alt"></i></button>'+
    '</div>'+
    '<button class="add-child-btn" onclick="openAddPerson(\''+p.id+'\')"><i class="fas fa-plus" style="font-size:9px;"></i> Add</button>'+
  '</div>';
}

function buildSubtree(parentId) {
  var children = _persons
    .filter(function(p) {
      var matchesParent = (p.parentId === parentId);
      var isRootLevel = (parentId === null && (!p.parentId || p.parentId === 'null' || p.parentId === ''));
      return (matchesParent || isRootLevel) && p.status !== 'Inactive';
    })
    .sort(function(a, b) { return (a.order || 0) - (b.order || 0); });

  if (children.length === 0) return '';
  var html = '<ul>';
  children.forEach(function(p) {
    html += '<li>' + renderPersonBox(p) + buildSubtree(p.id) + '</li>';
  });
  html += '</ul>';
  return html;
}

function renderOrg(){
  var tree=document.getElementById('orgTree');
  var empty=document.getElementById('orgEmpty');
  var wrap=document.getElementById('orgWrap');
  var active=_persons.filter(function(p){return p.status!=='Inactive';});
  document.getElementById('orgCount').textContent=active.length+' personnel';

  if(active.length===0){
    wrap.style.display='none'; empty.style.display='block';
    return;
  }
  wrap.style.display='block'; empty.style.display='none';
  tree.innerHTML=buildSubtree(null);
}

function esc(s){return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');}

/* ════ PERSON MODAL ════ */
function fillParentSelect(selId){
  var el=document.getElementById('pParent');
  el.innerHTML='<option value="">— Root Level (Top of Chart) —</option>';
  _persons.filter(function(p){return p.id!==_editId;}).forEach(function(p){
    var o=document.createElement('option');
    o.value=p.id; o.textContent=p.name+' — '+p.role;
    if(p.id===selId) o.selected=true;
    el.appendChild(o);
  });
}
function fillDeptSelect(selId){
  var el=document.getElementById('pDept');
  el.innerHTML='<option value="">— General —</option>';
  _depts.forEach(function(d){
    var o=document.createElement('option');
    o.value=d.id; o.textContent=d.name;
    if(d.id===selId) o.selected=true;
    el.appendChild(o);
  });
}

function openAddPerson(parentId){
  _editId=null; _photoB64=null;
  _presetParentId=parentId;
  document.getElementById('personModalTitle').innerHTML='<i class="fas fa-user-plus" style="margin-right:7px;"></i>Add Person';
  document.getElementById('pName').value='';
  document.getElementById('pRole').value='';
  document.getElementById('pOrder').value='1';
  document.getElementById('pStatus').value='Active';
  resetPhotoUI();
  fillParentSelect(parentId||'');
  fillDeptSelect('');
  document.getElementById('personModal').style.display='flex';
  setTimeout(function(){document.getElementById('pName').focus();},60);
}
function openEditPerson(id){
  var p=_persons.find(function(x){return x.id===id;});if(!p)return;
  _editId=id; _photoB64=p.photo||null;
  document.getElementById('personModalTitle').innerHTML='<i class="fas fa-edit" style="margin-right:7px;"></i>Edit Person';
  document.getElementById('pName').value=p.name;
  document.getElementById('pRole').value=p.role;
  document.getElementById('pOrder').value=p.order||1;
  document.getElementById('pStatus').value=p.status||'Active';
  fillParentSelect(p.parentId||'');
  fillDeptSelect(p.deptId||'');
  if(p.photo){
    document.getElementById('pPhotoPreview').src=p.photo;
    document.getElementById('pPhotoPreview').style.display='block';
    document.getElementById('pPhotoPlaceholder').style.display='none';
    document.getElementById('pRemoveBtn').style.display='inline-flex';
  }else{resetPhotoUI();}
  document.getElementById('personModal').style.display='flex';
}
function closePersonModal(){document.getElementById('personModal').style.display='none';}

function resetPhotoUI(){
  document.getElementById('pPhotoPreview').style.display='none';
  document.getElementById('pPhotoPlaceholder').style.display='flex';
  document.getElementById('pRemoveBtn').style.display='none';
  document.getElementById('pPhotoInput').value='';
}
function pHandlePhoto(e){
  var f=e.target.files[0];if(!f)return;
  var r=new FileReader();
  r.onload=function(ev){
    _photoB64=ev.target.result;
    document.getElementById('pPhotoPreview').src=_photoB64;
    document.getElementById('pPhotoPreview').style.display='block';
    document.getElementById('pPhotoPlaceholder').style.display='none';
    document.getElementById('pRemoveBtn').style.display='inline-flex';
  };
  r.readAsDataURL(f);
}
function pRemovePhoto(){_photoB64=null;resetPhotoUI();document.getElementById('pPhotoInput').value='';}

function savePerson(){
  var name=document.getElementById('pName').value.trim();
  var role=document.getElementById('pRole').value.trim();
  var parentId=document.getElementById('pParent').value||null;
  var deptId=document.getElementById('pDept').value||null;
  var order=parseInt(document.getElementById('pOrder').value)||1;
  var status=document.getElementById('pStatus').value;
  if(!name||!role){showMsg('Name and Position are required.',false);return;}
  if(_editId){
    var p=_persons.find(function(x){return x.id===_editId;});
    if(p){p.name=name;p.role=role;p.parentId=parentId;p.deptId=deptId;p.order=order;p.status=status;if(_photoB64!==null)p.photo=_photoB64;}
    showMsg('Person updated.',true);
  }else{
    _persons.push({id:'p'+Date.now(),name:name,role:role,parentId:parentId,deptId:deptId,order:order,status:status,photo:_photoB64||null});
    showMsg('Person added.',true);
  }
  savePersons(_persons);closePersonModal();renderOrg();
}

function deletePersonById(id){
  var p=_persons.find(function(x){return x.id===id;});if(!p)return;
  var hasChildren=_persons.some(function(x){return x.parentId===id;});
  if(hasChildren&&!confirm('This person has subordinates. Delete anyway? Their boxes will move to root level.'))return;
  else if(!hasChildren&&!confirm('Delete '+p.name+'?'))return;
  // Move children to root
  _persons.forEach(function(x){if(x.parentId===id)x.parentId=null;});
  _persons=_persons.filter(function(x){return x.id!==id;});
  savePersons(_persons);showMsg(p.name+' removed.',true);renderOrg();
}

/* ════ UTILITIES ════ */
function closeModal(id){document.getElementById(id).style.display='none';}
function showMsg(txt,ok){
  var m=document.getElementById('saveMsg');
  m.className=ok?'alert-ok':'';
  m.style.cssText='display:block;margin-bottom:14px;'+(ok?'':'background:#fee2e2;border:1px solid #fecaca;color:#991b1b;padding:10px 14px;border-radius:7px;font-size:13px;');
  m.textContent=(ok?'✓ ':'')+txt;
  setTimeout(function(){m.style.display='none';},4000);
}
['infoModal','personModal'].forEach(function(id){
  document.getElementById(id).addEventListener('click',function(e){if(e.target===this)this.style.display='none';});
});

document.addEventListener('DOMContentLoaded',function(){
  _persons=loadPersons();_depts=loadDepts();renderOrg();
});
</script>
</body>
</html>
<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us | OSCA-CSWDO Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
<?php include 'layout/sidebar.php'; include 'layout/header.php'; ?>
<main id="mainContent">

  <div class="page-header" style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:12px;">
    <div>
      <h1 class="page-title">Contact Us</h1>
      <p class="page-sub">Office contact information and communication channels</p>
    </div>
    <button class="btn-primary" onclick="openEdit()">
      <i class="fas fa-edit"></i> Edit Contact Info
    </button>
  </div>

  <div id="saveMsg" style="display:none;margin-bottom:16px;"></div>

  <!-- Contact Cards -->
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:16px;margin-bottom:20px;">
    <?php
    $contacts = [
      ['fb_page',    'fab fa-facebook',  '#1d4ed8', '#dbeafe', 'Facebook Page',    'CSWDO Pagadian City Official'],
      ['email',      'fas fa-envelope',  '#dc2626', '#fee2e2', 'Email Address',    'cswdo.pagadian@gmail.com'],
      ['telephone',  'fas fa-phone',     '#16a34a', '#dcfce7', 'Telephone',        '(062) 215-3001'],
      ['phone',      'fas fa-mobile-alt','#ca8a04', '#fef9c3', 'Mobile Number',    '0917-123-4567'],
      ['address',    'fas fa-map-marker-alt','#7c3aed','#ede9fe','Office Address', 'City Hall Compound, Santiago Oloy St., Pagadian City, Zamboanga del Sur'],
      ['hours',      'fas fa-clock',     '#0891b2', '#cffafe', 'Office Hours',     'Monday – Friday, 8:00 AM – 5:00 PM (except holidays)'],
    ];
    foreach($contacts as $c): ?>
    <div class="card" style="display:flex;align-items:flex-start;gap:14px;">
      <div style="width:42px;height:42px;background:<?= $c[3] ?>;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <i class="<?= $c[1] ?>" style="color:<?= $c[2] ?>;font-size:17px;"></i>
      </div>
      <div style="min-width:0;">
        <div style="font-size:11px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px;"><?= $c[4] ?></div>
        <div id="disp_<?= $c[0] ?>" style="font-size:13px;color:#0f172a;font-weight:500;word-break:break-word;"><?= $c[5] ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Map placeholder -->
  <div class="card" style="padding:0;overflow:hidden;">
    <div style="background:#f8fafc;padding:14px 18px;border-bottom:1px solid #e2e8f0;">
      <span style="font-size:14px;font-weight:600;color:#0f172a;"><i class="fas fa-map" style="color:#1d4ed8;margin-right:8px;"></i>Office Location</span>
    </div>
    <div style="background:#e2e8f0;height:220px;display:flex;align-items:center;justify-content:center;">
      <div style="text-align:center;color:#64748b;">
        <i class="fas fa-map-marker-alt" style="font-size:32px;color:#1d4ed8;margin-bottom:8px;display:block;"></i>
        <div style="font-size:13px;font-weight:500;">City Hall Compound, Santiago Oloy St.</div>
        <div style="font-size:12px;">Pagadian City, Zamboanga del Sur 7016</div>
      </div>
    </div>
  </div>

</main>

<!-- Edit Modal -->
<div class="modal-bg" id="editModal">
  <div class="modal-box" style="max-width:560px;">
    <div class="modal-header">
      <h3><i class="fas fa-edit" style="margin-right:8px;"></i>Edit Contact Information</h3>
      <button onclick="closeEdit()">&times;</button>
    </div>
    <div class="modal-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div>
          <label class="form-label">Facebook Page</label>
          <input id="edit_fb_page" type="text" class="input-field" placeholder="Page name or URL">
        </div>
        <div>
          <label class="form-label">Email Address</label>
          <input id="edit_email" type="email" class="input-field" placeholder="office@example.gov.ph">
        </div>
        <div>
          <label class="form-label">Telephone</label>
          <input id="edit_telephone" type="text" class="input-field" placeholder="(062) XXX-XXXX">
        </div>
        <div>
          <label class="form-label">Mobile Number</label>
          <input id="edit_phone" type="text" class="input-field" placeholder="09XX-XXX-XXXX">
        </div>
        <div style="grid-column:span 2;">
          <label class="form-label">Office Address</label>
          <input id="edit_address" type="text" class="input-field">
        </div>
        <div style="grid-column:span 2;">
          <label class="form-label">Office Hours</label>
          <input id="edit_hours" type="text" class="input-field" placeholder="Mon–Fri, 8AM–5PM">
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn-secondary" onclick="closeEdit()">Cancel</button>
      <button class="btn-primary" onclick="saveContact()"><i class="fas fa-save"></i> Save Changes</button>
    </div>
  </div>
</div>

<script src="../assets/toggle.js"></script>
<script>
const fields = ['fb_page','email','telephone','phone','address','hours'];
function openEdit(){
  fields.forEach(f=>{
    const el = document.getElementById('edit_'+f);
    if(el) el.value = document.getElementById('disp_'+f).innerText;
  });
  document.getElementById('editModal').classList.add('open');
}
function closeEdit(){
  document.getElementById('editModal').classList.remove('open');
}
function saveContact(){
  fields.forEach(f=>{
    const val = document.getElementById('edit_'+f).value.trim();
    if(val) document.getElementById('disp_'+f).innerText = val;
  });
  const msg = document.getElementById('saveMsg');
  msg.className = 'alert-success';
  msg.textContent = '✓ Contact information updated successfully.';
  msg.style.display = 'block';
  closeEdit();
  setTimeout(()=>{ msg.style.display='none'; }, 4000);
}
</script>
</body>
</html>

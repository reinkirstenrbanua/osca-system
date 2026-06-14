<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Account | OSCA-CSWDO Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
<?php include 'layout/sidebar.php'; include 'layout/header.php'; ?>
<main id="mainContent">

  <div class="page-header">
    <h1 class="page-title">My Account</h1>
    <p class="page-sub">Your personal profile and account settings</p>
  </div>

  <div id="saveMsg" style="display:none;margin-bottom:16px;"></div>

  <div style="display:grid;grid-template-columns:280px 1fr;gap:20px;align-items:start;">

    <!-- Profile card -->
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
      <div style="background:linear-gradient(135deg,#1e3a5f,#1d4ed8);padding:28px 20px;text-align:center;">
        <div style="width:80px;height:80px;background:rgba(255,255,255,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;border:3px solid rgba(255,255,255,.4);">
          <i class="fas fa-user-shield" style="font-size:32px;color:#fff;"></i>
        </div>
        <div style="font-size:16px;font-weight:700;color:#fff;" id="profileName">Maria Corazon B. Alvarez</div>
        <div style="font-size:12px;color:rgba(255,255,255,.7);margin-top:4px;">Administrator</div>
      </div>
      <div style="padding:16px 20px;">
        <?php foreach([
          ['fas fa-id-badge','Employee ID','CSWDO-ADM-001'],
          ['fas fa-building','Office','CSWDO Pagadian City'],
          ['fas fa-map-marker-alt','City','Pagadian City, ZDS'],
          ['fas fa-calendar-alt','Member Since','January 2023'],
        ] as $i): ?>
        <div style="display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid #f1f5f9;font-size:12px;">
          <i class="<?= $i[0] ?>" style="color:#1d4ed8;width:14px;text-align:center;flex-shrink:0;"></i>
          <span style="color:#64748b;flex:1;"><?= $i[1] ?></span>
          <span style="color:#0f172a;font-weight:500;"><?= $i[2] ?></span>
        </div>
        <?php endforeach; ?>
        <div style="margin-top:14px;">
          <span class="badge badge-blue" style="font-size:12px;padding:4px 12px;">
            <i class="fas fa-check-circle" style="margin-right:4px;"></i> Active Account
          </span>
        </div>
      </div>
    </div>

    <!-- Edit panels -->
    <div style="display:flex;flex-direction:column;gap:16px;">

      <!-- Personal Information -->
      <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
        <div style="padding:16px 20px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:8px;">
          <i class="fas fa-user" style="color:#1d4ed8;font-size:13px;"></i>
          <span style="font-size:14px;font-weight:700;color:#0f172a;">Personal Information</span>
        </div>
        <div style="padding:20px;">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
            <div>
              <label class="form-label">First Name</label>
              <input id="pi_fname" type="text" class="input-field" value="Maria Corazon">
            </div>
            <div>
              <label class="form-label">Last Name</label>
              <input id="pi_lname" type="text" class="input-field" value="Alvarez">
            </div>
            <div>
              <label class="form-label">Middle Name</label>
              <input id="pi_mname" type="text" class="input-field" value="Bernardo">
            </div>
            <div>
              <label class="form-label">Suffix</label>
              <input id="pi_suffix" type="text" class="input-field" placeholder="Jr., Sr., III…" value="">
            </div>
            <div>
              <label class="form-label">Position / Title</label>
              <input id="pi_position" type="text" class="input-field" value="City Social Welfare and Development Officer">
            </div>
            <div>
              <label class="form-label">Contact Number</label>
              <input id="pi_contact" type="text" class="input-field" value="0917-456-7890">
            </div>
          </div>
          <div style="margin-top:14px;display:flex;justify-content:flex-end;">
            <button class="btn-primary" onclick="savePersonal()">
              <i class="fas fa-save"></i> Save Changes
            </button>
          </div>
        </div>
      </div>

      <!-- Account Credentials -->
      <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
        <div style="padding:16px 20px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:8px;">
          <i class="fas fa-key" style="color:#ca8a04;font-size:13px;"></i>
          <span style="font-size:14px;font-weight:700;color:#0f172a;">Account Credentials</span>
        </div>
        <div style="padding:20px;">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
            <div>
              <label class="form-label">Username</label>
              <input id="ac_username" type="text" class="input-field" value="admin_alvarez">
            </div>
            <div>
              <label class="form-label">Email Address</label>
              <input id="ac_email" type="email" class="input-field" value="cora.alvarez@pagadian.gov.ph">
            </div>
          </div>
          <div style="margin-top:14px;display:flex;justify-content:flex-end;">
            <button class="btn-primary" onclick="saveCredentials()">
              <i class="fas fa-save"></i> Update Credentials
            </button>
          </div>
        </div>
      </div>

      <!-- Change Password -->
      <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
        <div style="padding:16px 20px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:8px;">
          <i class="fas fa-lock" style="color:#dc2626;font-size:13px;"></i>
          <span style="font-size:14px;font-weight:700;color:#0f172a;">Change Password</span>
        </div>
        <div style="padding:20px;">
          <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;">
            <div>
              <label class="form-label">Current Password</label>
              <div style="position:relative;">
                <input id="pw_current" type="password" class="input-field" placeholder="Current password" style="padding-right:36px;">
                <button onclick="togglePw('pw_current')" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;font-size:13px;">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>
            <div>
              <label class="form-label">New Password</label>
              <div style="position:relative;">
                <input id="pw_new" type="password" class="input-field" placeholder="New password" style="padding-right:36px;">
                <button onclick="togglePw('pw_new')" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;font-size:13px;">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>
            <div>
              <label class="form-label">Confirm New Password</label>
              <div style="position:relative;">
                <input id="pw_confirm" type="password" class="input-field" placeholder="Re-enter new password" style="padding-right:36px;">
                <button onclick="togglePw('pw_confirm')" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;font-size:13px;">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>
          </div>
          <div style="margin-top:6px;">
            <p style="font-size:11px;color:#94a3b8;">Password must be at least 8 characters and include a number.</p>
          </div>
          <div style="margin-top:10px;display:flex;justify-content:flex-end;">
            <button class="btn-primary" onclick="changePassword()">
              <i class="fas fa-lock"></i> Change Password
            </button>
          </div>
        </div>
      </div>

    </div>
  </div>

</main>
<script src="../assets/toggle.js"></script>
<script>
function showMsg(text, ok){
  const m = document.getElementById('saveMsg');
  m.className = ok ? 'alert-success' : 'alert-error';
  m.textContent = text;
  m.style.display = 'block';
  window.scrollTo({top:0,behavior:'smooth'});
  setTimeout(()=>{ m.style.display='none'; }, 4000);
}
function savePersonal(){
  const fn = document.getElementById('pi_fname').value.trim();
  const ln = document.getElementById('pi_lname').value.trim();
  if(!fn||!ln){ showMsg('First and last name are required.',false); return; }
  document.getElementById('profileName').textContent = fn+' '+ln;
  showMsg('✓ Personal information updated successfully.', true);
}
function saveCredentials(){
  const u = document.getElementById('ac_username').value.trim();
  const e = document.getElementById('ac_email').value.trim();
  if(!u||!e){ showMsg('Username and email are required.',false); return; }
  showMsg('✓ Account credentials updated successfully.', true);
}
function changePassword(){
  const cur = document.getElementById('pw_current').value;
  const nw  = document.getElementById('pw_new').value;
  const con = document.getElementById('pw_confirm').value;
  if(!cur||!nw||!con){ showMsg('All password fields are required.',false); return; }
  if(nw.length < 8){ showMsg('New password must be at least 8 characters.',false); return; }
  if(nw !== con){ showMsg('New passwords do not match.',false); return; }
  document.getElementById('pw_current').value='';
  document.getElementById('pw_new').value='';
  document.getElementById('pw_confirm').value='';
  showMsg('✓ Password changed successfully.', true);
}
function togglePw(id){
  const inp = document.getElementById(id);
  inp.type = inp.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>

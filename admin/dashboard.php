<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard | OSCA-CSWDO Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
<?php include 'layout/sidebar.php'; include 'layout/header.php'; ?>
<main id="mainContent">

  <!-- Welcome Banner -->
  <div style="background:linear-gradient(120deg,#1e3a5f 0%,#1d4ed8 60%,#3b82f6 100%);border-radius:14px;padding:28px 32px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
    <div>
      <div style="font-size:11px;font-weight:600;color:rgba(255,255,255,.6);letter-spacing:.08em;text-transform:uppercase;margin-bottom:6px;">
        <?php echo date('l, F j, Y'); ?>
      </div>
      <h2 style="font-size:22px;font-weight:700;color:#fff;margin:0 0 6px;">
        Good <?php echo (date('H')<12)?'Morning':((date('H')<18)?'Afternoon':'Evening') ?>, Administrator 👋
      </h2>
      <p style="font-size:13px;color:rgba(255,255,255,.7);margin:0;">
        Here's your system overview for today — OSCA-CSWDO Pagadian City
      </p>
    </div>
    <div style="display:flex;gap:12px;">
      <div style="background:rgba(255,255,255,.12);border-radius:10px;padding:14px 20px;text-align:center;min-width:80px;">
        <div style="font-size:24px;font-weight:700;color:#fff;">1,622</div>
        <div style="font-size:10px;color:rgba(255,255,255,.65);font-weight:500;text-transform:uppercase;letter-spacing:.05em;">Total<br>Beneficiaries</div>
      </div>
      <div style="background:rgba(255,255,255,.12);border-radius:10px;padding:14px 20px;text-align:center;min-width:80px;">
        <div style="font-size:24px;font-weight:700;color:#fbbf24;">43</div>
        <div style="font-size:10px;color:rgba(255,255,255,.65);font-weight:500;text-transform:uppercase;letter-spacing:.05em;">Pending<br>Requests</div>
      </div>
    </div>
  </div>

  <!-- Stat Cards -->
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px;margin-bottom:24px;">
    <?php
    $stats = [
      ['1,248','Registered Senior Citizens','fas fa-user-friends','#1d4ed8','#dbeafe','#eff6ff'],
      ['374',  'Registered PWDs',            'fas fa-wheelchair',  '#16a34a','#dcfce7','#f0fdf4'],
      ['18',   'Active Benefits & Services', 'fas fa-file-alt',    '#ca8a04','#fef9c3','#fefce8'],
      ['346',  'Benefits Released (2025)',   'fas fa-box-open',    '#7c3aed','#ede9fe','#faf5ff'],
      ['43',   'Pending Requests',           'fas fa-hourglass-half','#dc2626','#fee2e2','#fff1f2'],
      ['5',    'System Users',               'fas fa-users-cog',   '#0891b2','#cffafe','#ecfeff'],
    ];
    foreach($stats as $s): ?>
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:18px 20px;display:flex;align-items:center;gap:14px;">
      <div style="width:46px;height:46px;background:<?= $s[2+2] ?>;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;border:1px solid <?= $s[3] ?>22;">
        <i class="<?= $s[2] ?>" style="color:<?= $s[3] ?>;font-size:18px;"></i>
      </div>
      <div>
        <div style="font-size:24px;font-weight:700;color:#0f172a;line-height:1;"><?= $s[0] ?></div>
        <div style="font-size:11px;color:#64748b;font-weight:500;margin-top:4px;"><?= $s[1] ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Two column layout -->
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px;">

    <!-- Recent Requests -->
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
      <div style="padding:16px 18px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
        <span style="font-size:14px;font-weight:700;color:#0f172a;display:flex;align-items:center;gap:8px;">
          <i class="fas fa-inbox" style="color:#1d4ed8;font-size:13px;"></i> Recent Requests
        </span>
        <a href="requests.php" style="font-size:12px;color:#1d4ed8;text-decoration:none;font-weight:500;">View all →</a>
      </div>
      <table class="tbl">
        <thead><tr><th>Request No.</th><th>Beneficiary</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach([
            ['REQ-2025-00043','Bantilan, Rosa L.','Pending','badge-yellow'],
            ['REQ-2025-00042','Cruz, Marilou B.','Approved','badge-green'],
            ['REQ-2025-00041','Vidal, Carmelita A.','Pending','badge-yellow'],
            ['REQ-2025-00040','Quimno, Ernesto V.','Released','badge-blue'],
            ['REQ-2025-00039','Solis, Domingo T.','Denied','badge-red'],
          ] as $r): ?>
          <tr>
            <td style="font-weight:500;color:#1d4ed8;font-size:12px;"><?= $r[0] ?></td>
            <td style="font-size:13px;"><?= $r[1] ?></td>
            <td><span class="badge <?= $r[3] ?>"><?= $r[2] ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Recently Registered -->
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
      <div style="padding:16px 18px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
        <span style="font-size:14px;font-weight:700;color:#0f172a;display:flex;align-items:center;gap:8px;">
          <i class="fas fa-user-plus" style="color:#16a34a;font-size:13px;"></i> Newly Registered
        </span>
        <a href="senior_citizens.php" style="font-size:12px;color:#1d4ed8;text-decoration:none;font-weight:500;">View all →</a>
      </div>
      <table class="tbl">
        <thead><tr><th>OSCA ID</th><th>Name</th><th>Barangay</th></tr></thead>
        <tbody>
          <?php foreach([
            ['OSCA-2025-1248','Vidal, Carmelita A.','Buenavista'],
            ['OSCA-2025-1247','Montoya, Rodrigo S.','Sta. Maria'],
            ['OSCA-2025-1246','Lim, Adoracion T.','Tiguma'],
            ['OSCA-2025-1245','Daquigan, Jose F.','Dao'],
            ['OSCA-2025-1244','Señon, Natividad C.','Balangasan'],
          ] as $r): ?>
          <tr>
            <td style="font-weight:500;color:#1d4ed8;font-size:12px;"><?= $r[0] ?></td>
            <td style="font-size:13px;"><?= $r[1] ?></td>
            <td style="font-size:13px;color:#64748b;"><?= $r[2] ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div>

  <!-- Bottom row -->
  <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:18px;">

    <!-- Notice Board -->
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
      <div style="padding:14px 18px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:8px;">
        <i class="fas fa-bullhorn" style="color:#ca8a04;font-size:13px;"></i>
        <span style="font-size:14px;font-weight:700;color:#0f172a;">Announcements</span>
      </div>
      <div style="padding:12px 16px;">
        <?php foreach([
          ['Jan 20','Pension distribution for Q1 2025 is now open.','badge-yellow'],
          ['Jan 15','New batch of PWD assistive devices received.','badge-blue'],
          ['Jan 10','Skills training program starts Feb 3, 2025.','badge-green'],
          ['Jan 5', 'Office closed: Rizal Day (Dec 30) make-up.','badge-gray'],
        ] as $n): ?>
        <div style="display:flex;gap:10px;padding:8px 0;border-bottom:1px solid #f8fafc;">
          <div style="font-size:10px;color:#94a3b8;font-weight:600;white-space:nowrap;padding-top:2px;"><?= $n[0] ?></div>
          <div style="font-size:12px;color:#374151;line-height:1.5;"><?= $n[1] ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Request Status Breakdown -->
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
      <div style="padding:14px 18px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:8px;">
        <i class="fas fa-chart-pie" style="color:#7c3aed;font-size:13px;"></i>
        <span style="font-size:14px;font-weight:700;color:#0f172a;">Request Status</span>
      </div>
      <div style="padding:16px 18px;">
        <?php foreach([
          ['Pending',  43, '#f59e0b', '#fef9c3'],
          ['Approved', 87, '#16a34a', '#dcfce7'],
          ['Released',204, '#1d4ed8', '#dbeafe'],
          ['Denied',   12, '#dc2626', '#fee2e2'],
        ] as $item):
          $total = 346;
          $pct = round($item[1]/$total*100);
        ?>
        <div style="margin-bottom:12px;">
          <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px;">
            <span style="font-weight:500;color:#374151;"><?= $item[0] ?></span>
            <span style="color:#64748b;"><?= $item[1] ?> <span style="color:#94a3b8;">(<?= $pct ?>%)</span></span>
          </div>
          <div style="height:7px;background:#f1f5f9;border-radius:99px;overflow:hidden;">
            <div style="height:100%;width:<?= $pct ?>%;background:<?= $item[2] ?>;border-radius:99px;transition:width .4s;"></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- System Info -->
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
      <div style="padding:14px 18px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:8px;">
        <i class="fas fa-server" style="color:#0891b2;font-size:13px;"></i>
        <span style="font-size:14px;font-weight:700;color:#0f172a;">System Info</span>
      </div>
      <div style="padding:14px 18px;">
        <?php foreach([
          ['System','OSCA-CSWDO Management System'],
          ['Version','1.0.0'],
          ['Office','CSWDO Pagadian City'],
          ['Logged in as','Administrator'],
          ['PHP Version', phpversion()],
          ['Date Today', date('F j, Y')],
        ] as $info): ?>
        <div style="display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid #f8fafc;font-size:12px;">
          <span style="color:#64748b;font-weight:500;"><?= $info[0] ?></span>
          <span style="color:#0f172a;font-weight:500;text-align:right;max-width:55%;"><?= $info[1] ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>

</main>
<script src="../assets/toggle.js"></script>
</body>
</html>

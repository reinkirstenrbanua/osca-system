<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Generate Report | Social Work Office</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    .report-card {
      transition: all 0.3s ease;
    }
    .report-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
    }
    .print-hide {
      transition: all 0.2s;
    }
    @media print {
      .print-hide {
        display: none !important;
      }
      body {
        background: white;
        padding: 20px;
      }
      .report-container {
        box-shadow: none;
        margin: 0;
        padding: 0;
      }
    }
  </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100">

<?php include 'layout/sidebar.php'; ?>
<?php include 'layout/header.php'; ?>

<main id="mainContent" class="pt-20 p-6 transition-all duration-300">
  
  <!-- Page Header -->
  <div class="mb-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-800">Generate Reports</h1>
        <p class="text-gray-600 mt-1">Create and export comprehensive reports on senior citizens, PWDs, benefits, and claims</p>
      </div>
      <div class="mt-4 md:mt-0 flex gap-3">
        <button onclick="window.print()" 
                class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition shadow-md flex items-center print-hide">
          <i class="fas fa-print mr-2"></i> Print Report
        </button>
        <button onclick="exportToPDF()" 
                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition shadow-md flex items-center print-hide">
          <i class="fas fa-file-pdf mr-2"></i> Export PDF
        </button>
      </div>
    </div>
  </div>

  <!-- Report Configuration Panel -->
  <div class="bg-white rounded-xl shadow-md p-6 mb-6 print-hide">
    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
      <i class="fas fa-sliders-h text-blue-600"></i> Report Configuration
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Report Type</label>
        <select id="reportType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          <option value="summary">Executive Summary</option>
          <option value="seniors">Senior Citizens Report</option>
          <option value="pwd">PWD Report</option>
          <option value="benefits">Benefits Distribution Report</option>
          <option value="claims">Claims & Disbursement Report</option>
          <option value="evaluations">Evaluation Report</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Start Date</label>
        <input type="month" id="startMonth" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" value="2024-01">
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">End Date</label>
        <input type="month" id="endMonth" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" value="2025-03">
      </div>
      <div class="flex items-end">
        <button id="generateReportBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition flex items-center justify-center gap-2">
          <i class="fas fa-chart-line"></i> Generate Report
        </button>
      </div>
    </div>
  </div>

  <!-- Report Content Area -->
  <div id="reportContent" class="bg-white rounded-xl shadow-md overflow-hidden">
    <!-- Dynamic report content will be loaded here -->
  </div>

</main>

<script src="../assets/toggle.js"></script>

<script>
  // Sample Data for Reports
  const reportData = {
    seniors: [
      { name: "Maria C. Santos", age: 70, gender: "Female", civil_status: "Married", registration_date: "2024-01-15", status: "Active", benefits_received: 3 },
      { name: "Jose M. Reyes", age: 72, gender: "Male", civil_status: "Widowed", registration_date: "2024-01-16", status: "Active", benefits_received: 2 },
      { name: "Elena G. Cruz", age: 66, gender: "Female", civil_status: "Single", registration_date: "2024-01-17", status: "Active", benefits_received: 4 },
      { name: "Ramon D. Garcia", age: 82, gender: "Male", civil_status: "Married", registration_date: "2024-01-18", status: "Active", benefits_received: 1 },
      { name: "Teresa R. Lopez", age: 69, gender: "Female", civil_status: "Widowed", registration_date: "2024-01-19", status: "Active", benefits_received: 2 },
      { name: "Manuel V. Fernandez", age: 76, gender: "Male", civil_status: "Married", registration_date: "2024-01-20", status: "Active", benefits_received: 3 },
      { name: "Ana L. Mendoza", age: 65, gender: "Female", civil_status: "Married", registration_date: "2024-01-21", status: "Active", benefits_received: 4 },
      { name: "Antonio S. Villanueva", age: 79, gender: "Male", civil_status: "Widowed", registration_date: "2024-01-22", status: "Active", benefits_received: 2 },
      { name: "Luz M. Torres", age: 73, gender: "Female", civil_status: "Single", registration_date: "2024-01-23", status: "Active", benefits_received: 1 },
      { name: "Rosa C. Aquino", age: 68, gender: "Female", civil_status: "Married", registration_date: "2024-01-24", status: "Active", benefits_received: 3 }
    ],
    pwd: [
      { name: "Maria C. Santos", age: 40, gender: "Female", disability_type: "Physical Disability", registration_date: "2024-01-15", status: "Active" },
      { name: "Jose M. Reyes", age: 47, gender: "Male", disability_type: "Visual Impairment", registration_date: "2024-01-16", status: "Active" },
      { name: "Elena G. Cruz", age: 33, gender: "Female", disability_type: "Hearing Impairment", registration_date: "2024-01-17", status: "Active" },
      { name: "Ramon D. Garcia", age: 42, gender: "Male", disability_type: "Intellectual Disability", registration_date: "2024-01-18", status: "Inactive" },
      { name: "Teresa R. Lopez", age: 36, gender: "Female", disability_type: "Psychosocial Disability", registration_date: "2024-01-19", status: "Active" },
      { name: "Manuel V. Fernandez", age: 49, gender: "Male", disability_type: "Physical Disability", registration_date: "2024-01-20", status: "Active" },
      { name: "Ana L. Mendoza", age: 29, gender: "Female", disability_type: "Multiple Disabilities", registration_date: "2024-01-21", status: "Active" }
    ],
    claims: [
      { claim_id: "CLM-2025-0001", beneficiary: "Maria C. Santos", type: "Senior", benefit: "Medical Assistance", amount: 15000, date: "2025-01-15", status: "Approved" },
      { claim_id: "CLM-2025-0002", beneficiary: "Maria C. Santos", type: "PWD", benefit: "Assistive Devices", amount: 10000, date: "2025-01-18", status: "Approved" },
      { claim_id: "CLM-2025-0003", beneficiary: "Jose M. Reyes", type: "Senior", benefit: "Social Pension", amount: 500, date: "2025-01-20", status: "Approved" },
      { claim_id: "CLM-2025-0004", beneficiary: "Jose M. Reyes", type: "PWD", benefit: "Financial Aid", amount: 2000, date: "2025-01-22", status: "Approved" },
      { claim_id: "CLM-2025-0005", beneficiary: "Elena G. Cruz", type: "Senior", benefit: "Food Package", amount: 1500, date: "2025-02-05", status: "Approved" },
      { claim_id: "CLM-2025-0006", beneficiary: "Ramon D. Garcia", type: "Senior", benefit: "Medical Assistance", amount: 15000, date: "2025-02-10", status: "Approved" }
    ],
    benefits: [
      { name: "Medical Assistance", beneficiaries: 245, budget: 750000, disbursed: 450000 },
      { name: "Financial Aid", beneficiaries: 520, budget: 1500000, disbursed: 890000 },
      { name: "Food Package", beneficiaries: 623, budget: 800000, disbursed: 620000 },
      { name: "Social Pension", beneficiaries: 876, budget: 2000000, disbursed: 1870000 },
      { name: "Assistive Devices", beneficiaries: 178, budget: 400000, disbursed: 310000 }
    ]
  };

  let currentChart = null;

  function generateReport() {
    const reportType = document.getElementById('reportType').value;
    const startMonth = document.getElementById('startMonth').value;
    const endMonth = document.getElementById('endMonth').value;
    
    let html = '';
    
    switch(reportType) {
      case 'summary':
        html = generateSummaryReport(startMonth, endMonth);
        break;
      case 'seniors':
        html = generateSeniorsReport();
        break;
      case 'pwd':
        html = generatePWDReport();
        break;
      case 'benefits':
        html = generateBenefitsReport();
        break;
      case 'claims':
        html = generateClaimsReport(startMonth, endMonth);
        break;
      case 'evaluations':
        html = generateEvaluationsReport();
        break;
      default:
        html = generateSummaryReport(startMonth, endMonth);
    }
    
    document.getElementById('reportContent').innerHTML = html;
    
    // Initialize charts after content is loaded
    if (reportType === 'summary' || reportType === 'benefits') {
      setTimeout(initializeCharts, 100);
    }
  }

  function generateSummaryReport(startMonth, endMonth) {
    const totalSeniors = reportData.seniors.length;
    const totalPWD = reportData.pwd.length;
    const totalBeneficiaries = totalSeniors + totalPWD;
    const totalClaims = reportData.claims.length;
    const totalAmount = reportData.claims.reduce((sum, c) => sum + c.amount, 0);
    const approvedClaims = reportData.claims.filter(c => c.status === 'Approved').length;
    
    const maleSeniors = reportData.seniors.filter(s => s.gender === 'Male').length;
    const femaleSeniors = reportData.seniors.filter(s => s.gender === 'Female').length;
    const malePWD = reportData.pwd.filter(p => p.gender === 'Male').length;
    const femalePWD = reportData.pwd.filter(p => p.gender === 'Female').length;
    
    const activeSeniors = reportData.seniors.filter(s => s.status === 'Active').length;
    const activePWD = reportData.pwd.filter(p => p.status === 'Active').length;
    
    return `
      <div class="p-6 report-container">
        <!-- Report Header -->
        <div class="text-center mb-8 border-b pb-4">
          <h1 class="text-2xl font-bold text-gray-800">SOCIAL WORK OFFICE</h1>
          <h2 class="text-xl font-semibold text-gray-700">Executive Summary Report</h2>
          <p class="text-gray-500 mt-2">Period: ${formatMonth(startMonth)} - ${formatMonth(endMonth)}</p>
          <p class="text-gray-500">Generated: ${new Date().toLocaleString()}</p>
        </div>
        
        <!-- Key Metrics -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
          <div class="bg-blue-50 rounded-lg p-4 text-center">
            <p class="text-xs text-gray-600">Total Beneficiaries</p>
            <p class="text-3xl font-bold text-blue-600">${totalBeneficiaries}</p>
            <p class="text-xs text-gray-500">Seniors: ${totalSeniors} | PWDs: ${totalPWD}</p>
          </div>
          <div class="bg-green-50 rounded-lg p-4 text-center">
            <p class="text-xs text-gray-600">Total Claims</p>
            <p class="text-3xl font-bold text-green-600">${totalClaims}</p>
            <p class="text-xs text-gray-500">Approved: ${approvedClaims}</p>
          </div>
          <div class="bg-purple-50 rounded-lg p-4 text-center">
            <p class="text-xs text-gray-600">Total Disbursement</p>
            <p class="text-3xl font-bold text-purple-600">₱${totalAmount.toLocaleString()}</p>
          </div>
          <div class="bg-orange-50 rounded-lg p-4 text-center">
            <p class="text-xs text-gray-600">Active Beneficiaries</p>
            <p class="text-3xl font-bold text-orange-600">${activeSeniors + activePWD}</p>
            <p class="text-xs text-gray-500">Seniors: ${activeSeniors} | PWDs: ${activePWD}</p>
          </div>
        </div>
        
        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
          <div class="border rounded-lg p-4">
            <h3 class="font-semibold text-gray-800 mb-4">Beneficiary Distribution by Type</h3>
            <canvas id="beneficiaryChart" height="200"></canvas>
          </div>
          <div class="border rounded-lg p-4">
            <h3 class="font-semibold text-gray-800 mb-4">Gender Distribution</h3>
            <canvas id="genderChart" height="200"></canvas>
          </div>
        </div>
        
        <!-- Seniors Summary Table -->
        <div class="mb-8">
          <h3 class="font-semibold text-gray-800 mb-3">Senior Citizens Summary</h3>
          <table class="min-w-full border">
            <thead class="bg-gray-50">
              <tr><th class="px-4 py-2 text-left text-xs">Age Group</th><th class="px-4 py-2 text-center text-xs">Male</th><th class="px-4 py-2 text-center text-xs">Female</th><th class="px-4 py-2 text-center text-xs">Total</th></tr>
            </thead>
            <tbody>
              <tr class="border-b"><td class="px-4 py-2 text-sm">60-70</td><td class="px-4 py-2 text-center">${reportData.seniors.filter(s => s.age >= 60 && s.age <= 70 && s.gender === 'Male').length}</td><td class="px-4 py-2 text-center">${reportData.seniors.filter(s => s.age >= 60 && s.age <= 70 && s.gender === 'Female').length}</td><td class="px-4 py-2 text-center font-bold">${reportData.seniors.filter(s => s.age >= 60 && s.age <= 70).length}</td></tr>
              <tr class="border-b"><td class="px-4 py-2 text-sm">71-80</td><td class="px-4 py-2 text-center">${reportData.seniors.filter(s => s.age >= 71 && s.age <= 80 && s.gender === 'Male').length}</td><td class="px-4 py-2 text-center">${reportData.seniors.filter(s => s.age >= 71 && s.age <= 80 && s.gender === 'Female').length}</td><td class="px-4 py-2 text-center font-bold">${reportData.seniors.filter(s => s.age >= 71 && s.age <= 80).length}</td></tr>
              <tr><td class="px-4 py-2 text-sm">80+</td><td class="px-4 py-2 text-center">${reportData.seniors.filter(s => s.age >= 81 && s.gender === 'Male').length}</td><td class="px-4 py-2 text-center">${reportData.seniors.filter(s => s.age >= 81 && s.gender === 'Female').length}</td><td class="px-4 py-2 text-center font-bold">${reportData.seniors.filter(s => s.age >= 81).length}</td></tr>
            </tbody>
           </table>
        </div>
        
        <!-- Footer -->
        <div class="text-center text-xs text-gray-400 border-t pt-4 mt-4">
          <p>This is a system-generated report. For inquiries, please contact the Social Work Office.</p>
        </div>
      </div>
    `;
  }

  function generateSeniorsReport() {
    const total = reportData.seniors.length;
    const male = reportData.seniors.filter(s => s.gender === 'Male').length;
    const female = reportData.seniors.filter(s => s.gender === 'Female').length;
    const avgAge = Math.round(reportData.seniors.reduce((sum, s) => sum + s.age, 0) / total);
    
    return `
      <div class="p-6">
        <div class="text-center mb-6 border-b pb-4">
          <h1 class="text-2xl font-bold text-gray-800">Senior Citizens Report</h1>
          <p class="text-gray-500">Generated: ${new Date().toLocaleString()}</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
          <div class="bg-blue-50 p-3 rounded text-center"><p class="text-xs">Total Seniors</p><p class="text-2xl font-bold">${total}</p></div>
          <div class="bg-emerald-50 p-3 rounded text-center"><p class="text-xs">Male</p><p class="text-2xl font-bold">${male}</p></div>
          <div class="bg-purple-50 p-3 rounded text-center"><p class="text-xs">Female</p><p class="text-2xl font-bold">${female}</p></div>
          <div class="bg-orange-50 p-3 rounded text-center"><p class="text-xs">Average Age</p><p class="text-2xl font-bold">${avgAge}</p></div>
        </div>
        
        <table class="min-w-full border">
          <thead class="bg-gray-50"><tr><th class="px-4 py-2 text-left">Name</th><th class="px-4 py-2 text-left">Age</th><th class="px-4 py-2 text-left">Gender</th><th class="px-4 py-2 text-left">Civil Status</th><th class="px-4 py-2 text-left">Benefits</th></tr></thead>
          <tbody>
            ${reportData.seniors.map(s => `<tr class="border-b"><td class="px-4 py-2">${s.name}</td><td class="px-4 py-2">${s.age}</td><td class="px-4 py-2">${s.gender}</td><td class="px-4 py-2">${s.civil_status}</td><td class="px-4 py-2">${s.benefits_received}</td></tr>`).join('')}
          </tbody>
        </table>
      </div>
    `;
  }

  function generatePWDReport() {
    const total = reportData.pwd.length;
    const byType = {};
    reportData.pwd.forEach(p => { byType[p.disability_type] = (byType[p.disability_type] || 0) + 1; });
    
    return `
      <div class="p-6">
        <div class="text-center mb-6 border-b pb-4">
          <h1 class="text-2xl font-bold text-gray-800">Persons with Disability (PWD) Report</h1>
          <p class="text-gray-500">Generated: ${new Date().toLocaleString()}</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
          <div class="bg-blue-50 p-3 rounded text-center"><p class="text-xs">Total PWDs</p><p class="text-2xl font-bold">${total}</p></div>
          <div class="bg-emerald-50 p-3 rounded text-center"><p class="text-xs">Male</p><p class="text-2xl font-bold">${reportData.pwd.filter(p => p.gender === 'Male').length}</p></div>
          <div class="bg-purple-50 p-3 rounded text-center"><p class="text-xs">Female</p><p class="text-2xl font-bold">${reportData.pwd.filter(p => p.gender === 'Female').length}</p></div>
        </div>
        
        <h3 class="font-semibold mb-3">Disability Type Distribution</h3>
        <table class="min-w-full border mb-6">
          <thead class="bg-gray-50"><tr><th class="px-4 py-2 text-left">Disability Type</th><th class="px-4 py-2 text-center">Count</th></tr></thead>
          <tbody>
            ${Object.entries(byType).map(([type, count]) => `<tr class="border-b"><td class="px-4 py-2">${type}</td><td class="px-4 py-2 text-center">${count}</td></tr>`).join('')}
          </tbody>
        </table>
        
        <h3 class="font-semibold mb-3">Registered PWDs List</h3>
        <table class="min-w-full border">
          <thead class="bg-gray-50"><tr><th class="px-4 py-2 text-left">Name</th><th class="px-4 py-2 text-left">Age</th><th class="px-4 py-2 text-left">Disability Type</th><th class="px-4 py-2 text-left">Status</th></tr></thead>
          <tbody>
            ${reportData.pwd.map(p => `<tr class="border-b"><td class="px-4 py-2">${p.name}</td><td class="px-4 py-2">${p.age}</td><td class="px-4 py-2">${p.disability_type}</td><td class="px-4 py-2"><span class="px-2 py-1 text-xs rounded-full ${p.status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'}">${p.status}</span></td></tr>`).join('')}
          </tbody>
        </table>
      </div>
    `;
  }

  function generateBenefitsReport() {
    const totalBudget = reportData.benefits.reduce((sum, b) => sum + b.budget, 0);
    const totalDisbursed = reportData.benefits.reduce((sum, b) => sum + b.disbursed, 0);
    const utilization = ((totalDisbursed / totalBudget) * 100).toFixed(1);
    
    return `
      <div class="p-6">
        <div class="text-center mb-6 border-b pb-4">
          <h1 class="text-2xl font-bold text-gray-800">Benefits Distribution Report</h1>
          <p class="text-gray-500">Generated: ${new Date().toLocaleString()}</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
          <div class="bg-blue-50 p-3 rounded text-center"><p class="text-xs">Total Budget</p><p class="text-2xl font-bold">₱${totalBudget.toLocaleString()}</p></div>
          <div class="bg-green-50 p-3 rounded text-center"><p class="text-xs">Total Disbursed</p><p class="text-2xl font-bold">₱${totalDisbursed.toLocaleString()}</p></div>
          <div class="bg-purple-50 p-3 rounded text-center"><p class="text-xs">Utilization Rate</p><p class="text-2xl font-bold">${utilization}%</p></div>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
          <div class="border rounded-lg p-4">
            <h3 class="font-semibold text-gray-800 mb-4">Budget vs Disbursement</h3>
            <canvas id="budgetChart" height="250"></canvas>
          </div>
          <div class="border rounded-lg p-4">
            <h3 class="font-semibold text-gray-800 mb-4">Beneficiaries per Benefit Type</h3>
            <canvas id="beneficiariesChart" height="250"></canvas>
          </div>
        </div>
        
        <h3 class="font-semibold mb-3">Benefits Summary Table</h3>
        <table class="min-w-full border">
          <thead class="bg-gray-50"><tr><th class="px-4 py-2 text-left">Benefit Type</th><th class="px-4 py-2 text-center">Beneficiaries</th><th class="px-4 py-2 text-right">Budget</th><th class="px-4 py-2 text-right">Disbursed</th><th class="px-4 py-2 text-right">Remaining</th></tr></thead>
          <tbody>
            ${reportData.benefits.map(b => `
              <tr class="border-b"><td class="px-4 py-2">${b.name}</td><td class="px-4 py-2 text-center">${b.beneficiaries}</td><td class="px-4 py-2 text-right">₱${b.budget.toLocaleString()}</td><td class="px-4 py-2 text-right">₱${b.disbursed.toLocaleString()}</td><td class="px-4 py-2 text-right">₱${(b.budget - b.disbursed).toLocaleString()}</td></tr>
            `).join('')}
          </tbody>
        </table>
      </div>
    `;
  }

  function generateClaimsReport(startMonth, endMonth) {
    const totalClaims = reportData.claims.length;
    const totalAmount = reportData.claims.reduce((sum, c) => sum + c.amount, 0);
    const seniorClaims = reportData.claims.filter(c => c.type === 'Senior').length;
    const pwdClaims = reportData.claims.filter(c => c.type === 'PWD').length;
    
    return `
      <div class="p-6">
        <div class="text-center mb-6 border-b pb-4">
          <h1 class="text-2xl font-bold text-gray-800">Claims & Disbursement Report</h1>
          <p class="text-gray-500">Period: ${formatMonth(startMonth)} - ${formatMonth(endMonth)}</p>
          <p class="text-gray-500">Generated: ${new Date().toLocaleString()}</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
          <div class="bg-blue-50 p-3 rounded text-center"><p class="text-xs">Total Claims</p><p class="text-2xl font-bold">${totalClaims}</p></div>
          <div class="bg-green-50 p-3 rounded text-center"><p class="text-xs">Total Amount</p><p class="text-2xl font-bold">₱${totalAmount.toLocaleString()}</p></div>
          <div class="bg-emerald-50 p-3 rounded text-center"><p class="text-xs">Senior Claims</p><p class="text-2xl font-bold">${seniorClaims}</p></div>
          <div class="bg-purple-50 p-3 rounded text-center"><p class="text-xs">PWD Claims</p><p class="text-2xl font-bold">${pwdClaims}</p></div>
        </div>
        
        <h3 class="font-semibold mb-3">Claims Details</h3>
        <table class="min-w-full border">
          <thead class="bg-gray-50"><tr><th class="px-4 py-2 text-left">Claim ID</th><th class="px-4 py-2 text-left">Beneficiary</th><th class="px-4 py-2 text-left">Type</th><th class="px-4 py-2 text-left">Benefit</th><th class="px-4 py-2 text-right">Amount</th><th class="px-4 py-2 text-left">Date</th><th class="px-4 py-2 text-left">Status</th></tr></thead>
          <tbody>
            ${reportData.claims.map(c => `
              <tr class="border-b"><td class="px-4 py-2 text-sm">${c.claim_id}</td><td class="px-4 py-2">${c.beneficiary}</td><td class="px-4 py-2">${c.type}</td><td class="px-4 py-2">${c.benefit}</td><td class="px-4 py-2 text-right">₱${c.amount.toLocaleString()}</td><td class="px-4 py-2">${c.date}</td><td class="px-4 py-2"><span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">${c.status}</span></td></tr>
            `).join('')}
          </tbody>
        </table>
      </div>
    `;
  }

  function generateEvaluationsReport() {
    const pendingCount = 8; // Sample data
    const approvedCount = 12;
    const declinedCount = 4;
    
    return `
      <div class="p-6">
        <div class="text-center mb-6 border-b pb-4">
          <h1 class="text-2xl font-bold text-gray-800">Evaluation Report</h1>
          <p class="text-gray-500">Generated: ${new Date().toLocaleString()}</p>
        </div>
        
        <div class="grid grid-cols-3 gap-4 mb-8">
          <div class="bg-yellow-50 p-4 rounded-lg text-center"><p class="text-sm text-yellow-600">Pending Evaluation</p><p class="text-3xl font-bold text-yellow-700">${pendingCount}</p></div>
          <div class="bg-green-50 p-4 rounded-lg text-center"><p class="text-sm text-green-600">Approved</p><p class="text-3xl font-bold text-green-700">${approvedCount}</p></div>
          <div class="bg-red-50 p-4 rounded-lg text-center"><p class="text-sm text-red-600">Declined</p><p class="text-3xl font-bold text-red-700">${declinedCount}</p></div>
        </div>
        
        <div class="bg-blue-50 rounded-lg p-4 mb-4">
          <h3 class="font-semibold text-blue-800 mb-2">Evaluation Summary</h3>
          <p class="text-sm text-blue-700">Total requests evaluated: ${approvedCount + declinedCount}</p>
          <p class="text-sm text-blue-700">Approval rate: ${((approvedCount / (approvedCount + declinedCount)) * 100).toFixed(1)}%</p>
          <p class="text-sm text-blue-700">Pending requests requiring attention: ${pendingCount}</p>
        </div>
        
        <div class="border rounded-lg p-4">
          <h3 class="font-semibold mb-3">Evaluation Notes</h3>
          <p class="text-sm text-gray-600">All evaluations are conducted based on eligibility criteria including age verification, income assessment, and document completeness. Social worker notes are recorded for each evaluation for transparency and future reference.</p>
        </div>
      </div>
    `;
  }

  function initializeCharts() {
    // Destroy existing chart if any
    if (currentChart) {
      currentChart.destroy();
    }
    
    // Beneficiary Chart
    const beneficiaryCtx = document.getElementById('beneficiaryChart');
    if (beneficiaryCtx) {
      new Chart(beneficiaryCtx, {
        type: 'doughnut',
        data: { labels: ['Senior Citizens', 'PWDs'], datasets: [{ data: [reportData.seniors.length, reportData.pwd.length], backgroundColor: ['#3b82f6', '#8b5cf6'], borderWidth: 0 }] },
        options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { position: 'bottom' } } }
      });
    }
    
    // Gender Chart
    const genderCtx = document.getElementById('genderChart');
    if (genderCtx) {
      const maleTotal = reportData.seniors.filter(s => s.gender === 'Male').length + reportData.pwd.filter(p => p.gender === 'Male').length;
      const femaleTotal = reportData.seniors.filter(s => s.gender === 'Female').length + reportData.pwd.filter(p => p.gender === 'Female').length;
      new Chart(genderCtx, {
        type: 'bar',
        data: { labels: ['Male', 'Female'], datasets: [{ label: 'Count', data: [maleTotal, femaleTotal], backgroundColor: ['#3b82f6', '#ec489a'], borderRadius: 8 }] },
        options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
      });
    }
    
    // Budget Chart
    const budgetCtx = document.getElementById('budgetChart');
    if (budgetCtx) {
      new Chart(budgetCtx, {
        type: 'bar',
        data: { labels: reportData.benefits.map(b => b.name), datasets: [{ label: 'Budget', data: reportData.benefits.map(b => b.budget), backgroundColor: '#3b82f6' }, { label: 'Disbursed', data: reportData.benefits.map(b => b.disbursed), backgroundColor: '#10b981' }] },
        options: { responsive: true, maintainAspectRatio: true, scales: { y: { beginAtZero: true, ticks: { callback: v => '₱' + v.toLocaleString() } } } }
      });
    }
    
    // Beneficiaries Chart
    const beneficiariesCtx = document.getElementById('beneficiariesChart');
    if (beneficiariesCtx) {
      new Chart(beneficiariesCtx, {
        type: 'bar',
        data: { labels: reportData.benefits.map(b => b.name), datasets: [{ label: 'Number of Beneficiaries', data: reportData.benefits.map(b => b.beneficiaries), backgroundColor: '#8b5cf6', borderRadius: 8 }] },
        options: { responsive: true, maintainAspectRatio: true, scales: { y: { beginAtZero: true } } }
      });
    }
  }

  function formatMonth(monthString) {
    if (!monthString) return 'N/A';
    const [year, month] = monthString.split('-');
    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    return `${monthNames[parseInt(month) - 1]} ${year}`;
  }

  function exportToPDF() {
    alert('PDF export feature. In production, this would generate a downloadable PDF file.\n\nTip: Use browser\'s "Print" > "Save as PDF" for now.');
    window.print();
  }

  // Event Listeners
  document.getElementById('generateReportBtn').addEventListener('click', generateReport);
  
  // Initial load
  generateReport();
</script>

</body>
</html>
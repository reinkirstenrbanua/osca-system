<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Claimed Benefits | Social Work Office</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <style>
    .table-row:hover {
      background-color: #f3f4f6;
      transition: all 0.2s ease;
    }
    .claim-card {
      transition: all 0.3s ease;
    }
    .claim-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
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
        <h1 class="text-3xl font-bold text-gray-800">View Claimed Benefits</h1>
        <p class="text-gray-600 mt-1">Track and monitor all benefit claims by senior citizens and PWDs</p>
      </div>
      <div class="mt-4 md:mt-0 flex gap-3">
        <button onclick="exportToCSV()" 
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg transition shadow-md flex items-center">
          <i class="fas fa-file-excel mr-2"></i> Export to CSV
        </button>
        <button onclick="window.print()" 
                class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition shadow-md flex items-center">
          <i class="fas fa-print mr-2"></i> Print Report
        </button>
      </div>
    </div>
  </div>

  <!-- Statistics Summary -->
  <div class="grid grid-cols-2 md:grid-cols-6 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Total Claims</p>
      <p class="text-2xl font-bold text-blue-600" id="totalClaims">0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">This Month</p>
      <p class="text-2xl font-bold text-emerald-600" id="monthCount">0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Senior Citizens</p>
      <p class="text-2xl font-bold text-purple-600" id="seniorCount">0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">PWDs</p>
      <p class="text-2xl font-bold text-orange-600" id="pwdCount">0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Total Amount</p>
      <p class="text-2xl font-bold text-green-600" id="totalAmount">₱0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Medical Claims</p>
      <p class="text-2xl font-bold text-rose-600" id="medicalCount">0</p>
    </div>
  </div>

  <!-- Search and Filter Bar -->
  <div class="bg-white rounded-xl shadow-md p-4 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
      <div class="md:col-span-2">
        <label class="block text-xs font-medium text-gray-700 mb-1">Search</label>
        <input type="text" id="searchInput" placeholder="Name, Claim ID, or Benefit..." 
               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Beneficiary Type</label>
        <select id="typeFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          <option value="">All Types</option>
          <option value="Senior Citizen">Senior Citizen</option>
          <option value="PWD">PWD</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Benefit Category</label>
        <select id="categoryFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          <option value="">All Categories</option>
          <option value="Medical Assistance">Medical Assistance</option>
          <option value="Financial Aid">Financial Aid</option>
          <option value="Food Package">Food Package</option>
          <option value="Social Pension">Social Pension</option>
          <option value="Transportation">Transportation</option>
          <option value="Assistive Devices">Assistive Devices</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Claim Month</label>
        <select id="monthFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          <option value="">All Months</option>
          <option value="January">January</option>
          <option value="February">February</option>
          <option value="March">March</option>
          <option value="April">April</option>
          <option value="May">May</option>
          <option value="June">June</option>
          <option value="July">July</option>
          <option value="August">August</option>
          <option value="September">September</option>
          <option value="October">October</option>
          <option value="November">November</option>
          <option value="December">December</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Claim Year</label>
        <select id="yearFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          <option value="">All Years</option>
          <option value="2025">2025</option>
          <option value="2024">2024</option>
          <option value="2023">2023</option>
        </select>
      </div>
    </div>
    <div class="flex justify-end mt-4">
      <button id="resetFiltersBtn" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg transition flex items-center gap-2">
        <i class="fas fa-undo-alt"></i> Reset Filters
      </button>
    </div>
  </div>

  <!-- Claimed Benefits Table -->
  <div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Claim ID</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Beneficiary</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Benefit</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Claim Date</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Processed By</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody id="claimsTableBody" class="bg-white divide-y divide-gray-200">
          <!-- Data will be populated here -->
        </tbody>
      </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t flex items-center justify-between">
      <div class="text-sm text-gray-700">
        Showing <span id="startEntry">0</span> to <span id="endEntry">0</span> of <span id="totalEntries">0</span> claims
      </div>
      <div class="flex space-x-2">
        <button id="prevPage" class="px-3 py-1 border rounded-lg hover:bg-gray-50 disabled:opacity-50" disabled>Previous</button>
        <button id="nextPage" class="px-3 py-1 border rounded-lg hover:bg-gray-50 disabled:opacity-50">Next</button>
      </div>
    </div>
  </div>

</main>

<!-- View Claim Details Modal -->
<div id="viewClaimModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden transition-all duration-300">
  <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-lg bg-white">
    <div class="flex justify-between items-center pb-3 border-b">
      <h3 class="text-xl font-semibold text-gray-900">Claim Details</h3>
      <button onclick="closeViewModal()" class="text-gray-400 hover:text-gray-600">
        <i class="fas fa-times text-xl"></i>
      </button>
    </div>
    <div id="viewClaimContent" class="mt-4">
      <!-- Dynamic content will be inserted here -->
    </div>
    <div class="mt-6 flex justify-end">
      <button onclick="closeViewModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg transition">
        Close
      </button>
    </div>
  </div>
</div>

<script src="../assets/toggle.js"></script>

<script>
  // Claimed Benefits Data
  let claimsData = [
    {
      id: 1,
      claim_id: "CLM-2025-0001",
      beneficiary_id: "OSCA-2024-0001",
      beneficiary_name: "Maria C. Santos",
      beneficiary_type: "Senior Citizen",
      benefit_category: "Medical Assistance",
      benefit_name: "Comprehensive Medical Assistance",
      amount: 15000,
      claim_date: "2025-01-15",
      status: "Approved",
      processed_by: "Anna Ramirez",
      processed_date: "2025-01-16",
      remarks: "Medical expenses approved for hypertension treatment",
      payment_method: "Bank Transfer",
      reference_no: "TRX-2025-001"
    },
    {
      id: 2,
      claim_id: "CLM-2025-0002",
      beneficiary_id: "PWD-2024-0001",
      beneficiary_name: "Maria C. Santos",
      beneficiary_type: "PWD",
      benefit_category: "Assistive Devices",
      benefit_name: "Assistive Devices Program",
      amount: 10000,
      claim_date: "2025-01-18",
      status: "Approved",
      processed_by: "Anna Ramirez",
      processed_date: "2025-01-19",
      remarks: "Wheelchair provided",
      payment_method: "In-kind",
      reference_no: "ASSIST-2025-001"
    },
    {
      id: 3,
      claim_id: "CLM-2025-0003",
      beneficiary_id: "OSCA-2024-0002",
      beneficiary_name: "Jose M. Reyes",
      beneficiary_type: "Senior Citizen",
      benefit_category: "Social Pension",
      benefit_name: "Social Pension Program",
      amount: 500,
      claim_date: "2025-01-20",
      status: "Approved",
      processed_by: "Maria Reyes",
      processed_date: "2025-01-20",
      remarks: "Monthly pension for January",
      payment_method: "Cash",
      reference_no: "PEN-2025-001"
    },
    {
      id: 4,
      claim_id: "CLM-2025-0004",
      beneficiary_id: "PWD-2024-0002",
      beneficiary_name: "Jose M. Reyes",
      beneficiary_type: "PWD",
      benefit_category: "Financial Aid",
      benefit_name: "Monthly Financial Assistance",
      amount: 2000,
      claim_date: "2025-01-22",
      status: "Approved",
      processed_by: "Anna Ramirez",
      processed_date: "2025-01-23",
      remarks: "Monthly PWD stipend",
      payment_method: "Cash",
      reference_no: "PWD-2025-001"
    },
    {
      id: 5,
      claim_id: "CLM-2025-0005",
      beneficiary_id: "OSCA-2024-0003",
      beneficiary_name: "Elena G. Cruz",
      beneficiary_type: "Senior Citizen",
      benefit_category: "Food Package",
      benefit_name: "Nutritious Food Package",
      amount: 1500,
      claim_date: "2025-02-05",
      status: "Approved",
      processed_by: "Anna Ramirez",
      processed_date: "2025-02-05",
      remarks: "Monthly food package delivered",
      payment_method: "In-kind",
      reference_no: "FOOD-2025-001"
    },
    {
      id: 6,
      claim_id: "CLM-2025-0006",
      beneficiary_id: "OSCA-2024-0004",
      beneficiary_name: "Ramon D. Garcia",
      beneficiary_type: "Senior Citizen",
      benefit_category: "Medical Assistance",
      benefit_name: "Eye Care Program",
      amount: 15000,
      claim_date: "2025-02-10",
      status: "Approved",
      processed_by: "Maria Reyes",
      processed_date: "2025-02-12",
      remarks: "Cataract surgery approved",
      payment_method: "Direct to Hospital",
      reference_no: "MED-2025-002"
    },
    {
      id: 7,
      claim_id: "CLM-2025-0007",
      beneficiary_id: "PWD-2024-0004",
      beneficiary_name: "Ramon D. Garcia",
      beneficiary_type: "PWD",
      benefit_category: "Rehabilitation",
      benefit_name: "Physical Therapy and Rehabilitation",
      amount: 5000,
      claim_date: "2025-02-15",
      status: "Approved",
      processed_by: "Anna Ramirez",
      processed_date: "2025-02-16",
      remarks: "12 PT sessions approved",
      payment_method: "Service",
      reference_no: "PT-2025-001"
    },
    {
      id: 8,
      claim_id: "CLM-2025-0008",
      beneficiary_id: "OSCA-2024-0005",
      beneficiary_name: "Teresa R. Lopez",
      beneficiary_type: "Senior Citizen",
      benefit_category: "Financial Aid",
      benefit_name: "Burial Assistance",
      amount: 10000,
      claim_date: "2025-02-20",
      status: "Approved",
      processed_by: "Anna Ramirez",
      processed_date: "2025-02-21",
      remarks: "Burial assistance for deceased spouse",
      payment_method: "Cash",
      reference_no: "BUR-2025-001"
    },
    {
      id: 9,
      claim_id: "CLM-2025-0009",
      beneficiary_id: "PWD-2024-0005",
      beneficiary_name: "Teresa R. Lopez",
      beneficiary_type: "PWD",
      benefit_category: "Medical Assistance",
      benefit_name: "Mental Health Support",
      amount: 8000,
      claim_date: "2025-03-01",
      status: "Approved",
      processed_by: "Maria Reyes",
      processed_date: "2025-03-02",
      remarks: "Psychiatric consultation and medication",
      payment_method: "Bank Transfer",
      reference_no: "MH-2025-001"
    },
    {
      id: 10,
      claim_id: "CLM-2025-0010",
      beneficiary_id: "OSCA-2024-0006",
      beneficiary_name: "Manuel V. Fernandez",
      beneficiary_type: "Senior Citizen",
      benefit_category: "Financial Aid",
      benefit_name: "Emergency Cash Assistance",
      amount: 5000,
      claim_date: "2025-03-10",
      status: "Pending",
      processed_by: "",
      processed_date: "",
      remarks: "Awaiting approval",
      payment_method: "",
      reference_no: ""
    },
    {
      id: 11,
      claim_id: "CLM-2025-0011",
      beneficiary_id: "OSCA-2024-0007",
      beneficiary_name: "Ana L. Mendoza",
      beneficiary_type: "Senior Citizen",
      benefit_category: "Food Package",
      benefit_name: "Supplemental Feeding Program",
      amount: 1500,
      claim_date: "2025-03-12",
      status: "Approved",
      processed_by: "Anna Ramirez",
      processed_date: "2025-03-12",
      remarks: "Monthly food package",
      payment_method: "In-kind",
      reference_no: "FOOD-2025-002"
    },
    {
      id: 12,
      claim_id: "CLM-2025-0012",
      beneficiary_id: "PWD-2024-0007",
      beneficiary_name: "Ana M. Lopez",
      beneficiary_type: "PWD",
      benefit_category: "Assistive Devices",
      benefit_name: "Hearing Aid Program",
      amount: 12000,
      claim_date: "2025-03-15",
      status: "Approved",
      processed_by: "Anna Ramirez",
      processed_date: "2025-03-16",
      remarks: "Digital hearing aid provided",
      payment_method: "In-kind",
      reference_no: "HEAR-2025-001"
    },
    {
      id: 13,
      claim_id: "CLM-2025-0013",
      beneficiary_id: "OSCA-2024-0008",
      beneficiary_name: "Antonio S. Villanueva",
      beneficiary_type: "Senior Citizen",
      benefit_category: "Social Pension",
      benefit_name: "Social Pension Program",
      amount: 500,
      claim_date: "2025-03-18",
      status: "Approved",
      processed_by: "Maria Reyes",
      processed_date: "2025-03-18",
      remarks: "March pension",
      payment_method: "Cash",
      reference_no: "PEN-2025-003"
    },
    {
      id: 14,
      claim_id: "CLM-2025-0014",
      beneficiary_id: "PWD-2024-0009",
      beneficiary_name: "Luz M. Torres",
      beneficiary_type: "PWD",
      benefit_category: "Employment",
      benefit_name: "Job Placement Assistance",
      amount: 0,
      claim_date: "2025-03-20",
      status: "Approved",
      processed_by: "Anna Ramirez",
      processed_date: "2025-03-21",
      remarks: "Successfully placed at ABC Company",
      payment_method: "Service",
      reference_no: "JOB-2025-001"
    },
    {
      id: 15,
      claim_id: "CLM-2025-0015",
      beneficiary_id: "OSCA-2024-0010",
      beneficiary_name: "Rosa C. Aquino",
      beneficiary_type: "Senior Citizen",
      benefit_category: "Medical Assistance",
      benefit_name: "Dental Care Program",
      amount: 8000,
      claim_date: "2025-03-25",
      status: "Pending",
      processed_by: "",
      processed_date: "",
      remarks: "Awaiting document verification",
      payment_method: "",
      reference_no: ""
    }
  ];

  let currentPage = 1;
  const rowsPerPage = 8;
  let filteredData = [...claimsData];
  let currentViewId = null;

  // Function to render table
  function renderTable() {
    const start = (currentPage - 1) * rowsPerPage;
    const end = start + rowsPerPage;
    const pageData = filteredData.slice(start, end);
    
    const tbody = document.getElementById('claimsTableBody');
    
    if (pageData.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="9" class="px-6 py-12 text-center text-gray-500">
            <i class="fas fa-receipt text-4xl mb-2 block"></i>
            No claimed benefits found
          </div>
        </div>
      `;
      return;
    }
    
    tbody.innerHTML = pageData.map(claim => {
      // Status badge
      let statusBadgeClass = '';
      if (claim.status === 'Approved') statusBadgeClass = 'bg-green-100 text-green-700';
      else if (claim.status === 'Pending') statusBadgeClass = 'bg-yellow-100 text-yellow-700';
      else statusBadgeClass = 'bg-red-100 text-red-700';
      
      // Beneficiary type badge
      let typeBadgeClass = claim.beneficiary_type === 'Senior Citizen' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700';
      
      // Category badge
      let categoryBadgeClass = '';
      if (claim.benefit_category === 'Medical Assistance') categoryBadgeClass = 'bg-rose-100 text-rose-700';
      else if (claim.benefit_category === 'Financial Aid') categoryBadgeClass = 'bg-emerald-100 text-emerald-700';
      else if (claim.benefit_category === 'Food Package') categoryBadgeClass = 'bg-orange-100 text-orange-700';
      else categoryBadgeClass = 'bg-gray-100 text-gray-700';
      
      return `
        <tr class="table-row border-b hover:bg-gray-50">
          <td class="px-6 py-4 whitespace-nowrap">
            <span class="text-sm font-mono font-medium text-gray-900">${claim.claim_id}</span>
          </div>
          </div>
          <td class="px-6 py-4 whitespace-nowrap">
            <div class="text-sm font-medium text-gray-900">${claim.beneficiary_name}</div>
            <div class="text-xs text-gray-500">ID: ${claim.beneficiary_id}</div>
          </div>
          </div>
          <td class="px-6 py-4 whitespace-nowrap">
            <span class="px-2 py-1 text-xs rounded-full ${typeBadgeClass}">
              ${claim.beneficiary_type}
            </span>
          </div>
          </div>
          <td class="px-6 py-4">
            <div class="text-sm font-medium text-gray-900">${claim.benefit_name}</div>
            <div class="text-xs text-gray-500">${claim.benefit_category}</div>
          </div>
          </div>
          <td class="px-6 py-4 whitespace-nowrap">
            <div class="text-sm font-bold ${claim.amount > 0 ? 'text-green-600' : 'text-gray-600'}">
              ${claim.amount > 0 ? '₱' + claim.amount.toLocaleString() : 'N/A'}
            </div>
          </div>
          </div>
          <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
            ${claim.claim_date}
          </div>
          </div>
          <td class="px-6 py-4 whitespace-nowrap">
            <span class="px-2 py-1 text-xs rounded-full ${statusBadgeClass}">
              ${claim.status}
            </span>
          </div>
          </div>
          <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
            ${claim.processed_by || '—'}
          </div>
          </div>
          <td class="px-6 py-4 whitespace-nowrap text-sm">
            <button onclick="viewClaim(${claim.id})" class="text-blue-600 hover:text-blue-800 action-btn" title="View Details">
              <i class="fas fa-eye"></i> View
            </button>
          </div>
          </div>
        </div>
      `;
    }).join('');
    
    // Update pagination info
    const totalEntries = filteredData.length;
    const startEntry = totalEntries === 0 ? 0 : start + 1;
    const endEntry = Math.min(end, totalEntries);
    
    document.getElementById('startEntry').textContent = startEntry;
    document.getElementById('endEntry').textContent = endEntry;
    document.getElementById('totalEntries').textContent = totalEntries;
    
    document.getElementById('prevPage').disabled = currentPage === 1;
    document.getElementById('nextPage').disabled = end >= totalEntries;
    
    // Update statistics
    updateStatistics();
  }

  // Update statistics
  function updateStatistics() {
    const total = filteredData.length;
    const monthCount = filteredData.filter(c => c.claim_date.startsWith('2025-03')).length;
    const seniorCount = filteredData.filter(c => c.beneficiary_type === 'Senior Citizen').length;
    const pwdCount = filteredData.filter(c => c.beneficiary_type === 'PWD').length;
    const totalAmount = filteredData.reduce((sum, c) => sum + c.amount, 0);
    const medicalCount = filteredData.filter(c => c.benefit_category === 'Medical Assistance').length;
    
    document.getElementById('totalClaims').textContent = total;
    document.getElementById('monthCount').textContent = monthCount;
    document.getElementById('seniorCount').textContent = seniorCount;
    document.getElementById('pwdCount').textContent = pwdCount;
    document.getElementById('totalAmount').textContent = '₱' + totalAmount.toLocaleString();
    document.getElementById('medicalCount').textContent = medicalCount;
  }

  // Apply filters
  function applyFilters() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const typeFilter = document.getElementById('typeFilter').value;
    const categoryFilter = document.getElementById('categoryFilter').value;
    const monthFilter = document.getElementById('monthFilter').value;
    const yearFilter = document.getElementById('yearFilter').value;
    
    filteredData = claimsData.filter(claim => {
      const matchesSearch = claim.beneficiary_name.toLowerCase().includes(searchTerm) || 
                           claim.claim_id.toLowerCase().includes(searchTerm) ||
                           claim.benefit_name.toLowerCase().includes(searchTerm);
      const matchesType = !typeFilter || claim.beneficiary_type === typeFilter;
      const matchesCategory = !categoryFilter || claim.benefit_category === categoryFilter;
      
      let matchesMonth = true;
      let matchesYear = true;
      
      if (monthFilter) {
        const claimDate = new Date(claim.claim_date);
        const claimMonth = claimDate.toLocaleString('default', { month: 'long' });
        matchesMonth = claimMonth === monthFilter;
      }
      
      if (yearFilter) {
        const claimYear = claim.claim_date.split('-')[0];
        matchesYear = claimYear === yearFilter;
      }
      
      return matchesSearch && matchesType && matchesCategory && matchesMonth && matchesYear;
    });
    
    currentPage = 1;
    renderTable();
  }

  // Reset filters
  function resetFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('typeFilter').value = '';
    document.getElementById('categoryFilter').value = '';
    document.getElementById('monthFilter').value = '';
    document.getElementById('yearFilter').value = '';
    applyFilters();
  }

  // View claim details
  function viewClaim(id) {
    const claim = claimsData.find(c => c.id === id);
    if (!claim) return;
    currentViewId = id;
    
    const content = `
      <div class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <p class="text-xs text-gray-500">Claim ID</p>
            <p class="text-sm font-mono font-medium text-gray-900">${claim.claim_id}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Status</p>
            <span class="px-2 py-1 text-xs rounded-full ${claim.status === 'Approved' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'}">
              ${claim.status}
            </span>
          </div>
          <div>
            <p class="text-xs text-gray-500">Beneficiary Name</p>
            <p class="text-sm font-medium text-gray-900">${claim.beneficiary_name}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Beneficiary ID</p>
            <p class="text-sm text-gray-800">${claim.beneficiary_id}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Beneficiary Type</p>
            <p class="text-sm text-gray-800">${claim.beneficiary_type}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Claim Date</p>
            <p class="text-sm text-gray-800">${claim.claim_date}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Benefit Category</p>
            <p class="text-sm text-gray-800">${claim.benefit_category}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Benefit Name</p>
            <p class="text-sm font-medium text-gray-900">${claim.benefit_name}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Amount</p>
            <p class="text-sm font-bold text-green-600">${claim.amount > 0 ? '₱' + claim.amount.toLocaleString() : 'N/A'}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Payment Method</p>
            <p class="text-sm text-gray-800">${claim.payment_method || '—'}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Processed By</p>
            <p class="text-sm text-gray-800">${claim.processed_by || '—'}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Processed Date</p>
            <p class="text-sm text-gray-800">${claim.processed_date || '—'}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Reference Number</p>
            <p class="text-sm text-gray-800 font-mono">${claim.reference_no || '—'}</p>
          </div>
          <div class="col-span-2">
            <p class="text-xs text-gray-500">Remarks</p>
            <p class="text-sm text-gray-700">${claim.remarks || 'No remarks'}</p>
          </div>
        </div>
      </div>
    `;
    
    document.getElementById('viewClaimContent').innerHTML = content;
    document.getElementById('viewClaimModal').classList.remove('hidden');
  }

  function closeViewModal() {
    document.getElementById('viewClaimModal').classList.add('hidden');
    currentViewId = null;
  }

  // Export to CSV
  function exportToCSV() {
    const headers = ['Claim ID', 'Beneficiary Name', 'Beneficiary ID', 'Beneficiary Type', 'Benefit Category', 'Benefit Name', 'Amount', 'Claim Date', 'Status', 'Processed By', 'Processed Date', 'Payment Method', 'Reference No', 'Remarks'];
    
    const rows = filteredData.map(claim => [
      claim.claim_id,
      claim.beneficiary_name,
      claim.beneficiary_id,
      claim.beneficiary_type,
      claim.benefit_category,
      claim.benefit_name,
      claim.amount,
      claim.claim_date,
      claim.status,
      claim.processed_by || '',
      claim.processed_date || '',
      claim.payment_method || '',
      claim.reference_no || '',
      claim.remarks || ''
    ]);
    
    const csvContent = [headers, ...rows].map(row => row.join(',')).join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `claimed_benefits_${new Date().toISOString().split('T')[0]}.csv`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
  }

  // Event listeners
  document.getElementById('searchInput').addEventListener('input', applyFilters);
  document.getElementById('typeFilter').addEventListener('change', applyFilters);
  document.getElementById('categoryFilter').addEventListener('change', applyFilters);
  document.getElementById('monthFilter').addEventListener('change', applyFilters);
  document.getElementById('yearFilter').addEventListener('change', applyFilters);
  document.getElementById('resetFiltersBtn').addEventListener('click', resetFilters);
  
  document.getElementById('prevPage').addEventListener('click', () => {
    if (currentPage > 1) {
      currentPage--;
      renderTable();
    }
  });
  
  document.getElementById('nextPage').addEventListener('click', () => {
    const totalPages = Math.ceil(filteredData.length / rowsPerPage);
    if (currentPage < totalPages) {
      currentPage++;
      renderTable();
    }
  });

  // Initial render
  renderTable();
</script>

</body>
</html>
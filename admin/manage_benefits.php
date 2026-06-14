<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Benefits | Social Work Office</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <style>
    .table-row:hover {
      background-color: #f3f4f6;
      transition: all 0.2s ease;
    }
    .action-btn {
      transition: all 0.2s ease;
    }
    .action-btn:hover {
      transform: scale(1.1);
    }
    .modal {
      transition: all 0.3s ease;
    }
    .benefit-card {
      transition: all 0.3s ease;
    }
    .benefit-card:hover {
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
        <h1 class="text-3xl font-bold text-gray-800">Manage Benefits</h1>
        <p class="text-gray-600 mt-1">Create, edit, and manage all benefit programs for senior citizens</p>
      </div>
      <div class="mt-4 md:mt-0">
        <button onclick="openAddBenefitModal()" 
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition shadow-md flex items-center">
          <i class="fas fa-plus-circle mr-2"></i> Add New Benefit
        </button>
      </div>
    </div>
  </div>

  <!-- Search and Filter Bar -->
  <div class="bg-white rounded-xl shadow-md p-4 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
      <div class="md:col-span-2">
        <label class="block text-xs font-medium text-gray-700 mb-1">Search</label>
        <input type="text" id="searchInput" placeholder="Benefit name, code, or description..." 
               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Category</label>
        <select id="categoryFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          <option value="">All Categories</option>
          <option value="Medical Assistance">Medical Assistance</option>
          <option value="Financial Aid">Financial Aid</option>
          <option value="Food Package">Food Package</option>
          <option value="Social Pension">Social Pension</option>
          <option value="Housing Assistance">Housing Assistance</option>
          <option value="Transportation">Transportation</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Status</label>
        <select id="statusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          <option value="">All Status</option>
          <option value="Active">Active</option>
          <option value="Inactive">Inactive</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Eligibility</label>
        <select id="eligibilityFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          <option value="">All</option>
          <option value="All Seniors">All Seniors (60+)</option>
          <option value="Indigent">Indigent Only</option>
          <option value="With Disability">With Disability</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Statistics Summary -->
  <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Total Benefits</p>
      <p class="text-2xl font-bold text-blue-600" id="totalCount">0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Medical</p>
      <p class="text-2xl font-bold text-emerald-600" id="medicalCount">0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Financial</p>
      <p class="text-2xl font-bold text-purple-600" id="financialCount">0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Food/Pension</p>
      <p class="text-2xl font-bold text-orange-600" id="foodPensionCount">0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Active Benefits</p>
      <p class="text-2xl font-bold text-green-600" id="activeCount">0</p>
    </div>
  </div>

  <!-- Benefits Table -->
  <div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Benefit Code</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Benefit Name</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount/Value</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Eligibility</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Claimants</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody id="benefitTableBody" class="bg-white divide-y divide-gray-200">
          <!-- Data will be populated here -->
        </tbody>
      </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t flex items-center justify-between">
      <div class="text-sm text-gray-700">
        Showing <span id="startEntry">0</span> to <span id="endEntry">0</span> of <span id="totalEntries">0</span> benefits
      </div>
      <div class="flex space-x-2">
        <button id="prevPage" class="px-3 py-1 border rounded-lg hover:bg-gray-50 disabled:opacity-50" disabled>Previous</button>
        <button id="nextPage" class="px-3 py-1 border rounded-lg hover:bg-gray-50 disabled:opacity-50">Next</button>
      </div>
    </div>
  </div>

</main>

<!-- Add/Edit Benefit Modal -->
<div id="benefitModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden transition-all duration-300">
  <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-lg bg-white">
    <div class="flex justify-between items-center pb-3 border-b">
      <h3 id="modalTitle" class="text-xl font-semibold text-gray-900">Add New Benefit</h3>
      <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
        <i class="fas fa-times text-xl"></i>
      </button>
    </div>
    
    <form id="benefitForm" class="mt-4 space-y-4">
      <input type="hidden" id="benefitId" value="">
      
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Benefit Code *</label>
          <input type="text" id="benefitCode" required 
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                 placeholder="e.g., BNF-MED-001">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Benefit Name *</label>
          <input type="text" id="benefitName" required 
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                 placeholder="e.g., Medical Assistance Program">
        </div>
      </div>
      
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
          <select id="category" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <option value="">Select Category</option>
            <option value="Medical Assistance">Medical Assistance</option>
            <option value="Financial Aid">Financial Aid</option>
            <option value="Food Package">Food Package</option>
            <option value="Social Pension">Social Pension</option>
            <option value="Housing Assistance">Housing Assistance</option>
            <option value="Transportation">Transportation</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Amount/Value *</label>
          <input type="text" id="amount" required 
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                 placeholder="e.g., ₱5,000 per month">
        </div>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
        <textarea id="description" rows="3" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                  placeholder="Detailed description of the benefit program..."></textarea>
      </div>
      
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Eligibility Criteria *</label>
          <select id="eligibility" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <option value="">Select Eligibility</option>
            <option value="All Seniors">All Seniors (60 years and above)</option>
            <option value="Indigent">Indigent Senior Citizens</option>
            <option value="With Disability">Senior Citizens with Disability</option>
            <option value="Low Income">Low Income Household</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
          <select id="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
          </select>
        </div>
      </div>
      
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Budget Allocation (₱)</label>
          <input type="number" id="budget" 
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                 placeholder="0.00">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Max Claimants</label>
          <input type="number" id="maxClaimants" 
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                 placeholder="Unlimited if empty">
        </div>
      </div>
      
      <div class="flex gap-3 pt-4">
        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg transition">
          Save Benefit
        </button>
        <button type="button" onclick="closeModal()" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 rounded-lg transition">
          Cancel
        </button>
      </div>
    </form>
  </div>
</div>

<!-- View Benefit Modal -->
<div id="viewBenefitModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden transition-all duration-300">
  <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-lg bg-white">
    <div class="flex justify-between items-center pb-3 border-b">
      <h3 class="text-xl font-semibold text-gray-900">Benefit Details</h3>
      <button onclick="closeViewModal()" class="text-gray-400 hover:text-gray-600">
        <i class="fas fa-times text-xl"></i>
      </button>
    </div>
    <div id="viewBenefitContent" class="mt-4">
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
  // Benefits Data
  let benefitsData = [
    { 
      id: 1,
      benefit_code: "BNF-MED-001",
      benefit_name: "Comprehensive Medical Assistance",
      category: "Medical Assistance",
      description: "Coverage for hospitalization, laboratory tests, and maintenance medicines for senior citizens.",
      amount: "Up to ₱20,000 per year",
      eligibility: "Indigent",
      status: "Active",
      claimants: 156,
      budget: 500000,
      max_claimants: 500,
      created_date: "2024-01-15"
    },
    {
      id: 2,
      benefit_code: "BNF-FIN-001",
      benefit_name: "Monthly Financial Aid",
      category: "Financial Aid",
      description: "Monthly cash assistance for daily living expenses and medication.",
      amount: "₱3,000 per month",
      eligibility: "Indigent",
      status: "Active",
      claimants: 342,
      budget: 1200000,
      max_claimants: 1000,
      created_date: "2024-01-16"
    },
    {
      id: 3,
      benefit_code: "BNF-FOOD-001",
      benefit_name: "Nutritious Food Package",
      category: "Food Package",
      description: "Monthly grocery package containing rice, canned goods, and fresh vegetables.",
      amount: "₱1,500 per month",
      eligibility: "All Seniors",
      status: "Active",
      claimants: 523,
      budget: 800000,
      max_claimants: 2000,
      created_date: "2024-01-17"
    },
    {
      id: 4,
      benefit_code: "BNF-PEN-001",
      benefit_name: "Social Pension Program",
      category: "Social Pension",
      description: "Monthly pension for indigent senior citizens under RA 9994.",
      amount: "₱500 per month",
      eligibility: "Indigent",
      status: "Active",
      claimants: 876,
      budget: 2000000,
      max_claimants: 3000,
      created_date: "2024-01-18"
    },
    {
      id: 5,
      benefit_code: "BNF-HOU-001",
      benefit_name: "Emergency Housing Assistance",
      category: "Housing Assistance",
      description: "Financial assistance for home repairs after natural disasters.",
      amount: "Up to ₱50,000",
      eligibility: "Low Income",
      status: "Active",
      claimants: 45,
      budget: 300000,
      max_claimants: 100,
      created_date: "2024-01-19"
    },
    {
      id: 6,
      benefit_code: "BNF-TRN-001",
      benefit_name: "Free Transportation Service",
      category: "Transportation",
      description: "Free transportation to and from medical appointments and social events.",
      amount: "Unlimited trips within city",
      eligibility: "All Seniors",
      status: "Active",
      claimants: 234,
      budget: 150000,
      max_claimants: null,
      created_date: "2024-01-20"
    },
    {
      id: 7,
      benefit_code: "BNF-MED-002",
      benefit_name: "Eye Care Program",
      category: "Medical Assistance",
      description: "Free eye checkup, glasses, and cataract surgery assistance.",
      amount: "Up to ₱15,000",
      eligibility: "All Seniors",
      status: "Active",
      claimants: 98,
      budget: 250000,
      max_claimants: 200,
      created_date: "2024-01-21"
    },
    {
      id: 8,
      benefit_code: "BNF-FIN-002",
      benefit_name: "Burial Assistance",
      category: "Financial Aid",
      description: "Financial support for funeral and burial expenses of deceased senior citizens.",
      amount: "₱10,000",
      eligibility: "All Seniors",
      status: "Active",
      claimants: 67,
      budget: 200000,
      max_claimants: 100,
      created_date: "2024-01-22"
    },
    {
      id: 9,
      benefit_code: "BNF-FOOD-002",
      benefit_name: "Supplemental Feeding Program",
      category: "Food Package",
      description: "Daily hot meals for malnourished senior citizens.",
      amount: "Meal service",
      eligibility: "Indigent",
      status: "Inactive",
      claimants: 0,
      budget: 0,
      max_claimants: 0,
      created_date: "2024-01-23"
    },
    {
      id: 10,
      benefit_code: "BNF-MED-003",
      benefit_name: "Dental Care Program",
      category: "Medical Assistance",
      description: "Free dental checkup, cleaning, and dentures for eligible seniors.",
      amount: "Up to ₱8,000",
      eligibility: "All Seniors",
      status: "Active",
      claimants: 134,
      budget: 180000,
      max_claimants: 300,
      created_date: "2024-01-24"
    }
  ];

  let currentPage = 1;
  const rowsPerPage = 8;
  let filteredData = [...benefitsData];

  // Function to render table
  function renderTable() {
    const start = (currentPage - 1) * rowsPerPage;
    const end = start + rowsPerPage;
    const pageData = filteredData.slice(start, end);
    
    const tbody = document.getElementById('benefitTableBody');
    
    if (pageData.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="8" class="px-6 py-12 text-center text-gray-500">
            <i class="fas fa-box-open text-4xl mb-2 block"></i>
            No benefits found
          </td>
        </tr>
      `;
      return;
    }
    
    tbody.innerHTML = pageData.map(benefit => {
      // Category badge color
      let categoryBadgeClass = '';
      if (benefit.category === 'Medical Assistance') categoryBadgeClass = 'bg-emerald-100 text-emerald-700';
      else if (benefit.category === 'Financial Aid') categoryBadgeClass = 'bg-purple-100 text-purple-700';
      else if (benefit.category === 'Food Package') categoryBadgeClass = 'bg-orange-100 text-orange-700';
      else if (benefit.category === 'Social Pension') categoryBadgeClass = 'bg-blue-100 text-blue-700';
      else categoryBadgeClass = 'bg-gray-100 text-gray-700';
      
      // Status badge
      let statusBadgeClass = benefit.status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700';
      
      // Eligibility badge
      let eligibilityBadgeClass = '';
      if (benefit.eligibility === 'All Seniors') eligibilityBadgeClass = 'bg-cyan-100 text-cyan-700';
      else if (benefit.eligibility === 'Indigent') eligibilityBadgeClass = 'bg-yellow-100 text-yellow-700';
      else eligibilityBadgeClass = 'bg-gray-100 text-gray-700';
      
      return `
        <tr class="table-row border-b hover:bg-gray-50">
          <td class="px-6 py-4 whitespace-nowrap">
            <span class="text-sm font-mono font-medium text-gray-900">${benefit.benefit_code}</span>
           </td>
          <td class="px-6 py-4">
            <div class="text-sm font-medium text-gray-900">${benefit.benefit_name}</div>
            <div class="text-xs text-gray-500 max-w-xs truncate">${benefit.description.substring(0, 60)}...</div>
           </td>
          <td class="px-6 py-4 whitespace-nowrap">
            <span class="px-2 py-1 text-xs rounded-full ${categoryBadgeClass}">
              ${benefit.category}
            </span>
           </td>
          <td class="px-6 py-4 whitespace-nowrap">
            <div class="text-sm font-semibold text-gray-900">${benefit.amount}</div>
           </td>
          <td class="px-6 py-4 whitespace-nowrap">
            <span class="px-2 py-1 text-xs rounded-full ${eligibilityBadgeClass}">
              ${benefit.eligibility}
            </span>
           </td>
          <td class="px-6 py-4 whitespace-nowrap">
            <span class="px-2 py-1 text-xs rounded-full ${statusBadgeClass}">
              ${benefit.status}
            </span>
           </td>
          <td class="px-6 py-4 whitespace-nowrap text-center">
            <span class="text-sm font-bold text-blue-600">${benefit.claimants}</span>
            ${benefit.max_claimants ? `<span class="text-xs text-gray-400"> / ${benefit.max_claimants}</span>` : ''}
           </td>
          <td class="px-6 py-4 whitespace-nowrap text-sm">
            <button onclick="viewBenefit(${benefit.id})" class="text-blue-600 hover:text-blue-800 action-btn mr-2" title="View">
              <i class="fas fa-eye"></i>
            </button>
            <button onclick="editBenefit(${benefit.id})" class="text-green-600 hover:text-green-800 action-btn mr-2" title="Edit">
              <i class="fas fa-edit"></i>
            </button>
            <button onclick="toggleBenefitStatus(${benefit.id})" class="text-yellow-600 hover:text-yellow-800 action-btn mr-2" title="Toggle Status">
              <i class="fas ${benefit.status === 'Active' ? 'fa-pause-circle' : 'fa-play-circle'}"></i>
            </button>
            <button onclick="deleteBenefit(${benefit.id})" class="text-red-600 hover:text-red-800 action-btn" title="Delete">
              <i class="fas fa-trash"></i>
            </button>
           </td>
         </tr>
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
    const medical = filteredData.filter(b => b.category === 'Medical Assistance').length;
    const financial = filteredData.filter(b => b.category === 'Financial Aid').length;
    const foodPension = filteredData.filter(b => b.category === 'Food Package' || b.category === 'Social Pension').length;
    const active = filteredData.filter(b => b.status === 'Active').length;
    
    document.getElementById('totalCount').textContent = total;
    document.getElementById('medicalCount').textContent = medical;
    document.getElementById('financialCount').textContent = financial;
    document.getElementById('foodPensionCount').textContent = foodPension;
    document.getElementById('activeCount').textContent = active;
  }

  // Apply filters
  function applyFilters() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const categoryFilter = document.getElementById('categoryFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;
    const eligibilityFilter = document.getElementById('eligibilityFilter').value;
    
    filteredData = benefitsData.filter(benefit => {
      const matchesSearch = benefit.benefit_name.toLowerCase().includes(searchTerm) || 
                           benefit.benefit_code.toLowerCase().includes(searchTerm) ||
                           benefit.description.toLowerCase().includes(searchTerm);
      const matchesCategory = !categoryFilter || benefit.category === categoryFilter;
      const matchesStatus = !statusFilter || benefit.status === statusFilter;
      const matchesEligibility = !eligibilityFilter || benefit.eligibility === eligibilityFilter;
      
      return matchesSearch && matchesCategory && matchesStatus && matchesEligibility;
    });
    
    currentPage = 1;
    renderTable();
  }

  // Open Add Benefit Modal
  function openAddBenefitModal() {
    document.getElementById('modalTitle').textContent = 'Add New Benefit';
    document.getElementById('benefitForm').reset();
    document.getElementById('benefitId').value = '';
    document.getElementById('benefitModal').classList.remove('hidden');
  }

  // View Benefit
  function viewBenefit(id) {
    const benefit = benefitsData.find(b => b.id === id);
    if (!benefit) return;
    
    const categoryIcon = {
      'Medical Assistance': 'fa-hospital-user',
      'Financial Aid': 'fa-hand-holding-usd',
      'Food Package': 'fa-apple-alt',
      'Social Pension': 'fa-pension',
      'Housing Assistance': 'fa-home',
      'Transportation': 'fa-bus'
    }[benefit.category] || 'fa-gift';
    
    const content = `
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
              <i class="fas ${categoryIcon} text-xl text-blue-600"></i>
            </div>
            <div>
              <h4 class="text-lg font-bold text-gray-800">${benefit.benefit_name}</h4>
              <p class="text-sm text-gray-500 font-mono">${benefit.benefit_code}</p>
            </div>
          </div>
          <span class="px-3 py-1 text-sm rounded-full ${benefit.status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'}">
            ${benefit.status}
          </span>
        </div>
        
        <div class="grid grid-cols-2 gap-4 pt-4 border-t">
          <div>
            <p class="text-xs text-gray-500">Category</p>
            <p class="text-sm font-medium text-gray-800">${benefit.category}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Amount/Value</p>
            <p class="text-sm font-semibold text-gray-800">${benefit.amount}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Eligibility</p>
            <p class="text-sm text-gray-800">${benefit.eligibility}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Total Claimants</p>
            <p class="text-sm font-bold text-blue-600">${benefit.claimants} ${benefit.max_claimants ? `/ ${benefit.max_claimants}` : ''}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Budget Allocation</p>
            <p class="text-sm text-gray-800">₱${benefit.budget?.toLocaleString() || '0'}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Created Date</p>
            <p class="text-sm text-gray-800">${benefit.created_date}</p>
          </div>
        </div>
        
        <div class="pt-2 border-t">
          <p class="text-xs text-gray-500">Description</p>
          <p class="text-sm text-gray-700 mt-1">${benefit.description}</p>
        </div>
      </div>
    `;
    
    document.getElementById('viewBenefitContent').innerHTML = content;
    document.getElementById('viewBenefitModal').classList.remove('hidden');
  }

  // Edit Benefit
  function editBenefit(id) {
    const benefit = benefitsData.find(b => b.id === id);
    if (!benefit) return;
    
    document.getElementById('modalTitle').textContent = 'Edit Benefit';
    document.getElementById('benefitId').value = benefit.id;
    document.getElementById('benefitCode').value = benefit.benefit_code;
    document.getElementById('benefitName').value = benefit.benefit_name;
    document.getElementById('category').value = benefit.category;
    document.getElementById('description').value = benefit.description;
    document.getElementById('amount').value = benefit.amount;
    document.getElementById('eligibility').value = benefit.eligibility;
    document.getElementById('status').value = benefit.status;
    document.getElementById('budget').value = benefit.budget || '';
    document.getElementById('maxClaimants').value = benefit.max_claimants || '';
    
    document.getElementById('benefitModal').classList.remove('hidden');
  }

  // Save Benefit (Add/Edit)
  document.getElementById('benefitForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const benefitId = document.getElementById('benefitId').value;
    const benefitCode = document.getElementById('benefitCode').value;
    const benefitName = document.getElementById('benefitName').value;
    const category = document.getElementById('category').value;
    const description = document.getElementById('description').value;
    const amount = document.getElementById('amount').value;
    const eligibility = document.getElementById('eligibility').value;
    const status = document.getElementById('status').value;
    const budget = document.getElementById('budget').value;
    const maxClaimants = document.getElementById('maxClaimants').value;
    
    if (!benefitCode || !benefitName || !category || !amount || !eligibility) {
      alert('Please fill in all required fields.');
      return;
    }
    
    if (benefitId) {
      // Edit existing benefit
      const index = benefitsData.findIndex(b => b.id == benefitId);
      if (index !== -1) {
        benefitsData[index].benefit_code = benefitCode;
        benefitsData[index].benefit_name = benefitName;
        benefitsData[index].category = category;
        benefitsData[index].description = description;
        benefitsData[index].amount = amount;
        benefitsData[index].eligibility = eligibility;
        benefitsData[index].status = status;
        benefitsData[index].budget = budget ? parseInt(budget) : 0;
        benefitsData[index].max_claimants = maxClaimants ? parseInt(maxClaimants) : null;
        
        alert('Benefit updated successfully!');
      }
    } else {
      // Add new benefit
      const newId = benefitsData.length + 1;
      const newBenefit = {
        id: newId,
        benefit_code: benefitCode,
        benefit_name: benefitName,
        category: category,
        description: description,
        amount: amount,
        eligibility: eligibility,
        status: status,
        claimants: 0,
        budget: budget ? parseInt(budget) : 0,
        max_claimants: maxClaimants ? parseInt(maxClaimants) : null,
        created_date: new Date().toISOString().split('T')[0]
      };
      benefitsData.push(newBenefit);
      alert('New benefit added successfully!');
    }
    
    closeModal();
    applyFilters();
  });

  // Toggle Benefit Status
  function toggleBenefitStatus(id) {
    const benefit = benefitsData.find(b => b.id === id);
    if (benefit) {
      const newStatus = benefit.status === 'Active' ? 'Inactive' : 'Active';
      if (confirm(`Are you sure you want to ${newStatus === 'Active' ? 'activate' : 'deactivate'} ${benefit.benefit_name}?`)) {
        benefit.status = newStatus;
        applyFilters();
        alert(`Benefit ${newStatus === 'Active' ? 'activated' : 'deactivated'} successfully!`);
      }
    }
  }

  // Delete Benefit
  function deleteBenefit(id) {
    const benefit = benefitsData.find(b => b.id === id);
    if (benefit && confirm(`Are you sure you want to delete "${benefit.benefit_name}"? This action cannot be undone.`)) {
      const index = benefitsData.findIndex(b => b.id === id);
      if (index !== -1) {
        benefitsData.splice(index, 1);
        applyFilters();
        alert('Benefit deleted successfully!');
      }
    }
  }

  // Close Modals
  function closeModal() {
    document.getElementById('benefitModal').classList.add('hidden');
  }
  
  function closeViewModal() {
    document.getElementById('viewBenefitModal').classList.add('hidden');
  }

  // Close modal when clicking outside
  window.onclick = function(event) {
    const modal = document.getElementById('benefitModal');
    const viewModal = document.getElementById('viewBenefitModal');
    if (event.target === modal) closeModal();
    if (event.target === viewModal) closeViewModal();
  }

  // Event listeners
  document.getElementById('searchInput').addEventListener('input', applyFilters);
  document.getElementById('categoryFilter').addEventListener('change', applyFilters);
  document.getElementById('statusFilter').addEventListener('change', applyFilters);
  document.getElementById('eligibilityFilter').addEventListener('change', applyFilters);
  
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
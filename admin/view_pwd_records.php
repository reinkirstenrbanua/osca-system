<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage PWD Records | Social Work Office</title>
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
    .disability-badge {
      transition: all 0.2s ease;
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
        <h1 class="text-3xl font-bold text-gray-800">Manage PWD Records</h1>
        <p class="text-gray-600 mt-1">View and manage all registered Persons with Disability (PWD) in the system</p>
      </div>
      <div class="mt-4 md:mt-0">
        <button onclick="location.href='register_pwd.php'" 
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition shadow-md flex items-center">
          <i class="fas fa-user-plus mr-2"></i> Register New PWD
        </button>
      </div>
    </div>
  </div>

  <!-- Search and Filter Bar -->
  <div class="bg-white rounded-xl shadow-md p-4 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Search</label>
        <input type="text" id="searchInput" placeholder="Name, PWD ID, or Reference..." 
               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Gender</label>
        <select id="genderFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          <option value="">All</option>
          <option value="Male">Male</option>
          <option value="Female">Female</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Disability Type</label>
        <select id="disabilityFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          <option value="">All Types</option>
          <option value="Physical Disability">Physical Disability</option>
          <option value="Visual Impairment">Visual Impairment</option>
          <option value="Hearing Impairment">Hearing Impairment</option>
          <option value="Intellectual Disability">Intellectual Disability</option>
          <option value="Psychosocial Disability">Psychosocial Disability</option>
          <option value="Multiple Disabilities">Multiple Disabilities</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Civil Status</label>
        <select id="statusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          <option value="">All</option>
          <option value="Single">Single</option>
          <option value="Married">Married</option>
          <option value="Widowed">Widowed</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">PWD Status</label>
        <select id="pwdStatusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          <option value="">All</option>
          <option value="Active">Active</option>
          <option value="Inactive">Inactive</option>
          <option value="Expired">Expired</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Statistics Summary -->
  <div class="grid grid-cols-2 md:grid-cols-6 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Total PWDs</p>
      <p class="text-2xl font-bold text-blue-600" id="totalCount">0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Male</p>
      <p class="text-2xl font-bold text-emerald-600" id="maleCount">0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Female</p>
      <p class="text-2xl font-bold text-purple-600" id="femaleCount">0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Physical Disability</p>
      <p class="text-2xl font-bold text-orange-600" id="physicalCount">0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">This Month</p>
      <p class="text-2xl font-bold text-cyan-600" id="monthCount">0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Active PWDs</p>
      <p class="text-2xl font-bold text-green-600" id="activeCount">0</p>
    </div>
  </div>

  <!-- PWD Records Table -->
  <div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PWD ID</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Full Name</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gender</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Age</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Disability Type</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Civil Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PWD Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody id="pwdTableBody" class="bg-white divide-y divide-gray-200">
          <!-- Data will be populated here -->
        </tbody>
      </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t flex items-center justify-between">
      <div class="text-sm text-gray-700">
        Showing <span id="startEntry">0</span> to <span id="endEntry">0</span> of <span id="totalEntries">0</span> PWD records
      </div>
      <div class="flex space-x-2">
        <button id="prevPage" class="px-3 py-1 border rounded-lg hover:bg-gray-50 disabled:opacity-50" disabled>Previous</button>
        <button id="nextPage" class="px-3 py-1 border rounded-lg hover:bg-gray-50 disabled:opacity-50">Next</button>
      </div>
    </div>
  </div>

</main>

<!-- View PWD Modal -->
<div id="viewPwdModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden transition-all duration-300">
  <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-lg bg-white">
    <div class="flex justify-between items-center pb-3 border-b">
      <h3 class="text-xl font-semibold text-gray-900">PWD Record Details</h3>
      <button onclick="closeViewModal()" class="text-gray-400 hover:text-gray-600">
        <i class="fas fa-times text-xl"></i>
      </button>
    </div>
    <div id="viewPwdContent" class="mt-4">
      <!-- Dynamic content will be inserted here -->
    </div>
    <div class="mt-6 flex justify-end gap-3">
      <button onclick="closeViewModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg transition">
        Close
      </button>
      <button id="editFromViewBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
        Edit Record
      </button>
    </div>
  </div>
</div>

<script src="../assets/toggle.js"></script>

<script>
  // PWD Records Data
  let pwdData = [
    { 
      id: 1,
      pwd_id: "PWD-2024-0001",
      reference_no: "PWD-20240115-0001",
      last_name: "Santos",
      first_name: "Maria",
      middle_name: "Cruz",
      gender: "Female",
      birth_date: "1985-03-15",
      age: 40,
      civil_status: "Married",
      contact: "09123456789",
      email: "maria.santos@email.com",
      address: "123 Rizal St., Barangay San Juan, Manila",
      disability_type: "Physical Disability",
      disability_cause: "Congenital",
      disability_severity: "Moderate",
      pwd_status: "Active",
      registration_date: "2024-01-15",
      expiry_date: "2027-01-15",
      benefits_received: ["Medical Assistance", "Transportation"]
    },
    {
      id: 2,
      pwd_id: "PWD-2024-0002",
      reference_no: "PWD-20240116-0002",
      last_name: "Reyes",
      first_name: "Jose",
      middle_name: "M",
      gender: "Male",
      birth_date: "1978-08-22",
      age: 47,
      civil_status: "Widowed",
      contact: "09187654321",
      email: "jose.reyes@email.com",
      address: "456 Mabini St., Barangay Poblacion, Quezon City",
      disability_type: "Visual Impairment",
      disability_cause: "Accident",
      disability_severity: "Severe",
      pwd_status: "Active",
      registration_date: "2024-01-16",
      expiry_date: "2027-01-16",
      benefits_received: ["Assistive Devices", "Financial Aid"]
    },
    {
      id: 3,
      pwd_id: "PWD-2024-0003",
      reference_no: "PWD-20240117-0003",
      last_name: "Cruz",
      first_name: "Elena",
      middle_name: "G",
      gender: "Female",
      birth_date: "1992-06-10",
      age: 33,
      civil_status: "Single",
      contact: "09234567890",
      email: "elena.cruz@email.com",
      address: "789 Bonifacio St., Barangay Central, Caloocan",
      disability_type: "Hearing Impairment",
      disability_cause: "Congenital",
      disability_severity: "Moderate",
      pwd_status: "Active",
      registration_date: "2024-01-17",
      expiry_date: "2027-01-17",
      benefits_received: ["Sign Language Service", "Education Support"]
    },
    {
      id: 4,
      pwd_id: "PWD-2024-0004",
      reference_no: "PWD-20240118-0004",
      last_name: "Garcia",
      first_name: "Ramon",
      middle_name: "D",
      gender: "Male",
      birth_date: "1982-12-05",
      age: 42,
      civil_status: "Married",
      contact: "09345678901",
      email: "ramon.garcia@email.com",
      address: "321 Luna St., Barangay Riverside, Pasig",
      disability_type: "Intellectual Disability",
      disability_cause: "Developmental",
      disability_severity: "Mild",
      pwd_status: "Active",
      registration_date: "2024-01-18",
      expiry_date: "2027-01-18",
      benefits_received: ["Livelihood Program", "Job Placement"]
    },
    {
      id: 5,
      pwd_id: "PWD-2024-0005",
      reference_no: "PWD-20240119-0005",
      last_name: "Lopez",
      first_name: "Teresa",
      middle_name: "R",
      gender: "Female",
      birth_date: "1988-09-28",
      age: 36,
      civil_status: "Widowed",
      contact: "09456789012",
      email: "teresa.lopez@email.com",
      address: "654 Rizal Ave., Barangay Holy Spirit, Pasig",
      disability_type: "Psychosocial Disability",
      disability_cause: "Acquired",
      disability_severity: "Moderate",
      pwd_status: "Active",
      registration_date: "2024-01-19",
      expiry_date: "2027-01-19",
      benefits_received: ["Counseling Services", "Medical Assistance"]
    },
    {
      id: 6,
      pwd_id: "PWD-2024-0006",
      reference_no: "PWD-20240120-0006",
      last_name: "Fernandez",
      first_name: "Manuel",
      middle_name: "V",
      gender: "Male",
      birth_date: "1975-04-18",
      age: 49,
      civil_status: "Married",
      contact: "09567890123",
      email: "manuel.fernandez@email.com",
      address: "987 Mabuhay St., Barangay San Antonio, Makati",
      disability_type: "Physical Disability",
      disability_cause: "Stroke",
      disability_severity: "Severe",
      pwd_status: "Active",
      registration_date: "2024-01-20",
      expiry_date: "2027-01-20",
      benefits_received: ["Physical Therapy", "Home Care Service"]
    },
    {
      id: 7,
      pwd_id: "PWD-2024-0007",
      reference_no: "PWD-20240121-0007",
      last_name: "Mendoza",
      first_name: "Ana",
      middle_name: "L",
      gender: "Female",
      birth_date: "1995-07-30",
      age: 29,
      civil_status: "Married",
      contact: "09678901234",
      email: "ana.mendoza@email.com",
      address: "147 Del Pilar St., Barangay San Isidro, Parañaque",
      disability_type: "Multiple Disabilities",
      disability_cause: "Congenital",
      disability_severity: "Severe",
      pwd_status: "Active",
      registration_date: "2024-01-21",
      expiry_date: "2027-01-21",
      benefits_received: ["Assistive Devices", "Medical Assistance", "Education Support"]
    },
    {
      id: 8,
      pwd_id: "PWD-2024-0008",
      reference_no: "PWD-20240122-0008",
      last_name: "Villanueva",
      first_name: "Antonio",
      middle_name: "S",
      gender: "Male",
      birth_date: "1980-11-12",
      age: 44,
      civil_status: "Widowed",
      contact: "09789012345",
      email: "antonio.villanueva@email.com",
      address: "258 Gomez St., Barangay San Roque, Taguig",
      disability_type: "Hearing Impairment",
      disability_cause: "Illness",
      disability_severity: "Profound",
      pwd_status: "Inactive",
      registration_date: "2024-01-22",
      expiry_date: "2027-01-22",
      benefits_received: []
    },
    {
      id: 9,
      pwd_id: "PWD-2024-0009",
      reference_no: "PWD-20240123-0009",
      last_name: "Torres",
      first_name: "Luz",
      middle_name: "M",
      gender: "Female",
      birth_date: "1990-01-25",
      age: 35,
      civil_status: "Single",
      contact: "09890123456",
      email: "luz.torres@email.com",
      address: "369 Rizal St., Barangay Pinagbuhatan, Pasig",
      disability_type: "Visual Impairment",
      disability_cause: "Genetic",
      disability_severity: "Moderate",
      pwd_status: "Active",
      registration_date: "2024-01-23",
      expiry_date: "2027-01-23",
      benefits_received: ["Assistive Devices", "Job Placement"]
    },
    {
      id: 10,
      pwd_id: "PWD-2024-0010",
      reference_no: "PWD-20240124-0010",
      last_name: "Aquino",
      first_name: "Rosa",
      middle_name: "C",
      gender: "Female",
      birth_date: "1986-05-08",
      age: 38,
      civil_status: "Married",
      contact: "09901234567",
      email: "rosa.aquino@email.com",
      address: "741 Luna St., Barangay San Nicolas, Pasig",
      disability_type: "Intellectual Disability",
      disability_cause: "Developmental",
      disability_severity: "Mild",
      pwd_status: "Expired",
      registration_date: "2020-01-24",
      expiry_date: "2023-01-24",
      benefits_received: []
    }
  ];

  let currentPage = 1;
  const rowsPerPage = 8;
  let filteredData = [...pwdData];
  let currentViewId = null;

  // Function to render table
  function renderTable() {
    const start = (currentPage - 1) * rowsPerPage;
    const end = start + rowsPerPage;
    const pageData = filteredData.slice(start, end);
    
    const tbody = document.getElementById('pwdTableBody');
    
    if (pageData.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="9" class="px-6 py-12 text-center text-gray-500">
            <i class="fas fa-wheelchair text-4xl mb-2 block"></i>
            No PWD records found
          </td>
        </tr>
      `;
      return;
    }
    
    tbody.innerHTML = pageData.map(pwd => {
      // Disability type badge color
      let disabilityBadgeClass = '';
      if (pwd.disability_type === 'Physical Disability') disabilityBadgeClass = 'bg-blue-100 text-blue-700';
      else if (pwd.disability_type === 'Visual Impairment') disabilityBadgeClass = 'bg-indigo-100 text-indigo-700';
      else if (pwd.disability_type === 'Hearing Impairment') disabilityBadgeClass = 'bg-purple-100 text-purple-700';
      else if (pwd.disability_type === 'Intellectual Disability') disabilityBadgeClass = 'bg-orange-100 text-orange-700';
      else if (pwd.disability_type === 'Psychosocial Disability') disabilityBadgeClass = 'bg-pink-100 text-pink-700';
      else disabilityBadgeClass = 'bg-red-100 text-red-700';
      
      // PWD status badge
      let pwdStatusBadgeClass = '';
      if (pwd.pwd_status === 'Active') pwdStatusBadgeClass = 'bg-green-100 text-green-700';
      else if (pwd.pwd_status === 'Inactive') pwdStatusBadgeClass = 'bg-yellow-100 text-yellow-700';
      else pwdStatusBadgeClass = 'bg-red-100 text-red-700';
      
      return `
        <tr class="table-row border-b hover:bg-gray-50">
          <td class="px-6 py-4 whitespace-nowrap">
            <span class="text-sm font-medium text-gray-900">${pwd.pwd_id}</span>
            <p class="text-xs text-gray-500">${pwd.reference_no}</p>
          </div>
          </td>
          <td class="px-6 py-4 whitespace-nowrap">
            <div class="text-sm font-medium text-gray-900">${pwd.last_name}, ${pwd.first_name} ${pwd.middle_name}</div>
           </div>
          </td>
          <td class="px-6 py-4 whitespace-nowrap">
            <span class="px-2 py-1 text-xs rounded-full ${pwd.gender === 'Male' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700'}">
              ${pwd.gender}
            </span>
           </div>
          </td>
          <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">${pwd.age}</div>
          </td>
          <td class="px-6 py-4 whitespace-nowrap">
            <span class="px-2 py-1 text-xs rounded-full ${disabilityBadgeClass} disability-badge">
              ${pwd.disability_type}
            </span>
           </div>
          </td>
          <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">${pwd.civil_status}</div>
          </td>
          <td class="px-6 py-4 whitespace-nowrap">
            <div class="text-sm text-gray-900">${pwd.contact}</div>
            <div class="text-xs text-gray-500">${pwd.email}</div>
           </div>
          </td>
          <td class="px-6 py-4 whitespace-nowrap">
            <span class="px-2 py-1 text-xs rounded-full ${pwdStatusBadgeClass}">
              ${pwd.pwd_status}
            </span>
           </div>
          </td>
          <td class="px-6 py-4 whitespace-nowrap text-sm">
            <button onclick="viewPwd(${pwd.id})" class="text-blue-600 hover:text-blue-800 action-btn mr-2" title="View">
              <i class="fas fa-eye"></i>
            </button>
            <button onclick="editPwd(${pwd.id})" class="text-green-600 hover:text-green-800 action-btn mr-2" title="Edit">
              <i class="fas fa-edit"></i>
            </button>
            <button onclick="togglePwdStatus(${pwd.id})" class="text-yellow-600 hover:text-yellow-800 action-btn mr-2" title="Toggle Status">
              <i class="fas ${pwd.pwd_status === 'Active' ? 'fa-pause-circle' : 'fa-play-circle'}"></i>
            </button>
            <button onclick="deletePwd(${pwd.id})" class="text-red-600 hover:text-red-800 action-btn" title="Delete">
              <i class="fas fa-trash"></i>
            </button>
           </div>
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
    const male = filteredData.filter(p => p.gender === 'Male').length;
    const female = filteredData.filter(p => p.gender === 'Female').length;
    const physical = filteredData.filter(p => p.disability_type === 'Physical Disability').length;
    const thisMonth = filteredData.filter(p => p.registration_date.startsWith('2024-01')).length;
    const active = filteredData.filter(p => p.pwd_status === 'Active').length;
    
    document.getElementById('totalCount').textContent = total;
    document.getElementById('maleCount').textContent = male;
    document.getElementById('femaleCount').textContent = female;
    document.getElementById('physicalCount').textContent = physical;
    document.getElementById('monthCount').textContent = thisMonth;
    document.getElementById('activeCount').textContent = active;
  }

  // Apply filters
  function applyFilters() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const genderFilter = document.getElementById('genderFilter').value;
    const disabilityFilter = document.getElementById('disabilityFilter').value;
    const civilStatusFilter = document.getElementById('statusFilter').value;
    const pwdStatusFilter = document.getElementById('pwdStatusFilter').value;
    
    filteredData = pwdData.filter(pwd => {
      // Search filter
      const fullName = `${pwd.last_name} ${pwd.first_name} ${pwd.middle_name}`.toLowerCase();
      const matchesSearch = fullName.includes(searchTerm) || 
                           pwd.pwd_id.toLowerCase().includes(searchTerm) ||
                           pwd.reference_no.toLowerCase().includes(searchTerm);
      
      // Gender filter
      const matchesGender = !genderFilter || pwd.gender === genderFilter;
      
      // Disability type filter
      const matchesDisability = !disabilityFilter || pwd.disability_type === disabilityFilter;
      
      // Civil status filter
      const matchesCivilStatus = !civilStatusFilter || pwd.civil_status === civilStatusFilter;
      
      // PWD status filter
      const matchesPwdStatus = !pwdStatusFilter || pwd.pwd_status === pwdStatusFilter;
      
      return matchesSearch && matchesGender && matchesDisability && matchesCivilStatus && matchesPwdStatus;
    });
    
    currentPage = 1;
    renderTable();
  }

  // View PWD details
  function viewPwd(id) {
    const pwd = pwdData.find(p => p.id === id);
    if (!pwd) return;
    currentViewId = id;
    
    const disabilityIcon = {
      'Physical Disability': 'fa-handicap',
      'Visual Impairment': 'fa-eye-slash',
      'Hearing Impairment': 'fa-deaf',
      'Intellectual Disability': 'fa-brain',
      'Psychosocial Disability': 'fa-heart-broken',
      'Multiple Disabilities': 'fa-wheelchair'
    }[pwd.disability_type] || 'fa-user';
    
    const benefitsList = pwd.benefits_received && pwd.benefits_received.length > 0 
      ? pwd.benefits_received.map(b => `<span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">${b}</span>`).join(' ')
      : '<span class="text-sm text-gray-400">No benefits received yet</span>';
    
    const content = `
      <div class="space-y-4">
        <div class="flex items-center gap-3">
          <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
            <i class="fas ${disabilityIcon} text-2xl text-blue-600"></i>
          </div>
          <div>
            <h4 class="text-xl font-bold text-gray-800">${pwd.first_name} ${pwd.last_name}</h4>
            <p class="text-sm text-gray-500 font-mono">${pwd.pwd_id} | ${pwd.reference_no}</p>
          </div>
        </div>
        
        <div class="grid grid-cols-2 gap-4 pt-4 border-t">
          <div>
            <p class="text-xs text-gray-500">Full Name</p>
            <p class="text-sm font-medium text-gray-800">${pwd.last_name}, ${pwd.first_name} ${pwd.middle_name}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Age / Gender</p>
            <p class="text-sm text-gray-800">${pwd.age} years old / ${pwd.gender}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Civil Status</p>
            <p class="text-sm text-gray-800">${pwd.civil_status}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Birth Date</p>
            <p class="text-sm text-gray-800">${pwd.birth_date}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Disability Type</p>
            <p class="text-sm font-medium text-gray-800">${pwd.disability_type}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Disability Cause</p>
            <p class="text-sm text-gray-800">${pwd.disability_cause}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Severity</p>
            <p class="text-sm text-gray-800">${pwd.disability_severity}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">PWD Status</p>
            <p class="text-sm font-medium ${pwd.pwd_status === 'Active' ? 'text-green-600' : 'text-red-600'}">${pwd.pwd_status}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Contact Number</p>
            <p class="text-sm text-gray-800">${pwd.contact}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Email Address</p>
            <p class="text-sm text-gray-800">${pwd.email}</p>
          </div>
          <div class="col-span-2">
            <p class="text-xs text-gray-500">Address</p>
            <p class="text-sm text-gray-800">${pwd.address}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Registration Date</p>
            <p class="text-sm text-gray-800">${pwd.registration_date}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">ID Expiry Date</p>
            <p class="text-sm text-gray-800">${pwd.expiry_date}</p>
          </div>
          <div class="col-span-2">
            <p class="text-xs text-gray-500">Benefits Received</p>
            <div class="flex flex-wrap gap-2 mt-1">${benefitsList}</div>
          </div>
        </div>
      </div>
    `;
    
    document.getElementById('viewPwdContent').innerHTML = content;
    document.getElementById('viewPwdModal').classList.remove('hidden');
  }
  
  function closeViewModal() {
    document.getElementById('viewPwdModal').classList.add('hidden');
    currentViewId = null;
  }
  
  // Edit from view modal
  document.getElementById('editFromViewBtn').addEventListener('click', function() {
    if (currentViewId) {
      closeViewModal();
      editPwd(currentViewId);
    }
  });
  
  function editPwd(id) {
    const pwd = pwdData.find(p => p.id === id);
    alert(`Edit PWD: ${pwd.first_name} ${pwd.last_name}\nRedirecting to edit page...`);
    // window.location.href = `edit_pwd.php?id=${id}`;
  }
  
  function togglePwdStatus(id) {
    const pwd = pwdData.find(p => p.id === id);
    if (pwd) {
      let newStatus = '';
      if (pwd.pwd_status === 'Active') newStatus = 'Inactive';
      else if (pwd.pwd_status === 'Inactive') newStatus = 'Active';
      else newStatus = 'Active';
      
      if (confirm(`Are you sure you want to change ${pwd.first_name} ${pwd.last_name}'s status to ${newStatus}?`)) {
        pwd.pwd_status = newStatus;
        applyFilters();
        alert(`PWD status updated to ${newStatus} successfully!`);
      }
    }
  }
  
  function deletePwd(id) {
    const pwd = pwdData.find(p => p.id === id);
    if (pwd && confirm(`Are you sure you want to delete ${pwd.first_name} ${pwd.last_name}'s record? This action cannot be undone.`)) {
      const index = pwdData.findIndex(p => p.id === id);
      if (index !== -1) {
        pwdData.splice(index, 1);
        applyFilters();
        alert('PWD record deleted successfully!');
      }
    }
  }

  // Event listeners
  document.getElementById('searchInput').addEventListener('input', applyFilters);
  document.getElementById('genderFilter').addEventListener('change', applyFilters);
  document.getElementById('disabilityFilter').addEventListener('change', applyFilters);
  document.getElementById('statusFilter').addEventListener('change', applyFilters);
  document.getElementById('pwdStatusFilter').addEventListener('change', applyFilters);
  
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
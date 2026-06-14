<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Senior Citizens</title>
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
        <h1 class="text-3xl font-bold text-gray-800">Manage Senior Citizens</h1>
        <p class="text-gray-600 mt-1">View and manage all registered senior citizens in the system</p>
      </div>
      <div class="mt-4 md:mt-0">
        <button onclick="location.href='register_senior.php'" 
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition shadow-md flex items-center">
          <i class="fas fa-user-plus mr-2"></i> Register New Senior
        </button>
      </div>
    </div>
  </div>

  <!-- Search and Filter Bar -->
  <div class="bg-white rounded-xl shadow-md p-4 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Search</label>
        <input type="text" id="searchInput" placeholder="Name, OSCA ID, or Reference..." 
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
        <label class="block text-xs font-medium text-gray-700 mb-1">Civil Status</label>
        <select id="statusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          <option value="">All</option>
          <option value="Single">Single</option>
          <option value="Married">Married</option>
          <option value="Widowed">Widowed</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Age Group</label>
        <select id="ageFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          <option value="">All</option>
          <option value="60-70">60-70 years</option>
          <option value="71-80">71-80 years</option>
          <option value="80+">80+ years</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Statistics Summary -->
  <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Total Seniors</p>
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
      <p class="text-xs text-gray-500">This Month</p>
      <p class="text-2xl font-bold text-orange-600" id="monthCount">0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Average Age</p>
      <p class="text-2xl font-bold text-green-600" id="avgAge">0</p>
    </div>
  </div>

  <!-- Senior Citizens Table -->
  <div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">OSCA ID</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Full Name</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gender</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Age</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Civil Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registration Date</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody id="seniorTableBody" class="bg-white divide-y divide-gray-200">
          <!-- Data will be populated here -->
        </tbody>
      </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t flex items-center justify-between">
      <div class="text-sm text-gray-700">
        Showing <span id="startEntry">0</span> to <span id="endEntry">0</span> of <span id="totalEntries">0</span> entries
      </div>
      <div class="flex space-x-2">
        <button id="prevPage" class="px-3 py-1 border rounded-lg hover:bg-gray-50 disabled:opacity-50" disabled>Previous</button>
        <button id="nextPage" class="px-3 py-1 border rounded-lg hover:bg-gray-50 disabled:opacity-50">Next</button>
      </div>
    </div>
  </div>

</main>

<script src="../assets/toggle.js"></script>

<script>
  // Dummy Data for Senior Citizens
  const seniorData = [
    { 
      id: 1,
      osca_id: "OSCA-2024-0001",
      reference_no: "SC-20240115-0001",
      last_name: "Santos",
      first_name: "Maria",
      middle_name: "Cruz",
      gender: "Female",
      birth_date: "1954-03-15",
      age: 70,
      civil_status: "Married",
      contact: "09123456789",
      email: "maria.santos@email.com",
      address: "123 Rizal St., Barangay San Juan, Manila",
      registration_date: "2024-01-15",
      status: "Active"
    },
    {
      id: 2,
      osca_id: "OSCA-2024-0002",
      reference_no: "SC-20240116-0002",
      last_name: "Reyes",
      first_name: "Jose",
      middle_name: "M",
      gender: "Male",
      birth_date: "1952-08-22",
      age: 72,
      civil_status: "Widowed",
      contact: "09187654321",
      email: "jose.reyes@email.com",
      address: "456 Mabini St., Barangay Poblacion, Quezon City",
      registration_date: "2024-01-16",
      status: "Active"
    },
    {
      id: 3,
      osca_id: "OSCA-2024-0003",
      reference_no: "SC-20240117-0003",
      last_name: "Cruz",
      first_name: "Elena",
      middle_name: "G",
      gender: "Female",
      birth_date: "1958-06-10",
      age: 66,
      civil_status: "Single",
      contact: "09234567890",
      email: "elena.cruz@email.com",
      address: "789 Bonifacio St., Barangay Central, Caloocan",
      registration_date: "2024-01-17",
      status: "Active"
    },
    {
      id: 4,
      osca_id: "OSCA-2024-0004",
      reference_no: "SC-20240118-0004",
      last_name: "Garcia",
      first_name: "Ramon",
      middle_name: "D",
      gender: "Male",
      birth_date: "1942-12-05",
      age: 82,
      civil_status: "Married",
      contact: "09345678901",
      email: "ramon.garcia@email.com",
      address: "321 Luna St., Barangay Riverside, Pasig",
      registration_date: "2024-01-18",
      status: "Active"
    },
    {
      id: 5,
      osca_id: "OSCA-2024-0005",
      reference_no: "SC-20240119-0005",
      last_name: "Lopez",
      first_name: "Teresa",
      middle_name: "R",
      gender: "Female",
      birth_date: "1955-09-28",
      age: 69,
      civil_status: "Widowed",
      contact: "09456789012",
      email: "teresa.lopez@email.com",
      address: "654 Rizal Ave., Barangay Holy Spirit, Pasig",
      registration_date: "2024-01-19",
      status: "Active"
    },
    {
      id: 6,
      osca_id: "OSCA-2024-0006",
      reference_no: "SC-20240120-0006",
      last_name: "Fernandez",
      first_name: "Manuel",
      middle_name: "V",
      gender: "Male",
      birth_date: "1948-04-18",
      age: 76,
      civil_status: "Married",
      contact: "09567890123",
      email: "manuel.fernandez@email.com",
      address: "987 Mabuhay St., Barangay San Antonio, Makati",
      registration_date: "2024-01-20",
      status: "Active"
    },
    {
      id: 7,
      osca_id: "OSCA-2024-0007",
      reference_no: "SC-20240121-0007",
      last_name: "Mendoza",
      first_name: "Ana",
      middle_name: "L",
      gender: "Female",
      birth_date: "1959-07-30",
      age: 65,
      civil_status: "Married",
      contact: "09678901234",
      email: "ana.mendoza@email.com",
      address: "147 Del Pilar St., Barangay San Isidro, Parañaque",
      registration_date: "2024-01-21",
      status: "Active"
    },
    {
      id: 8,
      osca_id: "OSCA-2024-0008",
      reference_no: "SC-20240122-0008",
      last_name: "Villanueva",
      first_name: "Antonio",
      middle_name: "S",
      gender: "Male",
      birth_date: "1945-11-12",
      age: 79,
      civil_status: "Widowed",
      contact: "09789012345",
      email: "antonio.villanueva@email.com",
      address: "258 Gomez St., Barangay San Roque, Taguig",
      registration_date: "2024-01-22",
      status: "Active"
    },
    {
      id: 9,
      osca_id: "OSCA-2024-0009",
      reference_no: "SC-20240123-0009",
      last_name: "Torres",
      first_name: "Luz",
      middle_name: "M",
      gender: "Female",
      birth_date: "1951-01-25",
      age: 73,
      civil_status: "Single",
      contact: "09890123456",
      email: "luz.torres@email.com",
      address: "369 Rizal St., Barangay Pinagbuhatan, Pasig",
      registration_date: "2024-01-23",
      status: "Active"
    },
    {
      id: 10,
      osca_id: "OSCA-2024-0010",
      reference_no: "SC-20240124-0010",
      last_name: "Aquino",
      first_name: "Rosa",
      middle_name: "C",
      gender: "Female",
      birth_date: "1956-05-08",
      age: 68,
      civil_status: "Married",
      contact: "09901234567",
      email: "rosa.aquino@email.com",
      address: "741 Luna St., Barangay San Nicolas, Pasig",
      registration_date: "2024-01-24",
      status: "Active"
    }
  ];

  let currentPage = 1;
  const rowsPerPage = 8;
  let filteredData = [...seniorData];

  // Function to render table
  function renderTable() {
    const start = (currentPage - 1) * rowsPerPage;
    const end = start + rowsPerPage;
    const pageData = filteredData.slice(start, end);
    
    const tbody = document.getElementById('seniorTableBody');
    
    if (pageData.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="8" class="px-6 py-12 text-center text-gray-500">
            <i class="fas fa-database text-4xl mb-2 block"></i>
            No senior citizens found
          </td>
        </tr>
      `;
      return;
    }
    
    tbody.innerHTML = pageData.map(senior => `
      <tr class="table-row border-b hover:bg-gray-50">
        <td class="px-6 py-4 whitespace-nowrap">
          <span class="text-sm font-medium text-gray-900">${senior.osca_id}</span>
          <p class="text-xs text-gray-500">${senior.reference_no}</p>
        </td>
        <td class="px-6 py-4 whitespace-nowrap">
          <div class="text-sm font-medium text-gray-900">${senior.last_name}, ${senior.first_name} ${senior.middle_name}</div>
        </td>
        <td class="px-6 py-4 whitespace-nowrap">
          <span class="px-2 py-1 text-xs rounded-full ${senior.gender === 'Male' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700'}">
            ${senior.gender}
          </span>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">${senior.age}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">${senior.civil_status}</td>
        <td class="px-6 py-4 whitespace-nowrap">
          <div class="text-sm text-gray-900">${senior.contact}</div>
          <div class="text-xs text-gray-500">${senior.email}</div>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">${senior.registration_date}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm">
          <button onclick="viewSenior(${senior.id})" class="text-blue-600 hover:text-blue-800 action-btn mr-2" title="View">
            <i class="fas fa-eye"></i>
          </button>
          <button onclick="editSenior(${senior.id})" class="text-green-600 hover:text-green-800 action-btn mr-2" title="Edit">
            <i class="fas fa-edit"></i>
          </button>
          <button onclick="deleteSenior(${senior.id})" class="text-red-600 hover:text-red-800 action-btn" title="Delete">
            <i class="fas fa-trash"></i>
          </button>
        </td>
      </tr>
    `).join('');
    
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
    const male = filteredData.filter(s => s.gender === 'Male').length;
    const female = filteredData.filter(s => s.gender === 'Female').length;
    
    // This month registrations (January in dummy data)
    const thisMonth = filteredData.filter(s => s.registration_date.startsWith('2024-01')).length;
    
    // Average age
    const avgAge = total > 0 ? Math.round(filteredData.reduce((sum, s) => sum + s.age, 0) / total) : 0;
    
    document.getElementById('totalCount').textContent = total;
    document.getElementById('maleCount').textContent = male;
    document.getElementById('femaleCount').textContent = female;
    document.getElementById('monthCount').textContent = thisMonth;
    document.getElementById('avgAge').textContent = avgAge;
  }

  // Filter function
  function applyFilters() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const genderFilter = document.getElementById('genderFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;
    const ageFilter = document.getElementById('ageFilter').value;
    
    filteredData = seniorData.filter(senior => {
      // Search filter
      const fullName = `${senior.last_name} ${senior.first_name} ${senior.middle_name}`.toLowerCase();
      const matchesSearch = fullName.includes(searchTerm) || 
                           senior.osca_id.toLowerCase().includes(searchTerm) ||
                           senior.reference_no.toLowerCase().includes(searchTerm);
      
      // Gender filter
      const matchesGender = !genderFilter || senior.gender === genderFilter;
      
      // Civil status filter
      const matchesStatus = !statusFilter || senior.civil_status === statusFilter;
      
      // Age filter
      let matchesAge = true;
      if (ageFilter === '60-70') matchesAge = senior.age >= 60 && senior.age <= 70;
      else if (ageFilter === '71-80') matchesAge = senior.age >= 71 && senior.age <= 80;
      else if (ageFilter === '80+') matchesAge = senior.age >= 81;
      
      return matchesSearch && matchesGender && matchesStatus && matchesAge;
    });
    
    currentPage = 1;
    renderTable();
  }

  // Action functions
  function viewSenior(id) {
    const senior = seniorData.find(s => s.id === id);
    alert(`Viewing Senior: ${senior.first_name} ${senior.last_name}\nOSCA ID: ${senior.osca_id}\nContact: ${senior.contact}`);
    // You can redirect to view page: window.location.href = `view_senior.php?id=${id}`;
  }
  
  function editSenior(id) {
    const senior = seniorData.find(s => s.id === id);
    alert(`Edit Senior: ${senior.first_name} ${senior.last_name}\nRedirecting to edit page...`);
    // window.location.href = `edit_senior.php?id=${id}`;
  }
  
  function deleteSenior(id) {
    if (confirm('Are you sure you want to delete this senior citizen record?')) {
      const index = seniorData.findIndex(s => s.id === id);
      if (index !== -1) {
        seniorData.splice(index, 1);
        applyFilters();
        alert('Senior citizen record deleted successfully!');
      }
    }
  }

  // Event listeners
  document.getElementById('searchInput').addEventListener('input', applyFilters);
  document.getElementById('genderFilter').addEventListener('change', applyFilters);
  document.getElementById('statusFilter').addEventListener('change', applyFilters);
  document.getElementById('ageFilter').addEventListener('change', applyFilters);
  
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
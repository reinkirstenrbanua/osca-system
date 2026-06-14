<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage PWD Services | Social Work Office</title>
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
    .service-card {
      transition: all 0.3s ease;
    }
    .service-card:hover {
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
        <h1 class="text-3xl font-bold text-gray-800">Manage PWD Services</h1>
        <p class="text-gray-600 mt-1">Create, edit, and manage all support services for Persons with Disability (PWD)</p>
      </div>
      <div class="mt-4 md:mt-0">
        <button onclick="openAddServiceModal()" 
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition shadow-md flex items-center">
          <i class="fas fa-plus-circle mr-2"></i> Add New PWD Service
        </button>
      </div>
    </div>
  </div>

  <!-- Search and Filter Bar -->
  <div class="bg-white rounded-xl shadow-md p-4 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
      <div class="md:col-span-2">
        <label class="block text-xs font-medium text-gray-700 mb-1">Search</label>
        <input type="text" id="searchInput" placeholder="Service name, code, or description..." 
               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Service Type</label>
        <select id="typeFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          <option value="">All Types</option>
          <option value="Healthcare">Healthcare</option>
          <option value="Rehabilitation">Rehabilitation</option>
          <option value="Employment">Employment</option>
          <option value="Education">Education</option>
          <option value="Social Services">Social Services</option>
          <option value="Legal Assistance">Legal Assistance</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1">Disability Type</label>
        <select id="disabilityFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          <option value="">All Types</option>
          <option value="All Disabilities">All Disabilities</option>
          <option value="Physical Disability">Physical Disability</option>
          <option value="Visual Impairment">Visual Impairment</option>
          <option value="Hearing Impairment">Hearing Impairment</option>
          <option value="Intellectual Disability">Intellectual Disability</option>
          <option value="Psychosocial Disability">Psychosocial Disability</option>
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
    </div>
  </div>

  <!-- Statistics Summary -->
  <div class="grid grid-cols-2 md:grid-cols-6 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Total Services</p>
      <p class="text-2xl font-bold text-blue-600" id="totalCount">0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Healthcare</p>
      <p class="text-2xl font-bold text-emerald-600" id="healthcareCount">0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Rehabilitation</p>
      <p class="text-2xl font-bold text-purple-600" id="rehabCount">0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Employment</p>
      <p class="text-2xl font-bold text-orange-600" id="employmentCount">0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Education</p>
      <p class="text-2xl font-bold text-pink-600" id="educationCount">0</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
      <p class="text-xs text-gray-500">Active Services</p>
      <p class="text-2xl font-bold text-green-600" id="activeCount">0</p>
    </div>
  </div>

  <!-- PWD Services Table -->
  <div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service Code</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service Name</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Provider</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Disability Type</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Beneficiaries</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody id="serviceTableBody" class="bg-white divide-y divide-gray-200">
          <!-- Data will be populated here -->
        </tbody>
      </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t flex items-center justify-between">
      <div class="text-sm text-gray-700">
        Showing <span id="startEntry">0</span> to <span id="endEntry">0</span> of <span id="totalEntries">0</span> PWD services
      </div>
      <div class="flex space-x-2">
        <button id="prevPage" class="px-3 py-1 border rounded-lg hover:bg-gray-50 disabled:opacity-50" disabled>Previous</button>
        <button id="nextPage" class="px-3 py-1 border rounded-lg hover:bg-gray-50 disabled:opacity-50">Next</button>
      </div>
    </div>
  </div>

</main>

<!-- Add/Edit PWD Service Modal -->
<div id="serviceModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden transition-all duration-300">
  <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-lg bg-white">
    <div class="flex justify-between items-center pb-3 border-b">
      <h3 id="modalTitle" class="text-xl font-semibold text-gray-900">Add New PWD Service</h3>
      <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
        <i class="fas fa-times text-xl"></i>
      </button>
    </div>
    
    <form id="serviceForm" class="mt-4 space-y-4">
      <input type="hidden" id="serviceId" value="">
      
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Service Code *</label>
          <input type="text" id="serviceCode" required 
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                 placeholder="e.g., PWD-SVC-001">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Service Name *</label>
          <input type="text" id="serviceName" required 
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                 placeholder="e.g., Physical Therapy Service">
        </div>
      </div>
      
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Service Type *</label>
          <select id="serviceType" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <option value="">Select Type</option>
            <option value="Healthcare">Healthcare</option>
            <option value="Rehabilitation">Rehabilitation</option>
            <option value="Employment">Employment</option>
            <option value="Education">Education</option>
            <option value="Social Services">Social Services</option>
            <option value="Legal Assistance">Legal Assistance</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Service Provider *</label>
          <input type="text" id="provider" required 
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                 placeholder="e.g., City Health Office, NGO Partner">
        </div>
      </div>
      
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Disability Type *</label>
          <select id="disabilityType" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <option value="">Select Disability Type</option>
            <option value="All Disabilities">All Disabilities</option>
            <option value="Physical Disability">Physical Disability</option>
            <option value="Visual Impairment">Visual Impairment</option>
            <option value="Hearing Impairment">Hearing Impairment</option>
            <option value="Intellectual Disability">Intellectual Disability</option>
            <option value="Psychosocial Disability">Psychosocial Disability</option>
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
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
        <textarea id="description" rows="3" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                  placeholder="Detailed description of the PWD service..."></textarea>
      </div>
      
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Schedule</label>
          <input type="text" id="schedule" 
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                 placeholder="e.g., Monday-Friday, 8AM-5PM">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Location/Venue</label>
          <input type="text" id="location" 
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                 placeholder="e.g., City Social Welfare Office">
        </div>
      </div>
      
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Contact Person</label>
          <input type="text" id="contactPerson" 
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                 placeholder="Name of contact person">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Contact Number</label>
          <input type="text" id="contactNumber" 
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                 placeholder="Contact number">
        </div>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Requirements</label>
        <textarea id="requirements" rows="2" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                  placeholder="List of requirements (one per line)"></textarea>
      </div>
      
      <div class="flex gap-3 pt-4">
        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg transition">
          Save PWD Service
        </button>
        <button type="button" onclick="closeModal()" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 rounded-lg transition">
          Cancel
        </button>
      </div>
    </form>
  </div>
</div>

<!-- View PWD Service Modal -->
<div id="viewServiceModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden transition-all duration-300">
  <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-lg bg-white">
    <div class="flex justify-between items-center pb-3 border-b">
      <h3 class="text-xl font-semibold text-gray-900">PWD Service Details</h3>
      <button onclick="closeViewModal()" class="text-gray-400 hover:text-gray-600">
        <i class="fas fa-times text-xl"></i>
      </button>
    </div>
    <div id="viewServiceContent" class="mt-4">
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
  // PWD Services Data
  let servicesData = [
    { 
      id: 1,
      service_code: "PWD-SVC-001",
      service_name: "Physical Therapy and Rehabilitation",
      service_type: "Rehabilitation",
      provider: "City Health Office",
      description: "Free physical therapy sessions for PWDs with mobility issues. Includes assessment and treatment plans.",
      disability_type: "Physical Disability",
      status: "Active",
      beneficiaries: 156,
      schedule: "Monday, Wednesday, Friday - 9AM to 4PM",
      location: "City Health Center, 2nd Floor",
      contact_person: "Dr. Maria Santos",
      contact_number: "09123456789",
      requirements: "PWD ID\nMedical Certificate\nBarangay Clearance",
      created_date: "2024-01-15"
    },
    {
      id: 2,
      service_code: "PWD-SVC-002",
      service_name: "Job Placement Assistance",
      service_type: "Employment",
      provider: "Public Employment Service Office (PESO)",
      description: "Job matching, resume writing assistance, and employment facilitation for qualified PWDs.",
      disability_type: "All Disabilities",
      status: "Active",
      beneficiaries: 234,
      schedule: "Monday-Friday, 8AM-5PM",
      location: "PESO Office, City Hall",
      contact_person: "Mr. Ricardo Gomez",
      contact_number: "09234567890",
      requirements: "PWD ID\nResume/Bio-data\nEmployment Application Form",
      created_date: "2024-01-16"
    },
    {
      id: 3,
      service_code: "PWD-SVC-003",
      service_name: "Sign Language Interpretation",
      service_type: "Social Services",
      provider: "PWD Affairs Office",
      description: "Free sign language interpretation services for medical, legal, and government transactions.",
      disability_type: "Hearing Impairment",
      status: "Active",
      beneficiaries: 89,
      schedule: "By appointment only",
      location: "PWD Affairs Office",
      contact_person: "Ms. Anna Rivera",
      contact_number: "09345678901",
      requirements: "PWD ID\nAppointment Letter\nPurpose of Transaction",
      created_date: "2024-01-17"
    },
    {
      id: 4,
      service_code: "PWD-SVC-004",
      service_name: "Skills Training and Livelihood Workshop",
      service_type: "Employment",
      provider: "Technical Education and Skills Development Authority (TESDA)",
      description: "Free skills training including computer literacy, handicraft making, and small business management.",
      disability_type: "All Disabilities",
      status: "Active",
      beneficiaries: 312,
      schedule: "Quarterly (January, April, July, October)",
      location: "TESDA Training Center",
      contact_person: "Mr. Benjamin Cruz",
      contact_number: "09456789012",
      requirements: "PWD ID\nTraining Application Form\nMedical Clearance",
      created_date: "2024-01-18"
    },
    {
      id: 5,
      service_code: "PWD-SVC-005",
      service_name: "Assistive Device Distribution",
      service_type: "Healthcare",
      provider: "Department of Social Welfare and Development (DSWD)",
      description: "Distribution of wheelchairs, canes, hearing aids, and other assistive devices for PWDs.",
      disability_type: "All Disabilities",
      status: "Active",
      beneficiaries: 178,
      schedule: "First week of every month",
      location: "DSWD Field Office",
      contact_person: "Ms. Cecilia Mendoza",
      contact_number: "09567890123",
      requirements: "PWD ID\nMedical Prescription\nAssessment Report",
      created_date: "2024-01-19"
    },
    {
      id: 6,
      service_code: "PWD-SVC-006",
      service_name: "Special Education (SPED) Support",
      service_type: "Education",
      provider: "Department of Education (DepEd)",
      description: "Educational assistance for PWD children including learning materials and therapy sessions.",
      disability_type: "Intellectual Disability",
      status: "Active",
      beneficiaries: 145,
      schedule: "Monday-Friday during school hours",
      location: "SPED Centers in District Schools",
      contact_person: "Dr. Elena Fernandez",
      contact_number: "09678901234",
      requirements: "PWD ID\nPsychological Assessment\nSchool Enrollment Form",
      created_date: "2024-01-20"
    },
    {
      id: 7,
      service_code: "PWD-SVC-007",
      service_name: "Free Medical and Dental Mission",
      service_type: "Healthcare",
      provider: "City Health Office",
      description: "Quarterly medical and dental mission providing free checkups, medicines, and dental services.",
      disability_type: "All Disabilities",
      status: "Active",
      beneficiaries: 423,
      schedule: "Every March, June, September, December",
      location: "Various Barangay Health Centers",
      contact_person: "Dr. Ramon Villanueva",
      contact_number: "09789012345",
      requirements: "PWD ID\nBarangay Clearance",
      created_date: "2024-01-21"
    },
    {
      id: 8,
      service_code: "PWD-SVC-008",
      service_name: "Legal Assistance and Counselling",
      service_type: "Legal Assistance",
      provider: "Public Attorney's Office (PAO)",
      description: "Free legal advice, counselling, and representation for PWDs in legal matters.",
      disability_type: "All Disabilities",
      status: "Active",
      beneficiaries: 67,
      schedule: "Tuesday and Thursday, 9AM-3PM",
      location: "PAO Office, City Hall",
      contact_person: "Atty. Maria Clara Santos",
      contact_number: "09890123456",
      requirements: "PWD ID\nDocuments related to case\nBarangay Certificate",
      created_date: "2024-01-22"
    },
    {
      id: 9,
      service_code: "PWD-SVC-009",
      service_name: "Home Care Services for Bedridden PWDs",
      service_type: "Healthcare",
      provider: "Home Health Care Unit",
      description: "Home visitation and nursing care for bedridden PWDs including wound care and monitoring.",
      disability_type: "Physical Disability",
      status: "Active",
      beneficiaries: 45,
      schedule: "By appointment, weekly visits",
      location: "Patient's Home",
      contact_person: "Nurse Julie Ann Reyes",
      contact_number: "09901234567",
      requirements: "PWD ID\nMedical Certificate\nRequest letter from Barangay",
      created_date: "2024-01-23"
    },
    {
      id: 10,
      service_code: "PWD-SVC-010",
      service_name: "Support Group and Psychosocial Services",
      service_type: "Social Services",
      provider: "Mental Health Unit",
      description: "Support group sessions, counselling, and psychosocial interventions for PWDs and caregivers.",
      disability_type: "Psychosocial Disability",
      status: "Active",
      beneficiaries: 98,
      schedule: "Every Saturday, 9AM-12PM",
      location: "Community Wellness Center",
      contact_person: "Psychologist Mark Anthony Cruz",
      contact_number: "09123456780",
      requirements: "PWD ID\nIntake Assessment Form",
      created_date: "2024-01-24"
    }
  ];

  let currentPage = 1;
  const rowsPerPage = 8;
  let filteredData = [...servicesData];

  // Function to render table
  function renderTable() {
    const start = (currentPage - 1) * rowsPerPage;
    const end = start + rowsPerPage;
    const pageData = filteredData.slice(start, end);
    
    const tbody = document.getElementById('serviceTableBody');
    
    if (pageData.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="8" class="px-6 py-12 text-center text-gray-500">
            <i class="fas fa-concierge-bell text-4xl mb-2 block"></i>
            No PWD services found
          <table>
        </tr>
      `;
      return;
    }
    
    tbody.innerHTML = pageData.map(service => {
      // Service type badge color
      let typeBadgeClass = '';
      if (service.service_type === 'Healthcare') typeBadgeClass = 'bg-emerald-100 text-emerald-700';
      else if (service.service_type === 'Rehabilitation') typeBadgeClass = 'bg-purple-100 text-purple-700';
      else if (service.service_type === 'Employment') typeBadgeClass = 'bg-orange-100 text-orange-700';
      else if (service.service_type === 'Education') typeBadgeClass = 'bg-pink-100 text-pink-700';
      else if (service.service_type === 'Social Services') typeBadgeClass = 'bg-cyan-100 text-cyan-700';
      else typeBadgeClass = 'bg-indigo-100 text-indigo-700';
      
      // Status badge
      let statusBadgeClass = service.status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700';
      
      // Disability type badge
      let disabilityBadgeClass = '';
      if (service.disability_type === 'All Disabilities') disabilityBadgeClass = 'bg-gray-100 text-gray-700';
      else if (service.disability_type === 'Physical Disability') disabilityBadgeClass = 'bg-blue-100 text-blue-700';
      else if (service.disability_type === 'Visual Impairment') disabilityBadgeClass = 'bg-indigo-100 text-indigo-700';
      else if (service.disability_type === 'Hearing Impairment') disabilityBadgeClass = 'bg-purple-100 text-purple-700';
      else disabilityBadgeClass = 'bg-orange-100 text-orange-700';
      
      return `
        <tr class="table-row border-b hover:bg-gray-50">
          <td class="px-6 py-4 whitespace-nowrap">
            <span class="text-sm font-mono font-medium text-gray-900">${service.service_code}</span>
          </td>
          <td class="px-6 py-4">
            <div class="text-sm font-medium text-gray-900">${service.service_name}</div>
            <div class="text-xs text-gray-500 max-w-xs truncate">${service.description.substring(0, 50)}...</div>
          </td>
          <td class="px-6 py-4 whitespace-nowrap">
            <span class="px-2 py-1 text-xs rounded-full ${typeBadgeClass}">
              <i class="fas ${service.service_type === 'Healthcare' ? 'fa-hospital-user' : service.service_type === 'Employment' ? 'fa-briefcase' : 'fa-heart'} mr-1"></i>
              ${service.service_type}
            </span>
          </td>
          <td class="px-6 py-4 whitespace-nowrap">
            <div class="text-sm text-gray-800">${service.provider}</div>
          </td>
          <td class="px-6 py-4 whitespace-nowrap">
            <span class="px-2 py-1 text-xs rounded-full ${disabilityBadgeClass}">
              ${service.disability_type}
            </span>
          </td>
          <td class="px-6 py-4 whitespace-nowrap">
            <span class="px-2 py-1 text-xs rounded-full ${statusBadgeClass}">
              ${service.status}
            </span>
          </td>
          <td class="px-6 py-4 whitespace-nowrap text-center">
            <span class="text-sm font-bold text-blue-600">${service.beneficiaries}</span>
          </td>
          <td class="px-6 py-4 whitespace-nowrap text-sm">
            <button onclick="viewService(${service.id})" class="text-blue-600 hover:text-blue-800 action-btn mr-2" title="View">
              <i class="fas fa-eye"></i>
            </button>
            <button onclick="editService(${service.id})" class="text-green-600 hover:text-green-800 action-btn mr-2" title="Edit">
              <i class="fas fa-edit"></i>
            </button>
            <button onclick="toggleServiceStatus(${service.id})" class="text-yellow-600 hover:text-yellow-800 action-btn mr-2" title="Toggle Status">
              <i class="fas ${service.status === 'Active' ? 'fa-pause-circle' : 'fa-play-circle'}"></i>
            </button>
            <button onclick="deleteService(${service.id})" class="text-red-600 hover:text-red-800 action-btn" title="Delete">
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
    const healthcare = filteredData.filter(s => s.service_type === 'Healthcare').length;
    const rehab = filteredData.filter(s => s.service_type === 'Rehabilitation').length;
    const employment = filteredData.filter(s => s.service_type === 'Employment').length;
    const education = filteredData.filter(s => s.service_type === 'Education').length;
    const active = filteredData.filter(s => s.status === 'Active').length;
    
    document.getElementById('totalCount').textContent = total;
    document.getElementById('healthcareCount').textContent = healthcare;
    document.getElementById('rehabCount').textContent = rehab;
    document.getElementById('employmentCount').textContent = employment;
    document.getElementById('educationCount').textContent = education;
    document.getElementById('activeCount').textContent = active;
  }

  // Apply filters
  function applyFilters() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const typeFilter = document.getElementById('typeFilter').value;
    const disabilityFilter = document.getElementById('disabilityFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;
    
    filteredData = servicesData.filter(service => {
      const matchesSearch = service.service_name.toLowerCase().includes(searchTerm) || 
                           service.service_code.toLowerCase().includes(searchTerm) ||
                           service.description.toLowerCase().includes(searchTerm) ||
                           service.provider.toLowerCase().includes(searchTerm);
      const matchesType = !typeFilter || service.service_type === typeFilter;
      const matchesDisability = !disabilityFilter || service.disability_type === disabilityFilter;
      const matchesStatus = !statusFilter || service.status === statusFilter;
      
      return matchesSearch && matchesType && matchesDisability && matchesStatus;
    });
    
    currentPage = 1;
    renderTable();
  }

  // Open Add Service Modal
  function openAddServiceModal() {
    document.getElementById('modalTitle').textContent = 'Add New PWD Service';
    document.getElementById('serviceForm').reset();
    document.getElementById('serviceId').value = '';
    document.getElementById('serviceModal').classList.remove('hidden');
  }

  // View Service
  function viewService(id) {
    const service = servicesData.find(s => s.id === id);
    if (!service) return;
    
    const typeIcon = {
      'Healthcare': 'fa-hospital-user',
      'Rehabilitation': 'fa-heartbeat',
      'Employment': 'fa-briefcase',
      'Education': 'fa-graduation-cap',
      'Social Services': 'fa-hand-holding-heart',
      'Legal Assistance': 'fa-gavel'
    }[service.service_type] || 'fa-concierge-bell';
    
    const requirementsList = service.requirements ? service.requirements.split('\n').map(req => `<li class="text-sm text-gray-600">✓ ${req}</li>`).join('') : '<li class="text-sm text-gray-400">No specific requirements listed</li>';
    
    const content = `
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
              <i class="fas ${typeIcon} text-xl text-blue-600"></i>
            </div>
            <div>
              <h4 class="text-lg font-bold text-gray-800">${service.service_name}</h4>
              <p class="text-sm text-gray-500 font-mono">${service.service_code}</p>
            </div>
          </div>
          <span class="px-3 py-1 text-sm rounded-full ${service.status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'}">
            ${service.status}
          </span>
        </div>
        
        <div class="grid grid-cols-2 gap-4 pt-4 border-t">
          <div>
            <p class="text-xs text-gray-500">Service Type</p>
            <p class="text-sm font-medium text-gray-800">${service.service_type}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Provider</p>
            <p class="text-sm text-gray-800">${service.provider}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Disability Type</p>
            <p class="text-sm text-gray-800">${service.disability_type}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Total Beneficiaries</p>
            <p class="text-sm font-bold text-blue-600">${service.beneficiaries}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Schedule</p>
            <p class="text-sm text-gray-800">${service.schedule || 'Not specified'}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Location/Venue</p>
            <p class="text-sm text-gray-800">${service.location || 'Not specified'}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Contact Person</p>
            <p class="text-sm text-gray-800">${service.contact_person || 'Not specified'}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Contact Number</p>
            <p class="text-sm text-gray-800">${service.contact_number || 'Not specified'}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Created Date</p>
            <p class="text-sm text-gray-800">${service.created_date}</p>
          </div>
        </div>
        
        <div class="pt-2 border-t">
          <p class="text-xs text-gray-500">Description</p>
          <p class="text-sm text-gray-700 mt-1">${service.description}</p>
        </div>
        
        <div class="pt-2 border-t">
          <p class="text-xs text-gray-500">Requirements</p>
          <ul class="mt-2 space-y-1 list-none">
            ${requirementsList}
          </ul>
        </div>
      </div>
    `;
    
    document.getElementById('viewServiceContent').innerHTML = content;
    document.getElementById('viewServiceModal').classList.remove('hidden');
  }

  // Edit Service
  function editService(id) {
    const service = servicesData.find(s => s.id === id);
    if (!service) return;
    
    document.getElementById('modalTitle').textContent = 'Edit PWD Service';
    document.getElementById('serviceId').value = service.id;
    document.getElementById('serviceCode').value = service.service_code;
    document.getElementById('serviceName').value = service.service_name;
    document.getElementById('serviceType').value = service.service_type;
    document.getElementById('provider').value = service.provider;
    document.getElementById('description').value = service.description;
    document.getElementById('disabilityType').value = service.disability_type;
    document.getElementById('status').value = service.status;
    document.getElementById('schedule').value = service.schedule || '';
    document.getElementById('location').value = service.location || '';
    document.getElementById('contactPerson').value = service.contact_person || '';
    document.getElementById('contactNumber').value = service.contact_number || '';
    document.getElementById('requirements').value = service.requirements || '';
    
    document.getElementById('serviceModal').classList.remove('hidden');
  }

  // Save Service (Add/Edit)
  document.getElementById('serviceForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const serviceId = document.getElementById('serviceId').value;
    const serviceCode = document.getElementById('serviceCode').value;
    const serviceName = document.getElementById('serviceName').value;
    const serviceType = document.getElementById('serviceType').value;
    const provider = document.getElementById('provider').value;
    const description = document.getElementById('description').value;
    const disabilityType = document.getElementById('disabilityType').value;
    const status = document.getElementById('status').value;
    const schedule = document.getElementById('schedule').value;
    const location = document.getElementById('location').value;
    const contactPerson = document.getElementById('contactPerson').value;
    const contactNumber = document.getElementById('contactNumber').value;
    const requirements = document.getElementById('requirements').value;
    
    if (!serviceCode || !serviceName || !serviceType || !provider || !disabilityType) {
      alert('Please fill in all required fields.');
      return;
    }
    
    if (serviceId) {
      // Edit existing service
      const index = servicesData.findIndex(s => s.id == serviceId);
      if (index !== -1) {
        servicesData[index].service_code = serviceCode;
        servicesData[index].service_name = serviceName;
        servicesData[index].service_type = serviceType;
        servicesData[index].provider = provider;
        servicesData[index].description = description;
        servicesData[index].disability_type = disabilityType;
        servicesData[index].status = status;
        servicesData[index].schedule = schedule;
        servicesData[index].location = location;
        servicesData[index].contact_person = contactPerson;
        servicesData[index].contact_number = contactNumber;
        servicesData[index].requirements = requirements;
        
        alert('PWD service updated successfully!');
      }
    } else {
      // Add new service
      const newId = servicesData.length + 1;
      const newService = {
        id: newId,
        service_code: serviceCode,
        service_name: serviceName,
        service_type: serviceType,
        provider: provider,
        description: description,
        disability_type: disabilityType,
        status: status,
        beneficiaries: 0,
        schedule: schedule,
        location: location,
        contact_person: contactPerson,
        contact_number: contactNumber,
        requirements: requirements,
        created_date: new Date().toISOString().split('T')[0]
      };
      servicesData.push(newService);
      alert('New PWD service added successfully!');
    }
    
    closeModal();
    applyFilters();
  });

  // Toggle Service Status
  function toggleServiceStatus(id) {
    const service = servicesData.find(s => s.id === id);
    if (service) {
      const newStatus = service.status === 'Active' ? 'Inactive' : 'Active';
      if (confirm(`Are you sure you want to ${newStatus === 'Active' ? 'activate' : 'deactivate'} ${service.service_name}?`)) {
        service.status = newStatus;
        applyFilters();
        alert(`PWD service ${newStatus === 'Active' ? 'activated' : 'deactivated'} successfully!`);
      }
    }
  }

  // Delete Service
  function deleteService(id) {
    const service = servicesData.find(s => s.id === id);
    if (service && confirm(`Are you sure you want to delete "${service.service_name}"? This action cannot be undone.`)) {
      const index = servicesData.findIndex(s => s.id === id);
      if (index !== -1) {
        servicesData.splice(index, 1);
        applyFilters();
        alert('PWD service deleted successfully!');
      }
    }
  }

  // Close Modals
  function closeModal() {
    document.getElementById('serviceModal').classList.add('hidden');
  }
  
  function closeViewModal() {
    document.getElementById('viewServiceModal').classList.add('hidden');
  }

  // Close modal when clicking outside
  window.onclick = function(event) {
    const modal = document.getElementById('serviceModal');
    const viewModal = document.getElementById('viewServiceModal');
    if (event.target === modal) closeModal();
    if (event.target === viewModal) closeViewModal();
  }

  // Event listeners
  document.getElementById('searchInput').addEventListener('input', applyFilters);
  document.getElementById('typeFilter').addEventListener('change', applyFilters);
  document.getElementById('disabilityFilter').addEventListener('change', applyFilters);
  document.getElementById('statusFilter').addEventListener('change', applyFilters);
  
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
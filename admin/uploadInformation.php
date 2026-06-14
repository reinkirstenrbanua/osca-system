<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage About & Contact | Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    * {
      font-family: 'Poppins', sans-serif;
    }
    
    .form-section {
      transition: all 0.3s ease;
    }
    
    .form-section:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
    
    .image-preview {
      transition: all 0.3s ease;
    }
    
    .image-preview:hover {
      transform: scale(1.02);
    }
    
    .tab-btn {
      transition: all 0.3s ease;
    }
    
    .tab-btn.active {
      background: linear-gradient(135deg, #2563eb, #1e40af);
      color: white;
      box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
    }
    
    .fade-in {
      animation: fadeIn 0.5s ease-in-out;
    }
    
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100">

<?php include 'layout/sidebar.php'; ?>
<?php include 'layout/header.php'; ?>

<main id="mainContent" class="pt-20 p-6 transition-all duration-300">
  
  <!-- Tab Switcher -->
  <div class="bg-white rounded-xl shadow-md mb-6">
    <div class="border-b border-gray-200">
      <div class="flex flex-wrap gap-2 p-4">
        <button id="aboutTabBtn" class="tab-btn active px-6 py-2.5 rounded-lg font-semibold text-sm flex items-center gap-2 transition">
          <i class="fas fa-info-circle"></i> About Us Content
        </button>
        <button id="contactTabBtn" class="tab-btn px-6 py-2.5 rounded-lg font-semibold text-sm flex items-center gap-2 transition">
          <i class="fas fa-address-card"></i> Contact Us Content
        </button>
        <button id="teamTabBtn" class="tab-btn px-6 py-2.5 rounded-lg font-semibold text-sm flex items-center gap-2 transition">
          <i class="fas fa-users"></i> Team Management
        </button>
      </div>
    </div>
  </div>

  <!-- About Us Form -->
  <div id="aboutForm" class="fade-in">
    <form id="aboutUsForm" class="space-y-6">
      <!-- Hero Section -->
      <div class="bg-white rounded-xl shadow-md p-6 form-section">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
          <i class="fas fa-star text-yellow-500"></i> Hero Section
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Hero Title</label>
            <input type="text" id="heroTitle" value="Social Work Office" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Hero Subtitle</label>
            <input type="text" id="heroSubtitle" value="Empowering Lives, Building Communities" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          </div>
        </div>
        <div class="mt-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Hero Description</label>
          <textarea id="heroDescription" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">Providing comprehensive social welfare services to senior citizens and persons with disabilities.</textarea>
        </div>
        <div class="mt-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Hero Background Image</label>
          <input type="file" id="heroImage" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          <div id="heroImagePreview" class="mt-2 hidden">
            <img src="" alt="Preview" class="h-32 w-auto rounded-lg">
          </div>
        </div>
      </div>

      <!-- Mission & Vision -->
      <div class="bg-white rounded-xl shadow-md p-6 form-section">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
          <i class="fas fa-bullseye text-blue-500"></i> Mission & Vision
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Mission Statement</label>
            <textarea id="mission" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">To provide comprehensive social welfare services that empower individuals, families, and communities through sustainable programs, equitable access to benefits, and compassionate support for senior citizens and persons with disabilities.</textarea>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Vision Statement</label>
            <textarea id="vision" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">A community where every individual, especially the elderly and persons with disabilities, enjoys a dignified life with equal opportunities, access to social protection, and inclusive development.</textarea>
          </div>
        </div>
      </div>

      <!-- Core Values -->
      <div class="bg-white rounded-xl shadow-md p-6 form-section">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
          <i class="fas fa-heart text-red-500"></i> Core Values
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Value 1</label>
            <input type="text" id="value1" value="Compassion" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
            <input type="text" id="value1Desc" value="Serving with empathy" class="w-full mt-2 px-4 py-2 border border-gray-300 rounded-lg">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Value 2</label>
            <input type="text" id="value2" value="Integrity" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
            <input type="text" id="value2Desc" value="Transparent and honest" class="w-full mt-2 px-4 py-2 border border-gray-300 rounded-lg">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Value 3</label>
            <input type="text" id="value3" value="Excellence" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
            <input type="text" id="value3Desc" value="Quality service delivery" class="w-full mt-2 px-4 py-2 border border-gray-300 rounded-lg">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Value 4</label>
            <input type="text" id="value4" value="Inclusivity" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
            <input type="text" id="value4Desc" value="No one left behind" class="w-full mt-2 px-4 py-2 border border-gray-300 rounded-lg">
          </div>
        </div>
      </div>

      <!-- Statistics -->
      <div class="bg-white rounded-xl shadow-md p-6 form-section">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
          <i class="fas fa-chart-line text-green-500"></i> Impact Statistics
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Seniors Served</label>
            <input type="number" id="statSeniors" value="2500" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">PWDs Supported</label>
            <input type="number" id="statPWDs" value="1200" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Benefits Disbursed</label>
            <input type="text" id="statBenefits" value="₱15M+" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Community Programs</label>
            <input type="number" id="statPrograms" value="50" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
        </div>
      </div>

      <div class="flex justify-end gap-3">
        <button type="reset" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg transition">Reset</button>
        <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition flex items-center gap-2">
          <i class="fas fa-save"></i> Save About Us Content
        </button>
      </div>
    </form>
  </div>

  <!-- Contact Us Form -->
  <div id="contactForm" class="hidden fade-in">
    <form id="contactUsForm" class="space-y-6">
      <!-- Office Address -->
      <div class="bg-white rounded-xl shadow-md p-6 form-section">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
          <i class="fas fa-map-marker-alt text-red-500"></i> Office Address
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Street Address</label>
            <input type="text" id="addressStreet" value="City Hall Complex, Main Street" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">District/City</label>
            <input type="text" id="addressCity" value="Downtown District, City 1000" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
        </div>
        <div class="mt-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Office Hours</label>
          <input type="text" id="officeHours" value="Mon-Fri, 8:00 AM - 5:00 PM" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
        </div>
      </div>

      <!-- Contact Numbers -->
      <div class="bg-white rounded-xl shadow-md p-6 form-section">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
          <i class="fas fa-phone-alt text-green-500"></i> Contact Numbers
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Hotline</label>
            <input type="text" id="contactHotline" value="(02) 8123-4567" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Mobile</label>
            <input type="text" id="contactMobile" value="0917-123-4567" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Fax</label>
            <input type="text" id="contactFax" value="(02) 8123-4568" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
        </div>
      </div>

      <!-- Email Addresses -->
      <div class="bg-white rounded-xl shadow-md p-6 form-section">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
          <i class="fas fa-envelope text-purple-500"></i> Email Addresses
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">General Inquiries</label>
            <input type="email" id="emailGeneral" value="info@socialwork.gov.ph" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Support</label>
            <input type="email" id="emailSupport" value="support@socialwork.gov.ph" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Emergency</label>
            <input type="email" id="emailEmergency" value="emergency@socialwork.gov.ph" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
        </div>
      </div>

      <!-- Social Media Links -->
      <div class="bg-white rounded-xl shadow-md p-6 form-section">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
          <i class="fas fa-share-alt text-blue-500"></i> Social Media Links
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Facebook</label>
            <input type="url" id="socialFacebook" value="https://facebook.com/socialwork" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Twitter</label>
            <input type="url" id="socialTwitter" value="https://twitter.com/socialwork" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Instagram</label>
            <input type="url" id="socialInstagram" value="https://instagram.com/socialwork" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">LinkedIn</label>
            <input type="url" id="socialLinkedin" value="https://linkedin.com/company/socialwork" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">YouTube</label>
            <input type="url" id="socialYoutube" value="https://youtube.com/socialwork" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
        </div>
      </div>

      <!-- Map Location -->
      <div class="bg-white rounded-xl shadow-md p-6 form-section">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
          <i class="fas fa-map text-red-500"></i> Map Location
        </h3>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Google Maps Embed URL</label>
          <input type="url" id="mapUrl" placeholder="https://maps.google.com/..." class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          <p class="text-xs text-gray-500 mt-1">Enter Google Maps embed URL for interactive map</p>
        </div>
      </div>

      <div class="flex justify-end gap-3">
        <button type="reset" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg transition">Reset</button>
        <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition flex items-center gap-2">
          <i class="fas fa-save"></i> Save Contact Content
        </button>
      </div>
    </form>
  </div>

  <!-- Team Management Form -->
  <div id="teamForm" class="hidden fade-in">
    <form id="teamManagementForm" class="space-y-6">
      <div class="bg-white rounded-xl shadow-md p-6 form-section">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
          <i class="fas fa-user-plus text-green-500"></i> Add New Team Member
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
            <input type="text" id="teamName" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Position/Title</label>
            <input type="text" id="teamPosition" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
            <input type="text" id="teamDesc" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Profile Image</label>
            <input type="file" id="teamImage" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
          </div>
        </div>
        <div class="mt-4 flex justify-end">
          <button type="button" onclick="addTeamMember()" class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition flex items-center gap-2">
            <i class="fas fa-plus"></i> Add Team Member
          </button>
        </div>
      </div>

      <!-- Team Members List -->
      <div class="bg-white rounded-xl shadow-md p-6 form-section">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
          <i class="fas fa-users text-blue-500"></i> Existing Team Members
        </h3>
        <div id="teamMembersList" class="space-y-3">
          <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
            <div class="flex items-center gap-4">
              <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-user text-blue-600"></i>
              </div>
              <div>
                <p class="font-semibold text-gray-800">Maria Santos</p>
                <p class="text-sm text-gray-600">Social Work Director</p>
                <p class="text-xs text-gray-500">30+ years of experience in social welfare</p>
              </div>
            </div>
            <div class="flex gap-2">
              <button class="text-blue-600 hover:text-blue-800"><i class="fas fa-edit"></i></button>
              <button class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
            </div>
          </div>
          <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
            <div class="flex items-center gap-4">
              <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                <i class="fas fa-user-md text-purple-600"></i>
              </div>
              <div>
                <p class="font-semibold text-gray-800">Dr. Jose Reyes</p>
                <p class="text-sm text-gray-600">Program Coordinator</p>
                <p class="text-xs text-gray-500">Community development specialist</p>
              </div>
            </div>
            <div class="flex gap-2">
              <button class="text-blue-600 hover:text-blue-800"><i class="fas fa-edit"></i></button>
              <button class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
            </div>
          </div>
          <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
            <div class="flex items-center gap-4">
              <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-chalkboard-user text-green-600"></i>
              </div>
              <div>
                <p class="font-semibold text-gray-800">Ana Cruz</p>
                <p class="text-sm text-gray-600">Beneficiary Relations Head</p>
                <p class="text-xs text-gray-500">Advocate for senior and PWD rights</p>
              </div>
            </div>
            <div class="flex gap-2">
              <button class="text-blue-600 hover:text-blue-800"><i class="fas fa-edit"></i></button>
              <button class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>

  <!-- Success Message -->
  <div id="successMessage" class="fixed bottom-6 right-6 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg hidden transition-all z-50">
    <i class="fas fa-check-circle mr-2"></i> Content saved successfully!
  </div>

</main>

<script src="../assets/toggle.js"></script>

<script>
  // Tab switching
  const aboutTabBtn = document.getElementById('aboutTabBtn');
  const contactTabBtn = document.getElementById('contactTabBtn');
  const teamTabBtn = document.getElementById('teamTabBtn');
  const aboutForm = document.getElementById('aboutForm');
  const contactFormDiv = document.getElementById('contactForm');
  const teamFormDiv = document.getElementById('teamForm');

  function switchToAbout() {
    aboutTabBtn.classList.add('active');
    contactTabBtn.classList.remove('active');
    teamTabBtn.classList.remove('active');
    aboutForm.classList.remove('hidden');
    contactFormDiv.classList.add('hidden');
    teamFormDiv.classList.add('hidden');
  }

  function switchToContact() {
    contactTabBtn.classList.add('active');
    aboutTabBtn.classList.remove('active');
    teamTabBtn.classList.remove('active');
    contactFormDiv.classList.remove('hidden');
    aboutForm.classList.add('hidden');
    teamFormDiv.classList.add('hidden');
  }

  function switchToTeam() {
    teamTabBtn.classList.add('active');
    aboutTabBtn.classList.remove('active');
    contactTabBtn.classList.remove('active');
    teamFormDiv.classList.remove('hidden');
    aboutForm.classList.add('hidden');
    contactFormDiv.classList.add('hidden');
  }

  aboutTabBtn.addEventListener('click', switchToAbout);
  contactTabBtn.addEventListener('click', switchToContact);
  teamTabBtn.addEventListener('click', switchToTeam);

  // Image preview functionality
  document.getElementById('heroImage').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(event) {
        const preview = document.getElementById('heroImagePreview');
        const img = preview.querySelector('img');
        img.src = event.target.result;
        preview.classList.remove('hidden');
      };
      reader.readAsDataURL(file);
    }
  });

  // About Us Form Submit
  document.getElementById('aboutUsForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const aboutData = {
      heroTitle: document.getElementById('heroTitle').value,
      heroSubtitle: document.getElementById('heroSubtitle').value,
      heroDescription: document.getElementById('heroDescription').value,
      mission: document.getElementById('mission').value,
      vision: document.getElementById('vision').value,
      values: [
        { name: document.getElementById('value1').value, desc: document.getElementById('value1Desc').value },
        { name: document.getElementById('value2').value, desc: document.getElementById('value2Desc').value },
        { name: document.getElementById('value3').value, desc: document.getElementById('value3Desc').value },
        { name: document.getElementById('value4').value, desc: document.getElementById('value4Desc').value }
      ],
      statistics: {
        seniors: document.getElementById('statSeniors').value,
        pwds: document.getElementById('statPWDs').value,
        benefits: document.getElementById('statBenefits').value,
        programs: document.getElementById('statPrograms').value
      }
    };
    
    console.log('About Us Data:', aboutData);
    showSuccessMessage();
  });

  // Contact Us Form Submit
  document.getElementById('contactUsForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const contactData = {
      address: {
        street: document.getElementById('addressStreet').value,
        city: document.getElementById('addressCity').value,
        hours: document.getElementById('officeHours').value
      },
      phones: {
        hotline: document.getElementById('contactHotline').value,
        mobile: document.getElementById('contactMobile').value,
        fax: document.getElementById('contactFax').value
      },
      emails: {
        general: document.getElementById('emailGeneral').value,
        support: document.getElementById('emailSupport').value,
        emergency: document.getElementById('emailEmergency').value
      },
      social: {
        facebook: document.getElementById('socialFacebook').value,
        twitter: document.getElementById('socialTwitter').value,
        instagram: document.getElementById('socialInstagram').value,
        linkedin: document.getElementById('socialLinkedin').value,
        youtube: document.getElementById('socialYoutube').value
      },
      mapUrl: document.getElementById('mapUrl').value
    };
    
    console.log('Contact Data:', contactData);
    showSuccessMessage();
  });

  // Team Management
  function addTeamMember() {
    const name = document.getElementById('teamName').value;
    const position = document.getElementById('teamPosition').value;
    const desc = document.getElementById('teamDesc').value;
    
    if (!name || !position) {
      alert('Please fill in name and position');
      return;
    }
    
    const teamList = document.getElementById('teamMembersList');
    const newMember = document.createElement('div');
    newMember.className = 'flex items-center justify-between p-4 bg-gray-50 rounded-lg';
    newMember.innerHTML = `
      <div class="flex items-center gap-4">
        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
          <i class="fas fa-user-plus text-green-600"></i>
        </div>
        <div>
          <p class="font-semibold text-gray-800">${name}</p>
          <p class="text-sm text-gray-600">${position}</p>
          <p class="text-xs text-gray-500">${desc}</p>
        </div>
      </div>
      <div class="flex gap-2">
        <button class="text-blue-600 hover:text-blue-800"><i class="fas fa-edit"></i></button>
        <button class="text-red-600 hover:text-red-800" onclick="this.closest('.flex').remove()"><i class="fas fa-trash"></i></button>
      </div>
    `;
    
    teamList.appendChild(newMember);
    
    document.getElementById('teamName').value = '';
    document.getElementById('teamPosition').value = '';
    document.getElementById('teamDesc').value = '';
    document.getElementById('teamImage').value = '';
    
    showSuccessMessage();
  }

  function showSuccessMessage() {
    const msg = document.getElementById('successMessage');
    msg.classList.remove('hidden');
    setTimeout(() => {
      msg.classList.add('hidden');
    }, 3000);
  }

  document.querySelectorAll('button[type="reset"]').forEach(btn => {
    btn.addEventListener('click', function(e) {
      if (!confirm('Reset all changes? Unsaved data will be lost.')) {
        e.preventDefault();
      }
    });
  });
</script>

</body>
</html>
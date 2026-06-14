<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About & Contact | Social Work Management System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    * {
      font-family: 'Poppins', sans-serif;
    }
    
    .tab-btn {
      transition: all 0.3s ease;
    }
    
    .tab-btn.active {
      background: linear-gradient(135deg, #2563eb, #1e40af);
      color: white;
      box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
    }
    
    .tab-btn:not(.active):hover {
      background: #f1f5f9;
      transform: translateY(-2px);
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
    
    .stat-card {
      transition: all 0.3s ease;
    }
    
    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
    }
    
    .team-card {
      transition: all 0.3s ease;
    }
    
    .team-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
    }
    
    .social-icon {
      transition: all 0.3s ease;
    }
    
    .social-icon:hover {
      transform: translateY(-3px) scale(1.1);
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }
    ::-webkit-scrollbar-track {
      background: #f1f5f9;
      border-radius: 10px;
    }
    ::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 10px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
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
        <h1 class="text-3xl font-bold text-gray-800">About & Contact</h1>
        <p class="text-gray-600 mt-1">Learn more about our mission and get in touch with us</p>
      </div>
    </div>
  </div>

  <!-- Tab Switcher -->
  <div class="bg-white rounded-xl shadow-md mb-6">
    <div class="border-b border-gray-200">
      <div class="flex flex-wrap gap-2 p-4">
        <button id="aboutTabBtn" class="tab-btn active px-6 py-2.5 rounded-lg font-semibold text-sm flex items-center gap-2 transition">
          <i class="fas fa-info-circle"></i> About Us
        </button>
        <button id="contactTabBtn" class="tab-btn px-6 py-2.5 rounded-lg font-semibold text-sm flex items-center gap-2 transition">
          <i class="fas fa-envelope"></i> Contact Us
        </button>
      </div>
    </div>
  </div>

  <!-- About Us Content -->
  <div id="aboutContent" class="fade-in">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl shadow-lg p-8 mb-8 text-white">
      <div class="flex items-center justify-between">
        <div>
          <h2 class="text-3xl md:text-4xl font-bold mb-4">Social Work Office</h2>
          <p class="text-blue-100 text-lg mb-4">Empowering Lives, Building Communities</p>
          <div class="flex items-center gap-2 text-blue-100">
            <i class="fas fa-map-marker-alt"></i>
            <span>City Hall Complex, Main Street, Downtown District</span>
          </div>
        </div>
        <div class="hidden md:block">
          <i class="fas fa-hand-holding-heart text-7xl text-white opacity-20"></i>
        </div>
      </div>
    </div>

    <!-- Mission & Vision -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
      <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center gap-3 mb-4">
          <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
            <i class="fas fa-bullseye text-blue-600 text-xl"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-800">Our Mission</h3>
        </div>
        <p class="text-gray-600 leading-relaxed">
          To provide comprehensive social welfare services that empower individuals, families, and communities through sustainable programs, 
          equitable access to benefits, and compassionate support for senior citizens and persons with disabilities.
        </p>
      </div>
      <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center gap-3 mb-4">
          <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
            <i class="fas fa-eye text-purple-600 text-xl"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-800">Our Vision</h3>
        </div>
        <p class="text-gray-600 leading-relaxed">
          A community where every individual, especially the elderly and persons with disabilities, enjoys a dignified life with equal opportunities, 
          access to social protection, and inclusive development.
        </p>
      </div>
    </div>

    <!-- Core Values -->
    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
      <h3 class="text-xl font-bold text-gray-800 mb-6 text-center">Our Core Values</h3>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="text-center p-4">
          <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-heart text-red-600 text-2xl"></i>
          </div>
          <p class="font-semibold text-gray-800">Compassion</p>
          <p class="text-xs text-gray-500">Serving with empathy</p>
        </div>
        <div class="text-center p-4">
          <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-balance-scale text-blue-600 text-2xl"></i>
          </div>
          <p class="font-semibold text-gray-800">Integrity</p>
          <p class="text-xs text-gray-500">Transparent and honest</p>
        </div>
        <div class="text-center p-4">
          <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-chart-line text-green-600 text-2xl"></i>
          </div>
          <p class="font-semibold text-gray-800">Excellence</p>
          <p class="text-xs text-gray-500">Quality service delivery</p>
        </div>
        <div class="text-center p-4">
          <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-users text-purple-600 text-2xl"></i>
          </div>
          <p class="font-semibold text-gray-800">Inclusivity</p>
          <p class="text-xs text-gray-500">No one left behind</p>
        </div>
      </div>
    </div>

    <!-- Key Statistics -->
    <div class="mb-8">
      <h3 class="text-xl font-bold text-gray-800 mb-6 text-center">Our Impact</h3>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="stat-card bg-white rounded-xl shadow-md p-6 text-center">
          <i class="fas fa-user-graduate text-4xl text-blue-600 mb-3"></i>
          <p class="text-3xl font-bold text-gray-800">2,500+</p>
          <p class="text-sm text-gray-600">Senior Citizens Served</p>
        </div>
        <div class="stat-card bg-white rounded-xl shadow-md p-6 text-center">
          <i class="fas fa-wheelchair text-4xl text-purple-600 mb-3"></i>
          <p class="text-3xl font-bold text-gray-800">1,200+</p>
          <p class="text-sm text-gray-600">PWDs Supported</p>
        </div>
        <div class="stat-card bg-white rounded-xl shadow-md p-6 text-center">
          <i class="fas fa-gift text-4xl text-green-600 mb-3"></i>
          <p class="text-3xl font-bold text-gray-800">₱15M+</p>
          <p class="text-sm text-gray-600">Benefits Disbursed</p>
        </div>
        <div class="stat-card bg-white rounded-xl shadow-md p-6 text-center">
          <i class="fas fa-hands-helping text-4xl text-orange-600 mb-3"></i>
          <p class="text-3xl font-bold text-gray-800">50+</p>
          <p class="text-sm text-gray-600">Community Programs</p>
        </div>
      </div>
    </div>

    <!-- Our Team -->
    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
      <h3 class="text-xl font-bold text-gray-800 mb-6 text-center">Our Leadership Team</h3>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="team-card text-center p-4">
          <div class="w-32 h-32 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-user-tie text-white text-5xl"></i>
          </div>
          <h4 class="font-bold text-gray-800 text-lg">Maria Santos</h4>
          <p class="text-blue-600 text-sm mb-2">Social Work Director</p>
          <p class="text-xs text-gray-500">30+ years of experience in social welfare</p>
        </div>
        <div class="team-card text-center p-4">
          <div class="w-32 h-32 bg-gradient-to-br from-purple-500 to-purple-700 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-user-md text-white text-5xl"></i>
          </div>
          <h4 class="font-bold text-gray-800 text-lg">Dr. Jose Reyes</h4>
          <p class="text-purple-600 text-sm mb-2">Program Coordinator</p>
          <p class="text-xs text-gray-500">Community development specialist</p>
        </div>
        <div class="team-card text-center p-4">
          <div class="w-32 h-32 bg-gradient-to-br from-green-500 to-green-700 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-chalkboard-user text-white text-5xl"></i>
          </div>
          <h4 class="font-bold text-gray-800 text-lg">Ana Cruz</h4>
          <p class="text-green-600 text-sm mb-2">Beneficiary Relations Head</p>
          <p class="text-xs text-gray-500">Advocate for senior and PWD rights</p>
        </div>
      </div>
    </div>

    <!-- Partners -->
    <div class="bg-white rounded-xl shadow-md p-6">
      <h3 class="text-xl font-bold text-gray-800 mb-6 text-center">Our Partners</h3>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="text-center p-4">
          <i class="fas fa-building text-3xl text-gray-400 mb-2"></i>
          <p class="text-sm font-semibold text-gray-700">City Government</p>
        </div>
        <div class="text-center p-4">
          <i class="fas fa-hospital text-3xl text-gray-400 mb-2"></i>
          <p class="text-sm font-semibold text-gray-700">Health Department</p>
        </div>
        <div class="text-center p-4">
          <i class="fas fa-hand-holding-heart text-3xl text-gray-400 mb-2"></i>
          <p class="text-sm font-semibold text-gray-700">NGOs & Charities</p>
        </div>
        <div class="text-center p-4">
          <i class="fas fa-church text-3xl text-gray-400 mb-2"></i>
          <p class="text-sm font-semibold text-gray-700">Faith-based Orgs</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Contact Us Content -->
  <div id="contactContent" class="hidden fade-in">
    <!-- Contact Information Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
      <div class="bg-white rounded-xl shadow-md p-6 text-center">
        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-map-marker-alt text-blue-600 text-2xl"></i>
        </div>
        <h3 class="font-bold text-gray-800 text-lg mb-2">Visit Us</h3>
        <p class="text-gray-600 text-sm">City Hall Complex, Main Street</p>
        <p class="text-gray-600 text-sm">Downtown District, City 1000</p>
        <p class="text-gray-600 text-sm mt-2">Office Hours: Mon-Fri, 8:00 AM - 5:00 PM</p>
      </div>
      <div class="bg-white rounded-xl shadow-md p-6 text-center">
        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-phone-alt text-green-600 text-2xl"></i>
        </div>
        <h3 class="font-bold text-gray-800 text-lg mb-2">Call Us</h3>
        <p class="text-gray-600 text-sm">Hotline: (02) 8123-4567</p>
        <p class="text-gray-600 text-sm">Mobile: 0917-123-4567</p>
        <p class="text-gray-600 text-sm">Fax: (02) 8123-4568</p>
      </div>
      <div class="bg-white rounded-xl shadow-md p-6 text-center">
        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-envelope text-purple-600 text-2xl"></i>
        </div>
        <h3 class="font-bold text-gray-800 text-lg mb-2">Email Us</h3>
        <p class="text-gray-600 text-sm">General: info@socialwork.gov.ph</p>
        <p class="text-gray-600 text-sm">Support: support@socialwork.gov.ph</p>
        <p class="text-gray-600 text-sm">Emergency: emergency@socialwork.gov.ph</p>
      </div>
    </div>

    <!-- Map and Contact Form Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
      <!-- Contact Form -->
      <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-6">Send Us a Message</h3>
        <form id="contactForm" class="space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
              <input type="text" id="fullName" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
              <input type="email" id="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
              <input type="tel" id="phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Subject *</label>
              <select id="subject" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">Select subject</option>
                <option value="Inquiry">General Inquiry</option>
                <option value="Senior Benefits">Senior Benefits</option>
                <option value="PWD Benefits">PWD Benefits</option>
                <option value="Complaint">Complaint</option>
                <option value="Suggestion">Suggestion</option>
                <option value="Other">Other</option>
              </select>
            </div>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Message *</label>
            <textarea id="message" rows="5" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
          </div>
          <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition flex items-center justify-center gap-2">
            <i class="fas fa-paper-plane"></i> Send Message
          </button>
        </form>
        <div id="formSuccess" class="hidden mt-4 p-3 bg-green-100 text-green-700 rounded-lg text-center">
          <i class="fas fa-check-circle mr-2"></i> Message sent successfully! We'll get back to you soon.
        </div>
      </div>

      <!-- Map / Location -->
      <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-6">Our Location</h3>
        <div class="bg-gray-200 rounded-lg h-64 flex items-center justify-center mb-4">
          <div class="text-center">
            <i class="fas fa-map-marked-alt text-6xl text-gray-400 mb-3"></i>
            <p class="text-gray-500">Interactive Map Integration</p>
            <p class="text-sm text-gray-400">City Hall Complex, Main Street, Downtown District</p>
          </div>
        </div>
        <div class="border-t pt-4">
          <h4 class="font-semibold text-gray-800 mb-3">How to Get Here</h4>
          <ul class="space-y-2 text-sm text-gray-600">
            <li><i class="fas fa-bus text-blue-600 w-5"></i> By Bus: Take routes 101, 102, or 103, alight at City Hall stop</li>
            <li><i class="fas fa-subway text-blue-600 w-5"></i> By MRT/LRT: Get off at Central Station, 5-min walk</li>
            <li><i class="fas fa-car text-blue-600 w-5"></i> By Car: Parking available at City Hall Complex</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Social Media Links -->
    <div class="bg-white rounded-xl shadow-md p-6">
      <h3 class="text-xl font-bold text-gray-800 mb-6 text-center">Connect With Us</h3>
      <div class="flex justify-center gap-6">
        <a href="#" class="social-icon w-14 h-14 bg-blue-600 rounded-full flex items-center justify-center text-white hover:bg-blue-700 transition">
          <i class="fab fa-facebook-f text-xl"></i>
        </a>
        <a href="#" class="social-icon w-14 h-14 bg-sky-500 rounded-full flex items-center justify-center text-white hover:bg-sky-600 transition">
          <i class="fab fa-twitter text-xl"></i>
        </a>
        <a href="#" class="social-icon w-14 h-14 bg-pink-600 rounded-full flex items-center justify-center text-white hover:bg-pink-700 transition">
          <i class="fab fa-instagram text-xl"></i>
        </a>
        <a href="#" class="social-icon w-14 h-14 bg-blue-700 rounded-full flex items-center justify-center text-white hover:bg-blue-800 transition">
          <i class="fab fa-linkedin-in text-xl"></i>
        </a>
        <a href="#" class="social-icon w-14 h-14 bg-red-600 rounded-full flex items-center justify-center text-white hover:bg-red-700 transition">
          <i class="fab fa-youtube text-xl"></i>
        </a>
      </div>
    </div>
  </div>

</main>

<script src="../assets/toggle.js"></script>

<script>
  // Tab switching functionality
  const aboutTabBtn = document.getElementById('aboutTabBtn');
  const contactTabBtn = document.getElementById('contactTabBtn');
  const aboutContent = document.getElementById('aboutContent');
  const contactContent = document.getElementById('contactContent');

  function switchToAbout() {
    aboutTabBtn.classList.add('active');
    contactTabBtn.classList.remove('active');
    aboutContent.classList.remove('hidden');
    aboutContent.classList.add('fade-in');
    contactContent.classList.add('hidden');
    contactContent.classList.remove('fade-in');
  }

  function switchToContact() {
    contactTabBtn.classList.add('active');
    aboutTabBtn.classList.remove('active');
    contactContent.classList.remove('hidden');
    contactContent.classList.add('fade-in');
    aboutContent.classList.add('hidden');
    aboutContent.classList.remove('fade-in');
  }

  aboutTabBtn.addEventListener('click', switchToAbout);
  contactTabBtn.addEventListener('click', switchToContact);

  // Contact form submission
  const contactForm = document.getElementById('contactForm');
  const formSuccess = document.getElementById('formSuccess');

  contactForm.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get form values
    const fullName = document.getElementById('fullName').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    const subject = document.getElementById('subject').value;
    const message = document.getElementById('message').value;
    
    // Here you would typically send the data to your backend
    // For demo purposes, we'll just show success message
    console.log('Form submitted:', { fullName, email, phone, subject, message });
    
    // Show success message
    formSuccess.classList.remove('hidden');
    
    // Reset form
    contactForm.reset();
    
    // Hide success message after 5 seconds
    setTimeout(() => {
      formSuccess.classList.add('hidden');
    }, 5000);
  });

  // Add animation to stat cards on scroll
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, observerOptions);

  document.querySelectorAll('.stat-card, .team-card').forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    card.style.transition = 'all 0.6s ease';
    observer.observe(card);
  });
</script>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Web-Based Barangay Document Request System</title>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
body { font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
</style>
</head>

<body class="bg-gray-50 text-gray-700">

<!-- NAVBAR -->
<header class="bg-white shadow-sm border-b sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    
    <h1 class="text-xl font-semibold text-blue-900">
      Barangay Document Request System
    </h1>

    <nav class="hidden md:flex items-center space-x-6 text-sm font-medium">
      <a href="#about" class="hover:text-blue-600 transition">About</a>
      <a href="#services" class="hover:text-blue-600 transition">Services</a>
      <a href="#process" class="hover:text-blue-600 transition">Process</a>

      <a href="auth/login.php"
         class="bg-blue-900 text-white px-5 py-2 rounded-lg hover:bg-blue-800 transition">
        Login
      </a>
    </nav>
  </div>
</header>

<!-- HERO SECTION -->
<section class="bg-gradient-to-r from-blue-900 to-blue-700 text-white">
  <div class="max-w-7xl mx-auto px-6 py-24 text-center">
    
    <h2 data-aos="fade-up" class="text-sm tracking-widest text-blue-200 mb-4 uppercase">
      Digital Governance Platform
    </h2>

    <h1 data-aos="fade-up" data-aos-delay="150"
        class="text-4xl md:text-5xl font-bold mb-6 leading-tight">
      Web-Based Barangay Document <br> Request and Management System
    </h1>

    <p data-aos="fade-up" data-aos-delay="300"
       class="max-w-2xl mx-auto text-blue-100 mb-8">
      A secure and cloud-based platform designed to streamline barangay services,
      reduce processing time, and improve community accessibility.
    </p>

    <div data-aos="fade-up" data-aos-delay="450"
         class="flex justify-center gap-4 flex-wrap">
      <a href="auth/register.php"
         class="bg-white text-blue-900 px-6 py-3 rounded-lg font-semibold hover:bg-gray-200 transition">
         Get started
      </a>

      <a href="#services"
         class="border border-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-900 transition">
         View Services
      </a>
    </div>
  </div>
</section>
<!-- ABOUT US SECTION -->
<section id="about" class="py-20 bg-gradient-to-r from-blue-900 via-blue-800 to-blue-900 text-white">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid md:grid-cols-2 gap-12 items-center">

      <!-- IMAGE -->
      <div data-aos="fade-right">
        <img src="images/longlong.webp"
             alt="Barangay Office"
             class="rounded-2xl shadow-2xl w-full object-cover h-[400px] border border-white/20">
      </div>

      <!-- TEXT -->
      <div data-aos="fade-left">
        <h3 class="text-3xl font-bold mb-6">
          About Our Barangay System
        </h3>

        <p class="text-blue-100 mb-4 leading-relaxed">
          The Web-Based Barangay Document Request System modernizes local
          government services by allowing residents to request documents
          online and track their status in real time.
        </p>

        <p class="text-blue-100 mb-6 leading-relaxed">
          Our goal is to promote transparency, efficiency, and accessibility
          while minimizing long queues and manual paperwork.
        </p>

        <a href="auth/register.php"
           class="inline-block bg-white text-blue-900 px-6 py-3 rounded-lg font-semibold hover:bg-blue-100 transition duration-300 shadow-lg">
           Get Started
        </a>
      </div>

    </div>
  </div>
</section>


<!-- SERVICES SECTION -->
<section id="services" class="py-20 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6">

    <div data-aos="fade-up" class="text-center mb-14">
      <h3 class="text-3xl font-bold text-gray-800">
        Available Barangay Services
      </h3>
      <p class="text-gray-500 mt-3">
        Request official documents online in a few easy steps.
      </p>
    </div>

    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-8">

      <div data-aos="zoom-in" class="bg-white p-8 rounded-xl border hover:shadow-lg transition">
        <h4 class="font-semibold text-lg text-blue-900">Barangay Clearance</h4>
        <p class="text-sm text-gray-600 mt-3">
          Issued for employment, business, travel, and other legal purposes.
        </p>
      </div>

      <div data-aos="zoom-in" data-aos-delay="150"
           class="bg-white p-8 rounded-xl border hover:shadow-lg transition">
        <h4 class="font-semibold text-lg text-blue-900">Certificate of Residency</h4>
        <p class="text-sm text-gray-600 mt-3">
          Official proof of residence within the barangay jurisdiction.
        </p>
      </div>

      <div data-aos="zoom-in" data-aos-delay="300"
           class="bg-white p-8 rounded-xl border hover:shadow-lg transition">
        <h4 class="font-semibold text-lg text-blue-900">Certificate of Indigency</h4>
        <p class="text-sm text-gray-600 mt-3">
          Required for financial assistance and government programs.
        </p>
      </div>

    </div>
  </div>
</section>

<!-- PROCESS SECTION -->
<section id="process" class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-6">

    <div data-aos="fade-up" class="text-center mb-14">
      <h3 class="text-3xl font-bold text-gray-800">
        Registration & Request Process
      </h3>
      <p class="text-gray-500 mt-3">
        Follow these simple steps to request documents online.
      </p>
    </div>

    <div class="grid md:grid-cols-3 gap-8 text-center">

      <div data-aos="fade-up" class="bg-gray-50 p-8 rounded-xl shadow-sm">
        <div class="text-blue-900 font-bold text-xl mb-3">Step 1</div>
        <h4 class="font-semibold mb-2">Register Account</h4>
        <p class="text-sm text-gray-500">
          Fill out the registration form with valid details.
        </p>
      </div>

      <div data-aos="fade-up" data-aos-delay="150"
           class="bg-gray-50 p-8 rounded-xl shadow-sm">
        <div class="text-blue-900 font-bold text-xl mb-3">Step 2</div>
        <h4 class="font-semibold mb-2">Verify & Approval</h4>
        <p class="text-sm text-gray-500">
          Confirm your email and wait for admin approval.
        </p>
      </div>

      <div data-aos="fade-up" data-aos-delay="300"
           class="bg-gray-50 p-8 rounded-xl shadow-sm">
        <div class="text-blue-900 font-bold text-xl mb-3">Step 3</div>
        <h4 class="font-semibold mb-2">Request & Pick Up</h4>
        <p class="text-sm text-gray-500">
          Submit your request online and collect once approved.
        </p>
      </div>

    </div>
  </div>
</section>

<!-- CTA -->
<section class="bg-blue-900 text-white py-16">
  <div data-aos="fade-up" class="max-w-4xl mx-auto text-center px-6">
    <h3 class="text-3xl font-bold mb-4">
      Start Your Online Request Today
    </h3>
    <p class="text-blue-200 mb-8">
      Access barangay services anytime, anywhere.
    </p>
    <a href="auth/register.php"
       class="bg-white text-blue-900 px-8 py-3 rounded-lg font-semibold hover:bg-gray-200 transition">
       Create Your Account
    </a>
  </div>
</section>

<!-- FOOTER -->
<footer class="bg-gray-900 text-gray-400 text-sm">
  <div class="max-w-7xl mx-auto px-6 py-8 text-center">
    © <?php echo date('Y'); ?> Barangay Document Request System. All rights reserved.
  </div>
</footer>

<!-- AOS Script -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 1000,
    once: true,
    offset: 100
  });
</script>

</body>
</html>

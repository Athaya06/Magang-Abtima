<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= esc($title ?? 'ABTIMA') ?></title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- AOS (opsional) -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet"/>
  <!-- Custom CSS -->
  <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>

<body class="bg-white text-gray-900 transition-colors">
  <!-- Navbar -->
  <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md shadow-md border-b border-gray-200">
    <div class="max-w-7xl mx-auto flex items-center justify-between py-4 px-6">
      <!-- Logo -->
      <div class="flex items-center gap-3">
        <img src="<?= base_url('images/logo.png') ?>" alt="Logo Abtima" class="h-10 w-10 rounded-full shadow-md">
        <span class="text-4xl font-extrabold tracking-wide" style="color:#800000;">ABTIMA</span>
      </div>

      <!-- Menu -->
      <nav class="hidden md:flex space-x-8 font-medium">
        <a href="#hero" class="hover:text-[#800000] transition">Home</a>
        <a href="#about" class="hover:text-[#800000] transition">Tentang</a>
        <a href="#services" class="hover:text-[#800000] transition">Layanan</a>
        <a href="#projects" class="hover:text-[#800000] transition">Portfolio</a>
        <a href="#testimonial" class="hover:text-[#800000] transition">Testimonial</a>
        <a href="#pricing" class="hover:text-[#800000] transition">Pricing</a>
        <a href="#partners" class="hover:text-[#800000]">Partner</a>
        <a href="#karir" class="hover:text-[#800000]">Karir</a>
        <a href="#maps" class="hover:text-[#800000] transition">Kontak</a>
      </nav>

      <!-- CTA -->
      <div class="flex items-center gap-3">
        <a href="#contact" class="hidden md:inline-block px-4 py-2 rounded-lg bg-[#800000] text-white font-semibold hover:bg-[#660000] shadow">
          Hubungi Kami
        </a>

        <!-- Mobile Menu Button -->
        <button id="menuToggle" class="md:hidden p-2 rounded-lg bg-gray-200">☰</button>
      </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden bg-white shadow-md">
      <nav class="flex flex-col space-y-4 py-4 px-6 font-medium">
        <a href="#hero" class="hover:text-[#800000]">Home</a>
        <a href="#about" class="hover:text-[#800000]">Tentang</a>
        <a href="#services" class="hover:text-[#800000]">Layanan</a>
        <a href="#projects" class="hover:text-[#800000]">Proyek</a>
        <a href="#testimonial" class="hover:text-[#800000]">Testimonial</a>
        <a href="#pricing" class="hover:text-[#800000]">Pricing</a>
        <a href="#partners" class="hover:text-[#800000]">Partner</a>
        <a href="#karir" class="hover:text-[#800000]">Karir</a>
        <a href="#maps" class="hover:text-[#800000]">Kontak</a>
      </nav>
    </div>
  </header>

  <!-- Main Content -->
  <main>
    <?= $this->renderSection('content') ?>
  </main>

  <!-- Footer -->
  <footer class="bg-gray-100 py-6 mt-12">
    <div class="container mx-auto text-center text-gray-600">
      &copy; <?= date('Y') ?> PT Abqory Multi Prima. All Rights Reserved.
    </div>
  </footer>

  <!-- AOS -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>AOS.init();</script>

  <!-- Custom JS -->
  <script src="<?= base_url('js/main.js') ?>"></script>
</body>
</html>

<?= $this->extend('layout') ?>
<?= $this->section('content') ?>


<!-- Hero Section -->
<section id="hero" class="relative min-h-screen flex items-center bg-gradient-to-r from-gray-100 to-white">
  <div class="container mx-auto px-6 py-24 grid md:grid-cols-2 gap-12 items-center">

    <!-- Kiri: Deskripsi -->
    <div class="space-y-8" data-aos="fade-right">
      <!-- Badge -->
      <span class="inline-block px-4 py-1 text-sm font-medium tracking-wide bg-[#800000]/10 text-[#800000] rounded-full">
        Solusi Konstruksi Profesional
      </span>

      <h1 class="text-5xl md:text-6xl font-extrabold leading-tight text-gray-900">
        PT Abqory Multi Prima
      </h1>

      <p class="text-lg md:text-xl text-gray-600 max-w-xl leading-relaxed">
        Mitra terpercaya dalam <span class="font-semibold">arsitektur, infrastruktur, dan pembangunan</span> 
        dengan komitmen pada kualitas, ketepatan waktu, dan kepuasan klien.
      </p>

      <div class="flex gap-4 pt-4">
        <a href="#services" 
           class="px-8 py-3 rounded-lg bg-[#800000] hover:bg-[#660000] text-white transition font-semibold shadow-lg hover:shadow-xl">
           Layanan Kami
        </a>
        <a href="#contact" 
           class="px-8 py-3 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 transition font-semibold">
           Hubungi Kami
        </a>
      </div>
    </div>

    <!-- Kanan: Slideshow Foto Perusahaan -->
    <div class="relative group overflow-hidden rounded-xl shadow-xl border" data-aos="fade-left">
        <div class="absolute inset-0 rounded-xl bg-[#800000]/10 blur-2xl opacity-30 group-hover:opacity-40 transition"></div>

        <!-- Container Slide -->
        <div id="hero-slider" class="relative w-full h-[420px] overflow-hidden rounded-xl">
            <div class="slide absolute inset-0 opacity-100 transition-opacity duration-700">
                <img src="<?= base_url('images/perusahaan1.jpg') ?>" alt="Perusahaan 1" class="w-full h-full object-cover rounded-xl">
            </div>
            <div class="slide absolute inset-0 opacity-0 transition-opacity duration-700">
                <img src="<?= base_url('images/perusahaan2.jpg') ?>" alt="Perusahaan 2" class="w-full h-full object-cover rounded-xl">
            </div>
            <div class="slide absolute inset-0 opacity-0 transition-opacity duration-700">
                <img src="<?= base_url('images/perusahaan3.jpg') ?>" alt="Perusahaan 3" class="w-full h-full object-cover rounded-xl">
            </div>
            <div class="slide absolute inset-0 opacity-0 transition-opacity duration-700">
                <img src="<?= base_url('images/perusahaan4.jpg') ?>" alt="Perusahaan 3" class="w-full h-full object-cover rounded-xl">
            </div>
        </div>

        <!-- Tombol navigasi -->
        <button id="prev-hero-slide" class="absolute left-3 top-1/2 -translate-y-1/2 bg-[#800000]/60 text-white p-2 rounded-full hover:bg-[#660000]">
            ‹
        </button>
        <button id="next-hero-slide" class="absolute right-3 top-1/2 -translate-y-1/2 bg-[#800000]/60 text-white p-2 rounded-full hover:bg-[#660000]">
            ›
        </button>
    </div>
  </div>
</section>

<!-- Script Slide -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
      const slides = document.querySelectorAll("#hero-slider .slide");
      let index = 0;

      function showSlide(i) {
          slides.forEach((s, idx) => s.style.opacity = idx === i ? "1" : "0");
      }

      document.getElementById("next-hero-slide").addEventListener("click", () => {
          index = (index + 1) % slides.length;
          showSlide(index);
      });

      document.getElementById("prev-hero-slide").addEventListener("click", () => {
          index = (index - 1 + slides.length) % slides.length;
          showSlide(index);
      });

      // Auto slide setiap 4 detik
      setInterval(() => {
          index = (index + 1) % slides.length;
          showSlide(index);
      }, 4000);
  });
</script>



<!-- Tentang Kami -->
<section id="about" class="container mx-auto py-20 px-6">
    <h2 class="text-4xl font-bold text-center mb-12 text-[#800000]">Tentang Kami</h2>
    <div class="grid md:grid-cols-3 gap-8 text-center">
        <div class="p-6 bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-2xl transition" data-aos="fade-up">
            <div class="text-[#800000] text-5xl mb-4">🏗️</div>
            <h3 class="text-xl font-semibold mb-2">Berpengalaman</h3>
            <p>Kami telah menangani berbagai proyek besar dengan standar internasional.</p>
        </div>
        <div class="p-6 bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-2xl transition" data-aos="fade-up" data-aos-delay="150">
            <div class="text-[#800000] text-5xl mb-4">⚡</div>
            <h3 class="text-xl font-semibold mb-2">Tepat Waktu</h3>
            <p>Proyek dikerjakan sesuai jadwal tanpa mengurangi kualitas hasil.</p>
        </div>
        <div class="p-6 bg-white dark:b  g-gray-800 rounded-2xl shadow-lg hover:shadow-2xl transition" data-aos="fade-up" data-aos-delay="300">
            <div class="text-[#800000] text-5xl mb-4">💡</div>
            <h3 class="text-xl font-semibold mb-2">Inovatif</h3>
            <p>Kami selalu menggunakan teknologi terbaru untuk hasil lebih efisien.</p>
        </div>
    </div>
</section>

<!-- Layanan -->
<section id="services" class="bg-gray-100 dark:bg-gray-900 py-20 px-6">
    <h2 class="text-4xl font-bold text-center mb-12 text-[#800000]">Layanan Kami</h2>
    <div class="grid md:grid-cols-3 gap-8 container mx-auto">
        <div class="p-6 bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:-translate-y-2 hover:shadow-2xl transition text-center" data-aos="zoom-in">
            <div class="text-5xl text-[#800000] mb-4">🏢</div>
            <h3 class="text-xl font-semibold mb-2">Konstruksi Gedung</h3>
            <p>Membangun gedung perkantoran, hotel, dan fasilitas publik dengan standar kualitas tinggi.</p>
        </div>
        <div class="p-6 bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:-translate-y-2 hover:shadow-2xl transition text-center" data-aos="zoom-in" data-aos-delay="150">
            <div class="text-5xl text-[#800000] mb-4">🏠</div>
            <h3 class="text-xl font-semibold mb-2">Arsitektur Rumah</h3>
            <p>Mendesain dan membangun rumah modern sesuai kebutuhan dan gaya hidup Anda.</p>
        </div>
        <div class="p-6 bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:-translate-y-2 hover:shadow-2xl transition text-center" data-aos="zoom-in" data-aos-delay="300">
            <div class="text-5xl text-[#800000] mb-4">🛣️</div>
            <h3 class="text-xl font-semibold mb-2">Infrastruktur Jalan</h3>
            <p>Pembangunan dan perawatan jalan, jembatan, serta sarana transportasi lainnya.</p>
        </div>
    </div>
</section>

<!-- Proyek Terbaru -->
<section id="projects" class="container mx-auto py-20 px-6">
    <h2 class="text-4xl font-bold text-center mb-12 text-[#800000]">Portfolio</h2>
    <div class="grid md:grid-cols-3 gap-6">
        <div class="rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition" data-aos="flip-left">
            <img src="https://static.wixstatic.com/media/c5bb33_2c2d9ce9f28447e1a9670e7d0dcce6d0~mv2.gif" class="w-full h-64 object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-lg">Gedung Perkantoran</h3>
                <p class="text-gray-600 dark:text-gray-300">Jakarta, 2024</p>
            </div>
        </div>
        <div class="rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition" data-aos="flip-left" data-aos-delay="150">
            <img src="https://events.rumah123.com/wp-content/uploads/sites/38/2023/06/23141300/Pembangunan-Perumahan-1024x631.jpg" class="w-full h-64 object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-lg">Perumahan Elite</h3>
                <p class="text-gray-600 dark:text-gray-300">Bandung, 2023</p>
            </div>
        </div>
        <div class="rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition" data-aos="flip-left" data-aos-delay="300">
            <img src="https://tender-indonesia.com/newsrectory/events/24(29).jpg" class="w-full h-64 object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-lg">Jembatan Modern</h3>
                <p class="text-gray-600 dark:text-gray-300">Surabaya, 2022</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonial -->
<section id="testimonial" class="bg-gray-100 dark:bg-gray-900 py-20 px-6">
    <h2 class="text-4xl font-bold text-center mb-12 text-[#800000]">Apa Kata Klien</h2>
    <div class="grid md:grid-cols-3 gap-8 container mx-auto">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg hover:shadow-2xl transition" data-aos="fade-right">
            <p>"Pelayanan luar biasa, hasil sesuai harapan, dan tim yang profesional."</p>
            <div class="mt-4 font-bold text-[#800000]">– Andi, CEO Startup</div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg hover:shadow-2xl transition" data-aos="fade-up">
            <p>"Proyek selesai tepat waktu dengan kualitas terbaik. Sangat puas!"</p>
            <div class="mt-4 font-bold text-[#800000]">– Siti, Arsitek</div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg hover:shadow-2xl transition" data-aos="fade-left">
            <p>"Harga kompetitif dan pelayanan ramah. Highly recommended."</p>
            <div class="mt-4 font-bold text-[#800000]">– Budi, Pengusaha</div>
        </div>
    </div>
</section>

<!-- Pricing -->
<section id="pricing" class="container mx-auto py-20 px-6">
    <h2 class="text-4xl font-bold text-center mb-12 text-[#800000]">Paket Harga</h2>
    <div class="grid md:grid-cols-3 gap-8">
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg text-center hover:shadow-2xl transition" data-aos="zoom-in">
            <h3 class="text-2xl font-bold mb-4">Basic</h3>
            <p class="text-4xl font-bold text-[#800000] mb-4">Rp10jt</p>
            <ul class="mb-6 space-y-2 text-gray-600 dark:text-gray-300">
                <li>✔ Desain Rumah</li>
                <li>✔ Konsultasi</li>
                <li>✘ Renovasi</li>
            </ul>
            <a href="#contact" class="px-4 py-2 bg-[#800000] text-white rounded-lg hover:bg-[#660000] transition">Pilih Paket</a>
        </div>
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg text-center border-2 border-[#800000] hover:shadow-2xl transition" data-aos="zoom-in" data-aos-delay="150">
            <h3 class="text-2xl font-bold mb-4">Pro</h3>
            <p class="text-4xl font-bold text-[#800000] mb-4">Rp25jt</p>
            <ul class="mb-6 space-y-2 text-gray-600 dark:text-gray-300">
                <li>✔ Desain + Pembangunan</li>
                <li>✔ Renovasi</li>
                <li>✔ Garansi 1 Tahun</li>
            </ul>
            <a href="#contact" class="px-4 py-2 bg-[#800000] text-white rounded-lg hover:bg-[#660000] transition">Pilih Paket</a>
        </div>
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg text-center hover:shadow-2xl transition" data-aos="zoom-in" data-aos-delay="300">
            <h3 class="text-2xl font-bold mb-4">Premium</h3>
            <p class="text-4xl font-bold text-[#800000] mb-4">Rp50jt</p>
            <ul class="mb-6 space-y-2 text-gray-600 dark:text-gray-300">
                <li>✔ Full Pembangunan</li>
                <li>✔ Renovasi & Interior</li>
                <li>✔ Garansi 3 Tahun</li>
            </ul>
            <a href="#contact" class="px-4 py-2 bg-[#800000] text-white rounded-lg hover:bg-[#660000] transition">Pilih Paket</a>
        </div>
    </div>
</section>

<!-- Contact -->
<section id="contact" class="bg-[#800000] py-20 px-6 text-white">
  <h2 class="text-4xl font-bold text-center mb-12">Hubungi Kami</h2>
  
  <form action="mailto:hrd@abtima.co.id?subject=Permintaan%20Penawaran%20Harga" 
        method="POST" enctype="text/plain"
        class="max-w-2xl mx-auto bg-white text-gray-800 p-8 rounded-xl shadow-lg space-y-4" 
        data-aos="fade-up">

      <input type="text" name="Nama" placeholder="Nama" 
             class="w-full p-3 rounded-lg border focus:ring-2 focus:ring-[#800000]" required>

      <input type="email" name="Email" placeholder="Email" 
             class="w-full p-3 rounded-lg border focus:ring-2 focus:ring-[#800000]" required>

      <input type="text" name="Perusahaan" placeholder="Nama Perusahaan" 
             class="w-full p-3 rounded-lg border focus:ring-2 focus:ring-[#800000]">

      <textarea name="Pesan" placeholder="Tuliskan detail permintaan Anda di sini..." 
                class="w-full p-3 rounded-lg border focus:ring-2 focus:ring-[#800000]" rows="5" required></textarea>

      <button type="submit" 
              class="w-full bg-[#800000] text-white py-3 rounded-lg hover:bg-[#660000] transition">
        Kirim
      </button>
  </form>
</section>

<!-- Partner Kami -->
<section id="partners" class="py-20 px-6 bg-white dark:bg-gray-900">
    <h2 class="text-4xl font-bold text-center mb-12 text-[#800000]">Partner Kami</h2>
    <div class="container mx-auto">
        <p class="text-center text-gray-600 dark:text-gray-300 max-w-2xl mx-auto mb-12">
            Kami bangga telah bekerja sama dengan berbagai perusahaan ternama untuk mewujudkan proyek-proyek berkualitas tinggi.
        </p>

        <!-- Grid Logo Partner -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-8 items-center justify-center">
            <!-- Partner 1 -->
            <div class="flex items-center justify-center grayscale hover:grayscale-0 transition" data-aos="zoom-in">
                <img src="<?= base_url('images/Isuzu.png') ?>" alt="Partner 1" class="max-h-16 object-contain">
            </div>
            <!-- Partner 2 -->
            <div class="flex items-center justify-center grayscale hover:grayscale-0 transition" data-aos="zoom-in" data-aos-delay="100">
                <img src="<?= base_url('images/Honda.png') ?>" alt="Partner 2" class="max-h-16 object-contain">
            </div>
            <!-- Partner 3 -->
            <div class="flex items-center justify-center grayscale hover:grayscale-0 transition" data-aos="zoom-in" data-aos-delay="200">
                <img src="<?= base_url('images/Yamaha.png') ?>" alt="Partner 3" class="max-h-16 object-contain">
            </div>
            <!-- Partner 4 -->
            <div class="flex items-center justify-center grayscale hover:grayscale-0 transition" data-aos="zoom-in" data-aos-delay="300">
                <img src="<?= base_url('images/Suzuki.png') ?>" alt="Partner 4" class="max-h-16 object-contain">
            </div>
            <!-- Partner 5 -->
            <div class="flex items-center justify-center grayscale hover:grayscale-0 transition" data-aos="zoom-in" data-aos-delay="400">
                <img src="<?= base_url('images/Toyota.png') ?>" alt="Partner 5" class="max-h-16 object-contain">
            </div>
        </div>
    </div>
</section>

<!-- Karir -->
<section id="karir" class="py-20 px-6 bg-gray-100 dark:bg-gray-800">
    <h2 class="text-4xl font-bold text-center mb-12 text-[#800000]">Karir</h2>
    <div class="container mx-auto">
        <p class="text-center text-gray-700 dark:text-gray-300 max-w-2xl mx-auto mb-12">
            Bergabunglah bersama kami untuk tumbuh dan berkembang di lingkungan kerja yang dinamis, profesional, dan berorientasi pada inovasi.
        </p>

        <!-- Daftar Lowongan -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Lowongan 1 -->
            <div class="bg-white dark:bg-gray-900 p-8 rounded-2xl shadow-md hover:shadow-xl transition" data-aos="fade-up">
                <h3 class="text-2xl font-semibold text-[#800000] mb-2">Staff Administrasi</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">
                    Mengelola dokumen, membuat laporan harian, dan membantu kegiatan operasional kantor.
                </p>
                <ul class="text-gray-500 dark:text-gray-400 mb-6 list-disc pl-5 text-sm">
                    <li>Pendidikan minimal D3/S1</li>
                    <li>Menguasai Microsoft Office</li>
                    <li>Teliti dan komunikatif</li>
                </ul>
                <a href="mailto:hrd@abtima.co.id?subject=Lamaran%20Staff%20Administrasi" 
                   class="inline-block bg-[#800000] text-white px-6 py-2 rounded-full hover:bg-[#a00000] transition">
                   Lamar Sekarang
                </a>
            </div>

            <!-- Lowongan 2 -->
            <div class="bg-white dark:bg-gray-900 p-8 rounded-2xl shadow-md hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="100">
                <h3 class="text-2xl font-semibold text-[#800000] mb-2">Teknisi Lapangan</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">
                    Melakukan pemasangan, perawatan, dan perbaikan sistem sesuai standar perusahaan.
                </p>
                <ul class="text-gray-500 dark:text-gray-400 mb-6 list-disc pl-5 text-sm">
                    <li>Pendidikan minimal SMK/D3 Teknik</li>
                    <li>Bersedia kerja lapangan</li>
                    <li>Berpengalaman lebih diutamakan</li>
                </ul>
                <a href="mailto:hrd@abtima.co.id?subject=Lamaran%20Teknisi%20Lapangan" 
                   class="inline-block bg-[#800000] text-white px-6 py-2 rounded-full hover:bg-[#a00000] transition">
                   Lamar Sekarang
                </a>
            </div>

            <!-- Lowongan 3 -->
            <div class="bg-white dark:bg-gray-900 p-8 rounded-2xl shadow-md hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="200">
                <h3 class="text-2xl font-semibold text-[#800000] mb-2">Marketing Executive</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">
                    Bertanggung jawab atas strategi pemasaran dan pengembangan jaringan klien perusahaan.
                </p>
                <ul class="text-gray-500 dark:text-gray-400 mb-6 list-disc pl-5 text-sm">
                    <li>Pendidikan minimal S1 Marketing/Komunikasi</li>
                    <li>Berpenampilan menarik & komunikatif</li>
                    <li>Memiliki kendaraan pribadi</li>
                </ul>
                <a href="mailto:hrd@abtima.co.id?subject=Lamaran%20Marketing%20Executive" 
                   class="inline-block bg-[#800000] text-white px-6 py-2 rounded-full hover:bg-[#a00000] transition">
                   Lamar Sekarang
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Lokasi Kami -->
<section id="maps" class="bg-[#800000] py-20 px-6 text-white">
    <h2 class="text-4xl font-bold text-center mb-12">Lokasi & Kontak Kami</h2>
    
    <div class="container mx-auto grid md:grid-cols-2 gap-10 items-center">
        
        <!-- Kolom Kiri: Google Maps -->
        <div class="w-full h-[450px] rounded-xl overflow-hidden shadow-lg" data-aos="fade-right">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.77590228278!2d107.3220394!3d-6.2931555999999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69772f98191365%3A0x18d368d6ecc45c17!2sPT%20ABQORY%20MULTI%20PRIMA%20(ABTIMA)!5e0!3m2!1sid!2sid!4v1761652605487!5m2!1sid!2sid" 
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

        <!-- Kolom Kanan: Info Kontak -->
        <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-lg space-y-5" data-aos="fade-left">
            <h3 class="text-2xl font-bold text-[#800000] mb-4">Contact Us</h3>
            <p class="text-gray-700 dark:text-gray-300">
                Kami siap membantu kebutuhan konstruksi Anda. Silakan hubungi kami melalui informasi di bawah ini :
            </p>

            <div class="space-y-3 text-gray-700 dark:text-gray-300">
                <div class="flex items-center gap-3">
                    <span class="text-[#800000] text-xl">📍</span>
                    <span>Ruko Green Garden Residence, Blok AA Kav 15, Nagasari, Kec. Karawang Bar., Karawang, Jawa Barat 41312</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-[#800000] text-xl">📞</span>
                    <a href="tel:+622167890123" class="hover:text-[#800000] transition">+62 21 6789 0123</a>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-[#800000] text-xl">✉️</span>
                    <a href="mailto:info@abqorymultiprima.co.id" class="hover:text-[#800000] transition">info@abqorymultiprima.co.id</a>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-[#800000] text-xl">🌐</span>
                    <a href="https://www.abqorymultiprima.co.id" target="_blank" class="hover:text-[#800000] transition">www.abqorymultiprima.co.id</a>
                </div>
            </div>

            <div class="pt-6">
                <a href="#contact" class="inline-block px-6 py-3 bg-[#800000] text-white rounded-lg hover:bg-[#660000] transition">
                    Kirim Pesan
                </a>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

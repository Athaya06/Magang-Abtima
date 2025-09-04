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

    <!-- Kanan: Foto Perusahaan -->
    <div class="relative group" data-aos="fade-left">
        <div class="absolute inset-0 rounded-xl bg-[#800000]/10 blur-2xl opacity-30 group-hover:opacity-40 transition"></div>
        <img src="<?= base_url('images/perusahaan.jpg') ?>" 
            alt="Foto Perusahaan" 
            class="relative rounded-xl shadow-xl border transform group-hover:scale-[1.02] transition duration-500">
    </div>

  </div>
</section>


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
        <div class="p-6 bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-2xl transition" data-aos="fade-up" data-aos-delay="300">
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
    <h2 class="text-4xl font-bold text-center mb-12 text-[#800000]">Proyek Terbaru</h2>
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
    <form class="max-w-2xl mx-auto bg-white text-gray-800 p-8 rounded-xl shadow-lg space-y-4" data-aos="fade-up">
        <input type="text" placeholder="Nama" class="w-full p-3 rounded-lg border focus:ring-2 focus:ring-[#800000]" required>
        <input type="email" placeholder="Email" class="w-full p-3 rounded-lg border focus:ring-2 focus:ring-[#800000]" required>
        <textarea placeholder="Pesan" class="w-full p-3 rounded-lg border focus:ring-2 focus:ring-[#800000]" rows="5" required></textarea>
        <button type="submit" class="w-full bg-[#800000] text-white py-3 rounded-lg hover:bg-[#660000] transition">Kirim</button>
    </form>
</section>

<?= $this->endSection() ?>

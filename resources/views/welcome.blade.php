<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profil['nama'] }} — Resto & Taman Asri</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- AOS (Animate On Scroll) CSS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        garden: {
                            dark: '#1F3A2E',     // Hijau hutan tua
                            primary: '#355E4B',  // Hijau daun utama
                            sage: '#6B8E78',     // Hijau sage lembut
                            light: '#DCE7DF',    // Hijau pastel muda
                        },
                        beige: {
                            light: '#FAF7F2',    // Krem hangat utama
                            base: '#F2ECE1',     // Krem kartu / section
                            dark: '#E2D7C5',     // Border / garis tepi
                        }
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- CSS Kustom: Tema Kebun, Animasi & Efek Hover -->
    <style>
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(1.5deg); }
        }
        @keyframes swayLeaf {
            0%, 100% { transform: rotate(-5deg) scale(1); }
            50% { transform: rotate(7deg) scale(1.06); }
        }

        .animate-float {
            animation: floatSlow 5s ease-in-out infinite;
        }
        .animate-sway {
            animation: swayLeaf 6s ease-in-out infinite;
            transform-origin: bottom center;
        }

        .menu-card {
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease, opacity 0.3s ease;
        }
        .menu-card:hover {
            transform: translateY(-8px);
        }

        ::-webkit-scrollbar {
            width: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #FAF7F2;
        }
        ::-webkit-scrollbar-thumb {
            background: #6B8E78;
            border-radius: 9999px;
            border: 2px solid #FAF7F2;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #355E4B;
        }
    </style>
</head>
<body class="bg-beige-light text-garden-dark font-sans antialiased selection:bg-garden-primary selection:text-white overflow-x-hidden">

    <!-- Indikator Progres Scroll di Paling Atas -->
    <div id="scroll-progress" class="fixed top-0 left-0 h-1 bg-garden-primary z-[60] transition-all duration-150" style="width: 0%"></div>

    <!-- NAVBAR -->
    <header id="navbar" class="fixed w-full top-0 z-50 bg-beige-light/85 backdrop-blur-md border-b border-beige-dark transition-all duration-300">
        <div id="nav-container" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between transition-all duration-300">
            <a href="#beranda" class="flex items-center gap-2.5 group">
                <img src="{{ asset('images/logo.png') }}" 
                     alt="Logo Safira Kusuma Garden" 
                     class="w-10 h-10 rounded-full object-cover border border-beige-dark group-hover:rotate-6 transition-transform duration-300">
                <div>
                    <span class="font-serif font-bold text-2xl tracking-tight text-garden-dark block leading-none">
                        Safira Kusuma Garden
                    </span>
                    <span class="text-[11px] uppercase tracking-[0.22em] text-garden-sage font-semibold">
                        {{ $profil['tagline'] }}
                    </span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-garden-dark/80">
                <a href="#beranda" class="relative py-1 hover:text-garden-primary transition after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-garden-primary hover:after:w-full after:transition-all after:duration-300">Beranda</a>
                <a href="#tentang" class="relative py-1 hover:text-garden-primary transition after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-garden-primary hover:after:w-full after:transition-all after:duration-300">Tentang Kami</a>
                <a href="#menu" class="relative py-1 hover:text-garden-primary transition after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-garden-primary hover:after:w-full after:transition-all after:duration-300">Daftar Menu</a>
                <a href="#kontak" class="relative py-1 hover:text-garden-primary transition after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-garden-primary hover:after:w-full after:transition-all after:duration-300">Kontak & Lokasi</a>
            </nav>

            <a href="https://wa.me/{{ $profil['whatsapp'] }}?text={{ urlencode('Halo ' . $profil['nama'] . ', saya ingin reservasi tempat.') }}" 
               target="_blank"
               class="bg-garden-primary hover:bg-garden-dark text-beige-light text-sm font-medium px-5 py-2.5 rounded-full transition-all duration-300 shadow-sm hover:shadow-md hover:-translate-y-0.5 active:scale-95">
                Reservasi Tempat
            </a>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section id="beranda" class="pt-32 pb-20 md:pt-40 md:pb-28 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        <div class="absolute top-20 right-0 -mr-20 w-96 h-96 rounded-full bg-garden-light/60 blur-3xl -z-10 animate-pulse"></div>
        <div class="absolute bottom-0 left-0 -ml-20 w-80 h-80 rounded-full bg-beige-base blur-2xl -z-10"></div>
        <div class="hidden lg:block absolute top-28 left-12 text-4xl opacity-20 animate-sway select-none pointer-events-none">🌿</div>
        <div class="hidden lg:block absolute bottom-16 right-1/2 text-3xl opacity-20 animate-float select-none pointer-events-none">🍃</div>

        <div class="max-w-6xl mx-auto grid md:grid-cols-12 gap-12 items-center">
            <div class="md:col-span-7 space-y-6" data-aos="fade-right" data-aos-duration="900">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-garden-light/70 border border-garden-sage/30 text-garden-primary text-xs font-semibold tracking-wide">
                    <span class="inline-block animate-sway">🌿</span> Suasana Asri • Hidangan Alami • Karaoke Gratis
                </div>
                <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-bold text-garden-dark leading-[1.15]">
                    Nikmati Sajian Hangat di Tengah Kesejukan <span class="italic text-garden-primary font-medium">Taman Hijau.</span>
                </h1>
                <p class="text-garden-dark/75 text-base sm:text-lg leading-relaxed max-w-xl">
                    {{ $profil['nama'] }} menghadirkan perpaduan cita rasa masakan rumahan Nusantara dengan suasana kebun terbuka yang tenang dan menyegarkan pikiran.
                </p>
                <div class="pt-2 flex flex-wrap items-center gap-4">
                    <a href="#menu" class="bg-garden-primary hover:bg-garden-dark text-beige-light font-medium px-7 py-3.5 rounded-full transition-all duration-300 shadow-md hover:shadow-lg hover:-translate-y-0.5 active:scale-95">
                        Lihat Daftar Menu
                    </a>
                    <a href="#tentang" class="bg-beige-base hover:bg-beige-dark/60 text-garden-dark border border-beige-dark font-medium px-7 py-3.5 rounded-full transition-all duration-300 hover:-translate-y-0.5 active:scale-95">
                        Kenali Kami
                    </a>
                </div>
            </div>

            <div class="md:col-span-5" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="150">
                <div class="relative group">
                    <div class="aspect-[4/5] rounded-t-full rounded-b-3xl overflow-hidden border-8 border-beige-base shadow-xl">
                        <img src="{{ asset('images/foto depan 1.jpeg') }}" 
                             alt="Suasana Taman {{ $profil['nama'] }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"> 
                    </div>
                    <div class="absolute -bottom-5 -left-5 bg-beige-light border border-beige-dark p-4 rounded-2xl shadow-lg max-w-[210px] animate-float">
                        <p class="font-serif font-bold text-garden-primary text-lg flex items-center gap-1.5">
                            <span>🌱</span> 100% Nikmat
                        </p>
                        <p class="text-xs text-garden-dark/70 mt-0.5">Hawa sejuk dan suasana nyaman serta masakan lezat khas Safira Kusuma Garden.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TENTANG KAMI -->
    <section id="tentang" class="py-20 bg-beige-base border-y border-beige-dark px-4 sm:px-6 lg:px-8 overflow-hidden">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center">
            <div class="grid grid-cols-2 gap-4">
                <!-- Foto Kiri (yang sejajar di atas) -->
                <img src="{{ asset('images/foto depan 2.jpeg') }}" 
                     alt="Suasana Kebun Safira Kusuma Garden" 
                     data-aos="fade-up" data-aos-duration="800"
                     class="rounded-2xl aspect-[3/4] object-cover shadow-md hover:scale-[1.03] transition-transform duration-500">
                
                <!-- Foto Kanan (yang posisi agak turun ke bawah) -->
                <img src="{{ asset('images/foto belakang 1.jpeg') }}" 
                     alt="Area Makan Safira Kusuma Garden" 
                     data-aos="fade-up" data-aos-duration="800" data-aos-delay="200"
                     class="rounded-2xl aspect-[3/4] object-cover shadow-md mt-8 hover:scale-[1.03] transition-transform duration-500">
            </div>

            <div class="space-y-5" data-aos="fade-left" data-aos-duration="900">
                <span class="text-xs uppercase tracking-[0.2em] text-garden-sage font-bold">Tentang Kami</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-garden-dark">
                    Berawal dari Kecintaan pada Alam dan Masakan Keluarga
                </h2>
                <p class="text-garden-dark/80 leading-relaxed">
                    <strong>{{ $profil['nama'] }}</strong> didirikan sebagai ruang singgah bagi siapa saja yang merindukan ketenangan suasana kebun tanpa harus pergi jauh. Setiap sudut kami rancang dengan rimbunnya pepohonan, gemericik air kolam, dan udara segar.
                </p>
                <p class="text-garden-dark/80 leading-relaxed">
                    Kami percaya bahwa makanan terbaik lahir dari bahan-bahan yang segar dan dimasak dengan sepenuh hati. Setiap hidangan di sini disiapkan dengan resep keluarga yang telah diwariskan, menghadirkan rasa yang autentik dan memuaskan.
                </p>

                <p class="text-garden-dark/80 leading-relaxed">
                    Selain itu Safira Kusuma Garden juga menyediakan fasilitas karaoke gratis untuk menambah keseruan berkumpul bersama teman dan keluarga. Nikmati momen berharga sambil menyanyikan lagu favorit Anda di tengah suasana asri.
                </p>

                <div class="grid grid-cols-3 gap-4 pt-4 border-t border-beige-dark">
                    <div data-aos="zoom-in" data-aos-delay="100">
                        <p class="font-serif text-2xl font-bold text-garden-primary">Asri</p>
                        <p class="text-xs text-garden-dark/70 mt-1">Area Outdoor & Indoor</p>
                    </div>
                    <div data-aos="zoom-in" data-aos-delay="250">
                        <p class="font-serif text-2xl font-bold text-garden-primary">Alami</p>
                        <p class="text-xs text-garden-dark/70 mt-1">Rempah Alami</p>
                    </div>
                    <div data-aos="zoom-in" data-aos-delay="400">
                        <p class="font-serif text-2xl font-bold text-garden-primary">Nyaman</p>
                        <p class="text-xs text-garden-dark/70 mt-1">Ramah Keluarga & Anak</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- DAFTAR MENU -->
    <section id="menu" class="py-24 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <div class="text-center max-w-2xl mx-auto space-y-3 mb-10" data-aos="fade-up" data-aos-duration="800">
                <span class="text-xs uppercase tracking-[0.2em] text-garden-sage font-bold">Sajian Spesial</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-garden-dark">Daftar Menu Pilihan</h2>
                <p class="text-garden-dark/75 text-sm sm:text-base">
                    Disiapkan segar setiap hari untuk menemani waktu santai Anda bersama keluarga dan sahabat.
                </p>

                <!-- Kotak Pencarian Menu -->
                <div class="pt-4 max-w-md mx-auto">
                    <input type="text" 
                           id="search-menu" 
                           onkeyup="applyFilters()" 
                           placeholder="🔍 Cari nama makanan atau minuman..." 
                           class="w-full px-5 py-3 rounded-full bg-beige-base border border-beige-dark text-sm text-garden-dark placeholder-garden-dark/50 focus:outline-none focus:border-garden-primary focus:ring-2 focus:ring-garden-primary/20 transition-all">
                </div>

                <!-- Filter Kategori Otomatis -->
                <div class="pt-3 flex flex-wrap justify-center gap-2" id="filter-buttons">
                    <button onclick="setKategori('Semua', this)" class="filter-btn active px-5 py-2 rounded-full text-sm font-medium bg-garden-primary text-beige-light transition-all duration-300 shadow-sm active:scale-95">
                        Semua Menu
                    </button>
                    @foreach($kategoris as $kat)
                    <button onclick="setKategori('{{ $kat }}', this)" class="filter-btn px-5 py-2 rounded-full text-sm font-medium bg-beige-base text-garden-dark hover:bg-beige-dark/60 transition-all duration-300 active:scale-95">
                        {{ $kat }}
                    </button>
                    @endforeach
                </div>
            </div>

            <!-- Grid Kartu Menu (Tanpa Tombol Pesan WA) -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8" id="menu-grid">
                @foreach($menus as $index => $item)
                <div class="menu-card group bg-beige-base border border-beige-dark rounded-3xl overflow-hidden flex flex-col hover:shadow-xl" 
                     data-aos="fade-up"
                     data-aos-duration="700"
                     data-aos-delay="{{ ($index % 3) * 120 }}"
                     data-kategori="{{ $item['kategori'] }}"
                     data-nama="{{ strtolower($item['nama']) }}">
                    <div class="relative h-52 overflow-hidden bg-garden-light/40">
                        <img src="{{ $item['gambar'] }}" 
                             alt="{{ $item['nama'] }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                        @if(!empty($item['favorit']))
                        <span class="absolute top-3 left-3 bg-garden-primary text-beige-light text-xs font-medium px-3 py-1 rounded-full shadow">
                            ★ Favorit Cafe
                        </span>
                        @endif
                        <span class="absolute bottom-3 right-3 bg-beige-light/95 text-garden-dark text-xs font-semibold px-3 py-1 rounded-full">
                            {{ $item['kategori'] }}
                        </span>
                    </div>
                    <div class="p-6 flex-1">
                        <div class="flex justify-between items-start gap-2 mb-2">
                            <h3 class="font-serif text-xl font-bold text-garden-dark group-hover:text-garden-primary transition-colors">{{ $item['nama'] }}</h3>
                            <span class="font-semibold text-garden-primary whitespace-nowrap">{{ $item['harga'] }}</span>
                        </div>
                        <p class="text-sm text-garden-dark/75 leading-relaxed">
                            {{ $item['deskripsi'] }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pesan Jika Pencarian Tidak Ditemukan -->
            <div id="empty-state" class="hidden text-center py-12 text-garden-dark/60">
                Menu yang Anda cari belum tersedia. Silakan coba kata kunci lain.
            </div>
        </div>
    </section>

    <!-- KONTAK & LOKASI -->
    <section id="kontak" class="py-20 bg-garden-dark text-beige-light px-4 sm:px-6 lg:px-8 overflow-hidden">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-6" data-aos="fade-right" data-aos-duration="900">
                <span class="text-xs uppercase tracking-[0.2em] text-garden-light font-semibold">Kunjungi Kami</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold">
                    Kontak & Jam Operasional
                </h2>
                <p class="text-beige-light/80 leading-relaxed">
                    Ingin mengadakan acara keluarga, rapat outdoor maupun indoor, atau sekadar memesan tempat lebih awal? Hubungi kami langsung melalui kontak di bawah ini.
                </p>

                <div class="space-y-4 pt-2">
                    <div class="flex items-start gap-4 group">
                        <div class="w-10 h-10 rounded-full bg-garden-primary flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">📍</div>
                        <div>
                            <h4 class="font-semibold text-beige-light">Alamat Cafe</h4>
                            <p class="text-sm text-beige-light/75 mt-0.5">{{ $profil['alamat'] }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 group">
                        <div class="w-10 h-10 rounded-full bg-garden-primary flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">🕒</div>
                        <div>
                            <h4 class="font-semibold text-beige-light">Jam Buka</h4>
                            <p class="text-sm text-beige-light/75 mt-0.5 leading-relaxed">{!! nl2br(e($profil['jam_buka'])) !!}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 group">
                        <div class="w-10 h-10 rounded-full bg-garden-primary flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">📞</div>
                        <div>
                            <h4 class="font-semibold text-beige-light">WhatsApp & Telepon</h4>
                            <p class="text-sm text-beige-light/75 mt-0.5">{{ $profil['telepon'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="pt-4">
                    <a href="https://wa.me/{{ $profil['whatsapp'] }}?text={{ urlencode('Halo ' . $profil['nama'] . ', saya ingin bertanya seputar reservasi tempat.') }}" 
                       target="_blank" 
                       class="inline-flex items-center gap-2 bg-beige-base hover:bg-beige-light text-garden-dark font-semibold px-6 py-3.5 rounded-full transition-all duration-300 hover:-translate-y-0.5 shadow-md">
                        <span>💬</span> Hubungi WhatsApp Sekarang
                    </a>
                </div>
            </div>

            <!-- Embed Peta Google Maps -->
            <div data-aos="fade-left" data-aos-duration="900" class="rounded-3xl overflow-hidden border-4 border-garden-primary shadow-xl h-80 md:h-96 bg-beige-base">
                <iframe 
                    src="{{ $profil['maps_url'] }}" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-garden-dark border-t border-garden-primary/40 py-8 px-4 text-center text-sm text-beige-light/60">
        <p>© {{ date('Y') }} {{ $profil['nama'] }}. Dibuat dengan suasana hangat & alami.</p>
    </footer>

    <!-- AOS (Animate On Scroll) JS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            offset: 60,
        });

        window.addEventListener('scroll', () => {
            const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (winScroll / height) * 100;
            document.getElementById('scroll-progress').style.width = scrolled + '%';

            const navContainer = document.getElementById('nav-container');
            const navbar = document.getElementById('navbar');
            if (winScroll > 40) {
                navContainer.classList.remove('h-20');
                navContainer.classList.add('h-16');
                navbar.classList.add('shadow-sm');
            } else {
                navContainer.classList.remove('h-16');
                navContainer.classList.add('h-20');
                navbar.classList.remove('shadow-sm');
            }
        });

        let activeKategori = 'Semua';

        function setKategori(kategori, btn) {
            activeKategori = kategori;
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('bg-garden-primary', 'text-beige-light', 'shadow-sm');
                b.classList.add('bg-beige-base', 'text-garden-dark');
            });
            btn.classList.remove('bg-beige-base', 'text-garden-dark');
            btn.classList.add('bg-garden-primary', 'text-beige-light', 'shadow-sm');
            applyFilters();
        }

        function applyFilters() {
            const keyword = document.getElementById('search-menu').value.toLowerCase();
            let visibleCount = 0;

            document.querySelectorAll('.menu-card').forEach(card => {
                const matchKategori = (activeKategori === 'Semua' || card.dataset.kategori === activeKategori);
                const matchSearch = card.dataset.nama.includes(keyword);

                if (matchKategori && matchSearch) {
                    card.style.display = 'flex';
                    setTimeout(() => { card.style.opacity = '1'; }, 10);
                    visibleCount++;
                } else {
                    card.style.opacity = '0';
                    card.style.display = 'none';
                }
            });

            document.getElementById('empty-state').style.display = (visibleCount === 0) ? 'block' : 'none';
        }
    </script>
</body>
</html>
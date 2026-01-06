<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SiSMA</title>
    @vite(['resources/js/app.js', 'resources/css/app.css'])
</head>

<body class="font-poppins scroll-smooth">

    <nav class="sticky top-0 bg-white z-50 shadow">
    <div class="container mx-auto px-4 py-3 flex items-center justify-between">

        <!-- Logo -->
        <a href="#">
        <img src="{{ asset('images/logo_sekolah.png') }}" class="h-12">
        </a>

        <!-- Menu Desktop -->
        <div class="hidden md:flex space-x-8 font-semibold">
        <a href="#beranda" class="hover:text-blue-600">Beranda</a>
        <a href="#Profil" class="hover:text-blue-600">Profil</a>
        <a href="#Kontak" class="hover:text-blue-600">Kontak</a>
        </div>

        <!-- Button Desktop -->
        <button class="hidden md:block bg-blue-500 text-white px-4 py-2 rounded-full">
        Login
        </button>

        <!-- Hamburger Button (Mobile) -->
        <button id="menu-btn" class="md:hidden focus:outline-none">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
            d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        </button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
        <div class="flex flex-col space-y-4 p-4 font-semibold">
        <a href="#beranda" class="hover:text-blue-600">Beranda</a>
        <a href="#Profil" class="hover:text-blue-600">Profil</a>
        <a href="#Kontak" class="hover:text-blue-600">Kontak</a>

        <button class="bg-blue-500 text-white px-4 py-2 rounded-full w-fit">
            Login
        </button>
        </div>
    </div>
    </nav>

    <!-- ================= BERANDA ================= -->
    <section id="beranda"
        class="relative bg-cover bg-center flex items-center scroll-mt-24"
        style="background-image: url('{{ asset('images/gambar_sekolah.png') }}'); height: 70vh;">

        <div class="absolute inset-0 bg-black/50"></div>

        <div class="relative container mx-auto px-6 text-center">
            <h1 class="text-white text-2xl md:text-4xl font-bold mb-4">
                Selamat Datang di SISMA
            </h1>
            <p class="text-white text-base md:text-lg">
                Sistem Informasi Sekolah untuk Mempermudah Manajemen Kegiatan Akademik
            </p>
        </div>
    </section>

    <!-- ================= PROFIL ================= -->
    <section id="Profil"
    class="px-6 lg:px-10 max-w-7xl mx-auto
            flex flex-col lg:flex-row
            items-center lg:items-start
            my-14 gap-10 scroll-mt-24">

        <!-- TEXT -->
        <div class="w-full lg:w-1/2">
            <h2 class="text-2xl lg:text-3xl font-bold text-center mb-6">
                Profil Website
            </h2>

            <div class="bg-white p-6 rounded-xl shadow text-justify">
                <p>
                    SISMA adalah sistem informasi sekolah yang dirancang untuk memudahkan
                    manajemen administrasi sekolah, termasuk absensi, pengumpulan tugas,
                    dan jadwal pelajaran.
                </p>
            </div>
        </div>

        <!-- IMAGE -->
        <div class="w-full lg:w-1/2 relative flex justify-center">
            <img src="{{ asset('images/foto_siswi.png') }}"
                class="w-[220px] lg:w-[280px]
                        absolute right-0 lg:right-12 top-6 z-10">

            <img src="{{ asset('images/foto_siswa.png') }}"
                class="w-[120px] lg:w-[140px]
                        relative -top-6 lg:-top-10 z-20">
        </div>
    </section>

    <!-- ================= FITUR ================= -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                    <h3 class="text-xl font-semibold mb-3">Absensi</h3>
                    <p>
                        Fitur absensi online untuk memantau kehadiran siswa dengan mudah.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                    <h3 class="text-xl font-semibold mb-3">Pengumpulan Tugas</h3>
                    <p>
                        Fitur pengumpulan tugas digital agar proses belajar lebih rapi.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                    <h3 class="text-xl font-semibold mb-3">Jadwal Pelajaran</h3>
                    <p>
                        Jadwal pelajaran digital untuk siswa dan guru lebih teratur.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= KONTAK ================= -->
    <section id="Kontak"
    class="bg-blue-500 text-white py-14 scroll-mt-24">

        <div class="container mx-auto px-6 flex flex-col items-center space-y-6">

            <!-- logo -->
            <img src="{{ asset('images/logo_sekolah.png') }}" class="h-16">

            <!-- sosial -->
            <div class="flex space-x-6">
                <a href="https://instagram.com/akunmu" target="_blank">
                    <img src="{{ asset('images/Instagram.png') }}" class="h-8 w-8">
                </a>
                <a href="mailto:sisma@email.com">
                    <img src="{{ asset('images/Gmail Logo.png') }}" class="h-8 w-8">
                </a>
            </div>

            <!-- copyright -->
            <p class="text-sm text-blue-100 text-center">
                © 2026 SISMA. All rights reserved.
            </p>
        </div>
    </section>

</body>
</html>

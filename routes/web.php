<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Informasi Profil & Kontak
    $profil = [
        'nama'      => 'Safira Kusuma Garden',
        'tagline'   => 'Garden & Cafe',
        'whatsapp'  => '6285745098283',
        'telepon'   => '+62 857-4509-8283',
        'alamat'    => 'Kembar, Kedungkembar, Kec. Prambon, Kabupaten Sidoarjo, Jawa Timur',
        'jam_buka'  => "Senin, Selasa, Rabu, Jumat & Sabtu: 14.00 – 22.00 WIB\nMinggu: 09.00 – 22.00 WIB\nKamis: Libur",        
        'maps_url'  => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.036782168268!2d112.58756877533165!3d-7.461182892550142!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e780b006e46d39f%3A0x472702392b2997bf!2sSafira%20Kusuma%20Garden!5e0!3m2!1sid!2sid!4v1796396126189!5m2!1sid!2sid',
    ];

    // Daftar Menu (Tambah atau ubah menu langsung di sini)
    $menus = [
        // --- MAKANAN UTAMA ---
        [
            'nama'      => 'Nasi Liwet Daun Jeruk',
            'kategori'  => 'Makanan Utama',
            'harga'     => 'Rp 32.000',
            'deskripsi' => 'Nasi liwet gurih aroma daun jeruk, disajikan dengan ayam bakar madu, tahu tempe bacem, dan sambal terasi segar.',
            'gambar'    => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=600&q=80',
            'favorit'   => true,
        ],
        [
            'nama'      => 'Gurame Bakar Cobek',
            'kategori'  => 'Makanan Utama',
            'harga'     => 'Rp 65.000',
            'deskripsi' => 'Ikan gurame segar dipanggang dengan bumbu rempah pilihan, disiram sambal cobek khas kebun.',
            'gambar'    => 'https://images.unsplash.com/photo-1580476262798-bddd9f4b7369?auto=format&fit=crop&w=600&q=80',
            'favorit'   => true,
        ],
        [
            'nama'      => 'Ayam Kampung Goreng Lengkuas',
            'kategori'  => 'Makanan Utama',
            'harga'     => 'Rp 35.000',
            'deskripsi' => 'Ayam kampung ungkep bumbu kuning dengan taburan serundeng lengkuas renyah, lalapan kebun, dan sambal korek.',
            'gambar'    => 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?auto=format&fit=crop&w=600&q=80',
            'favorit'   => false,
        ],

        // --- MINUMAN SEGAR ---
        [
            'nama'      => 'Es Teh Serai Telang',
            'kategori'  => 'Minuman Segar',
            'harga'     => 'Rp 15.000',
            'deskripsi' => 'Seduhan bunga telang organik dari kebun sendiri dengan aroma serai dan perasan jeruk nipis.',
            'gambar'    => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=600&q=80',
            'favorit'   => true,
        ],
        [
            'nama'      => 'Kopi Susu Gula Aren',
            'kategori'  => 'Minuman Segar',
            'harga'     => 'Rp 18.000',
            'deskripsi' => 'Espresso arabika pilihan berpadu susu segar dan manis alami gula aren organik.',
            'gambar'    => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=600&q=80',
            'favorit'   => false,
        ],

        // --- CAMILAN ---
        [
            'nama'      => 'Pisang Goreng Kayu Manis',
            'kategori'  => 'Camilan',
            'harga'     => 'Rp 20.000',
            'deskripsi' => 'Pisang kepok matang digoreng renyah, ditaburi gula palem dan bubuk kayu manis harum.',
            'gambar'    => 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?auto=format&fit=crop&w=600&q=80',
            'favorit'   => false,
        ],
        [
            'nama'      => 'Tahu Walik Sambal Petis',
            'kategori'  => 'Camilan',
            'harga'     => 'Rp 18.000',
            'deskripsi' => 'Tahu renyah isi adonan ayam gurih, cocok dinikmati sore hari di area taman.',
            'gambar'    => 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=600&q=80',
            'favorit'   => false,
        ],
    ];

    // Otomatis ambil daftar kategori dari $menus di atas
    $kategoris = collect($menus)->pluck('kategori')->unique()->values();

    return view('welcome', compact('profil', 'menus', 'kategoris'));
})->name('home');

Route::fallback(function () {
    return redirect()->route('home');
});
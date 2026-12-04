@extends('layouts.garden')

@section('content')
    <section class="hero">
        <div class="hero-content">
            <div class="eyebrow">Welcome to our little garden</div>

            <h1>Temukan jeda indah di
                <em>Safira Kusuma Garden.</em>
            </h1>

            <p>
                Nikmati makanan dan minuman favorit dalam suasana
                hangat yang terinspirasi dari ketenangan taman.
            </p>

            <div class="hero-actions">
                <a href="{{ url('/menu') }}" class="btn">
                    Jelajahi Menu →
                </a>
                <a href="{{ url('/tentang-kami') }}" class="btn btn-outline">
                    Cerita Kami →
                </a>
            </div>
        </div>

        <div class="hero-image">
            <div>
                <h2>Slow down.</h2>
                <p>Sip something lovely.</p>
                <span>GOOD FOOD · GOOD MOOD</span>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="section-heading">
                <h2>Favorit dari taman kami</h2>
                <p>Temukan makanan dan minuman favoritmu.</p>
            </div>

            <div class="empty-state">
                Menu akan segera hadir. Silakan tambahkan produk
                melalui dashboard admin.
                <p>
                    <a href="{{ url('/menu') }}">Lihat semua menu →</a>
                </p>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">More than a cafe</span>
                <h2>Ruang nyaman untuk menikmati hal-hal sederhana.</h2>
                <p>
                    Kami percaya makanan enak terasa lebih istimewa
                    ketika dinikmati dengan suasana yang menenangkan.
                </p>
                <a href="{{ url('/tentang-kami') }}" class="btn">
                    Kenali Kami
                </a>
            </div>
        </div>
    </section>
@endsection
@extends('layouts.garden')
@section('title', 'Tentang Kami')
@section('content')
<section class="page-hero"><span class="eyebrow">OUR LITTLE STORY</span><h1>Tentang Safira Kusuma Garden</h1><p>Sebuah tempat untuk menikmati rasa, suasana, dan kebersamaan.</p></section>
<section class="section story-layout"><div class="story-art"><span>❧</span><p>grow gently,<br>live beautifully.</p></div><div><span class="eyebrow">A WARM PLACE TO PAUSE</span><h2>Terinspirasi dari ketenangan taman.</h2><p>Safira Kusuma Garden hadir sebagai konsep kafe yang mengutamakan suasana nyaman, pelayanan ramah, serta pilihan makanan dan minuman yang cocok untuk menemani aktivitas sehari-hari.</p><p>Kami ingin setiap kunjungan terasa seperti mengambil jeda kecil dari kesibukan—baik saat bertemu teman, mengerjakan sesuatu, atau sekadar menikmati minuman favorit.</p><a class="btn btn-primary" href="{{ route('menu.index') }}">Temukan menu kami</a></div></section>
@endsection

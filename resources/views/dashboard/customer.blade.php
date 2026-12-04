@extends('layouts.garden')
@section('title', 'Dashboard Pelanggan')
@section('content')
<section class="dashboard-head"><span class="eyebrow">YOUR LITTLE CORNER</span><h1>Halo, {{ auth()->user()->name }}!</h1><p>Senang melihatmu kembali di Safira Kusuma Garden.</p></section>
<section class="section customer-welcome"><div class="welcome-symbol">✿</div><div><span class="eyebrow">TAKE A LITTLE BREAK</span><h2>Waktunya menikmati hal sederhana.</h2><p>Jelajahi pilihan makanan dan minuman kami, lalu temukan favorit untuk menemani harimu.</p><a class="btn btn-primary" href="{{ route('menu.index') }}">Jelajahi menu</a></div></section>
@endsection

@extends('layouts.app')

@section('title', '404 - Page Not Found')

@section('content')
<div style="display:flex;align-items:center;justify-content:center;min-height:60vh;flex-direction:column;text-align:center">
    <div style="font-size:80px;font-family:'Playfair Display',serif;color:var(--accent)">404</div>
    <h2 style="margin:20px 0 10px">Halaman Tidak Ditemukan</h2>
    <p style="color:var(--text-soft);max-width:400px">Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.</p>
    <button class="btn btn-gold" onclick="window.history.back()" style="margin-top:20px">Kembali</button>
</div>
@endsection
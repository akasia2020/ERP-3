@extends('layouts.app')

@section('title', '403 - Access Denied')

@section('content')
<div style="display:flex;align-items:center;justify-content:center;min-height:60vh;flex-direction:column;text-align:center">
    <div style="font-size:80px;font-family:'Playfair Display',serif;color:#EF4444">403</div>
    <h2 style="margin:20px 0 10px">Akses Ditolak</h2>
    <p style="color:var(--text-soft);max-width:400px">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
    <button class="btn btn-gold" onclick="window.location.href='/'" style="margin-top:20px">Ke Dashboard</button>
</div>
@endsection
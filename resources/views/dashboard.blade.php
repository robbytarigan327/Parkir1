@extends('layouts.app')

@section('content')

<h1>Dashboard</h1>
<p>Selamat datang di sistem parkir</p>

<div class="grid">
    <div class="card">
        <h3>Total Kendaraan</h3>
        <h2>{{ $totalKendaraan ?? 0 }}</h2>
    </div>

    <div class="card">
        <h3>Sedang Parkir</h3>
        <h2>{{ $sedangParkir ?? 0 }}</h2>
    </div>

    <div class="card">
        <h3>Transaksi Hari Ini</h3>
        <h2>0</h2>
    </div>
</div>

<div class="card">
    <h3>Aktivitas Terbaru</h3>
    <p>Belum ada aktivitas...</p>
</div>

@endsection
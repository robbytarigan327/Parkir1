@extends('layouts.app')

@section('content')
<h2>Tambah Kendaraan</h2>

<form method="POST" action="/kendaraan/store">
@csrf
<input type="text" name="plat_nomor" placeholder="Plat" class="form-control mb-2">
<select name="jenis" class="form-control mb-2">
    <option value="motor">Motor</option>
    <option value="mobil">Mobil</option>
</select>
<input type="text" name="merk" placeholder="Merk" class="form-control mb-2">
<input type="text" name="warna" placeholder="Warna" class="form-control mb-2">

<button class="btn btn-primary">Simpan</button>
</form>
@endsection
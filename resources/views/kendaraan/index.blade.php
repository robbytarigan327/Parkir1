@extends('layouts.app')

@section('content')
<h2>Data Kendaraan</h2>

<a href="/kendaraan/create" class="btn btn-primary">Tambah</a>

<table class="table mt-3">
<tr>
    <th>Plat</th>
    <th>Jenis</th>
    <th>Aksi</th>
</tr>

@foreach($data as $k)
<tr>
    <td>{{ $k->plat_nomor }}</td>
    <td>{{ $k->jenis }}</td>
    <td>
        <a href="/masuk/{{ $k->id }}" class="btn btn-success">Masuk</a>
        <a href="/kendaraan/delete/{{ $k->id }}" class="btn btn-danger">Hapus</a>
    </td>
</tr>
@endforeach
</table>
@endsection
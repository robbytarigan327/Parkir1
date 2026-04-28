<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Transaksi;

class PembayaranController extends Controller
{
    public function bayar($id){
        $transaksi = Transaksi::find($id);

        $durasi = now()->diffInHours($transaksi->waktu_masuk);
        $total = $durasi * 2000;

        Pembayaran::create([
            'transaksi_id' => $id,
            'durasi' => $durasi,
            'total_bayar' => $total,
            'metode' => 'cash',
            'status' => 'lunas'
        ]);

        return redirect('/');
    }
}
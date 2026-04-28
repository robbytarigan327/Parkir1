<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Kendaraan;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(){
        $data = Transaksi::with('kendaraan')->get();
        return view('transaksi.index', compact('data'));
    }

    public function masuk($id){
        Transaksi::create([
            'kendaraan_id' => $id,
            'waktu_masuk' => now(),
            'status' => 'parkir'
        ]);

        return back();
    }

    public function keluar($id){
        $transaksi = Transaksi::find($id);
        $transaksi->update([
            'waktu_keluar' => now(),
            'status' => 'selesai'
        ]);

        return redirect('/pembayaran/'.$id);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index(){
        $data = Kendaraan::all();
        return view('kendaraan.index', compact('data'));
    }

    public function create(){
        return view('kendaraan.create');
    }

    public function store(Request $request){
        Kendaraan::create($request->all());
        return redirect('/kendaraan');
    }

    public function delete($id){
        Kendaraan::find($id)->delete();
        return back();
    }
}
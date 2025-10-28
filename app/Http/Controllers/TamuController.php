<?php

namespace App\Http\Controllers;
use App\Models\Tamu;
use Illuminate\Http\Request;

class TamuController extends Controller
{
    public function formTamu(){
        return view('formTamu');
    }

    public function simpanTamu(Request $request)
    {
        Tamu::create([
            'nama' => $request->nama,
            'nomor' => $request->nomor,
            'checkin' => $request->checkin,
            'checkout' => $request->checkout,
            'status' => $request->status,
        ]);

        return "Data Tamu berhasil disimpan!";
    }

    public function daftarTamu(){
        $data =Tamu::all();
        return view('tamu', ['tamu' =>$data]);
    }
}

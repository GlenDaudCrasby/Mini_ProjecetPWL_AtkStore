<?php

namespace App\Http\Controllers;
use App\DaftarAtk;
use Illuminate\Http\Request;

class VisitController extends Controller
{
    public function searchatk()
    {
        return view ('searchatk');
    }

    public function search(Request $request)
    {
        $keyword = $request->q;
        $atk = DaftarAtk::where('nama_barang','like','%'.$keyword.'%')->get();
        return view('actsearchatk',['atk' => $atk]);
    }
}

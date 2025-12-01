<?php

namespace App\Http\Controllers;

use App\Models\Barang;

class BarangController extends Controller
{
    public function index()
    {
        $data = barang::all();

        return view('extensi', [
            'data' => $data,
        ]);
    }
}

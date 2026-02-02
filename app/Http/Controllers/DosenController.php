<?php

namespace App\Http\Controllers;

class DosenController extends Controller
{
    public function index()
    {
        $dosen = [
            'nama' => 'Pak Husni',
            'nidn' => '99922567890',
            'matkul' => 'Teori Pemrograman Web 2'
        ];

        return view('dosen', compact('dosen'));
    }
}

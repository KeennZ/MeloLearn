<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategoriController
{
    public function index()
    {
        return view('user.kategori.index');  // Sesuaikan nama view jika diperlukan
    }
}

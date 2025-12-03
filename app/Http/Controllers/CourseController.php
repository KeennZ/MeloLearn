<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseController
{
    public function index()
    {
        return view('courses.index'); // nanti kita buat view-nya, sementara boleh kosong dulu
    }
}

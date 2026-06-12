<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'hakAkses' => session('hakAkses'),
            'nama' => session('nama')
        ];
        
        return view('dashboard', $data);
    }
}
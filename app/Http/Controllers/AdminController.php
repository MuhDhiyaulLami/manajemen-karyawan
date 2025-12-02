<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        
        $karyawan = User::all();
        
        
        return view('admin.dashboard',[
            'karyawan' => $karyawan,
        ]);
    }
}   
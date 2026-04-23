<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// TAMBAHKAN BARIS DI BAWAH INI
use App\Models\Parkir; 

class ParkirController extends Controller
{
    public function index()
    {
        // Sekarang Laravel tahu kalau 'Parkir' itu merujuk ke App\Models\Parkir
        $parkir = Parkir::orderBy('created_at', 'desc')->get();
        
        return view('parkir', compact('parkir'));
    }
}
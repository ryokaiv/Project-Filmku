<?php

namespace App\Http\Controllers;

use App\Services\MovieApiService;

class MovieController extends Controller
{
    // Menggunakan Dependency Injection
    public function index(MovieApiService $movieApi) 
    {
        $popularMovies = $movieApi->getPopularMovies();

        // Dump & Die (dd) untuk menghentikan proses dan melihat hasil JSON mentah di browser
        dd($popularMovies);

        // Nanti, saat desain UI Anda sudah siap, kodenya diganti menjadi:
        // return view('movies.index', compact('popularMovies'));
    }
}
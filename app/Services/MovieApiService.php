<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class MovieApiService
{
    protected string $baseUrl;
    protected string $token;

    public function __construct()
    {
        $this->baseUrl = config('services.movie_api.base_url');
        $this->token = config('services.movie_api.token');
    }

    public function getPopularMovies()
    {
        // Praktik terbaik: Gunakan Bearer Token untuk otentikasi
        $response = Http::withToken($this->token)
                        ->acceptJson()
                        ->get("{$this->baseUrl}/movie/popular");

        if ($response->successful()) {
            // Mengambil array "results" dari respon JSON
            return $response->json()['results']; 
        }

        // Penanganan error sederhana jika API sedang down
        return []; 
    }
}
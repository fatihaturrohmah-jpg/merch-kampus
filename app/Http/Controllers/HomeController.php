<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Http;
use Throwable;

class HomeController extends Controller
{
    public function index()
    {
        $suhu = null;

        try {
            $response = Http::withoutVerifying()
                ->timeout(10)
                ->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => -6.2,
                    'longitude' => 106.8,
                    'current_weather' => true,
                ]);

            if ($response->successful()) {
                $suhu = $response->json('current_weather.temperature');
            }
        } catch (Throwable $e) {
            // Jika DNS/API lambat atau gagal, biarkan null agar web tidak crash
            $suhu = null;
        }

        $products = Product::latest()->take(8)->get();
        $totalProducts = Product::count();
        $totalCategories = Product::distinct('category')->count('category');
        $featured = Product::where('stock', '>', 0)->take(4)->get();
        $featuredProducts = $featured;

        return view('home', compact(
            'products',
            'suhu',
            'totalProducts',
            'totalCategories',
            'featured',
            'featuredProducts'
        ));
    }
}
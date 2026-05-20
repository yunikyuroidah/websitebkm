<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Dokumentasi;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $pakets = Paket::active()->latest()->take(6)->get();
        $dokumentasis = Dokumentasi::latest()->take(6)->get();
        $testimonials = Testimonial::latest()->take(4)->get();

        return view('public.home', compact('pakets', 'dokumentasis', 'testimonials'));
    }
}

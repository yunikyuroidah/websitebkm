<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;

class TestimoniController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->paginate(12);
        return view('public.testimoni', compact('testimonials'));
    }
}

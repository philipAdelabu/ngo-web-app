<?php
namespace App\Http\Controllers;
use App\Models\{Program, Testimonial, Partner, ImpactStat, Post};

class HomeController extends Controller {
    public function index() {
        return view('pages.home', [
            'programs'     => Program::where('is_active', true)->orderBy('order')->take(3)->get(),
            'testimonials' => Testimonial::where('is_published', true)->latest()->take(6)->get(),
            'partners'     => Partner::orderBy('order')->get(),
            'stats'        => ImpactStat::orderBy('order')->get(),
            'posts'        => Post::where('is_published', true)->latest('published_at')->take(3)->get(),
        ]);
    }
}

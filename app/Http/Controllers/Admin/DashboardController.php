<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Program, Mentor, Testimonial, Partner, ContactMessage, Post};

class DashboardController extends Controller {
    public function index() {
        return view('admin.dashboard', [
            'programs' => Program::count(),
            'mentors' => Mentor::count(),
            'testimonials' => Testimonial::count(),
            'partners' => Partner::count(),
            'messages' => ContactMessage::where('is_read', false)->count(),
            'posts' => Post::count(),
            'recentMessages' => ContactMessage::latest()->take(5)->get(),
        ]);
    }
}
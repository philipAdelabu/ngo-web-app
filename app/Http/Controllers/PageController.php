<?php
namespace App\Http\Controllers;
use App\Models\{Program, Mentor, Testimonial, Partner, ImpactStat, TeamMember, Post};

class PageController extends Controller {
    public function about() {
        return view('pages.about', [
            'team' => TeamMember::orderBy('order')->get(),
            'stats' => ImpactStat::orderBy('order')->get(),
        ]);
    }
    public function programs() {
        return view('pages.programs', ['programs' => Program::where('is_active', true)->orderBy('order')->get()]);
    }
    public function programShow(Program $program) {
        return view('pages.program-show', compact('program'));
    }
    public function mentors() {
        return view('pages.mentors', ['mentors' => Mentor::where('is_featured', true)->get()]);
    }
    public function impact() {
        return view('pages.impact', [
            'stats' => ImpactStat::orderBy('order')->get(),
            'testimonials' => Testimonial::where('is_published', true)->get(),
        ]);
    }
    public function partners() {
        return view('pages.partners', [
            'youthPartners'     => Partner::where('type','youth')->orderBy('order')->get(),
            'corporatePartners' => Partner::where('type','corporate')->orderBy('order')->get(),
        ]);
    }
    public function blog() {
        return view('pages.blog', ['posts' => Post::where('is_published', true)->latest('published_at')->paginate(9)]);
    }
    public function blogShow(Post $post) {
        return view('pages.blog-show', compact('post'));
    }
}
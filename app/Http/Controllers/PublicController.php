<?php
namespace App\Http\Controllers;

use App\Models\{Page, Event, Post, Faq};
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'programs'     => \App\Models\Program::where('is_active', true)->take(3)->get(),
            'testimonials' => \App\Models\Testimonial::where('is_published', true)->latest()->take(6)->get(),
            'partners'     => \App\Models\Partner::all(),
            'stats'        => \App\Models\ImpactStat::orderBy('order')->get(),
        ]);
    }

    public function page($slug)
    {
        $page = Page::where('slug', $slug)->where('is_published', true)->firstOrFail();
        
        $data = ['page' => $page];

        // Load additional data based on template
        if ($page->template === 'mission') $data['values'] = \App\Models\Value::orderBy('order')->get();
        if ($page->template === 'impact') {
            $data['stats'] = \App\Models\ImpactStat::orderBy('order')->get();
            $data['testimonials'] = \App\Models\Testimonial::where('is_published', true)->get();
        }
        if ($page->template === 'events') $data['events'] = Event::where('is_published', true)->latest('starts_at')->paginate(6);
        if ($page->template === 'leadership') $data['team'] = \App\Models\TeamMember::orderBy('order')->get();

        return view('pages.dynamic', $data);
    }

    public function faqs()
    {
        return view('pages.faqs', [
            'page' => Page::where('slug', 'faqs')->firstOrFail(),
            'faqs' => Faq::where('is_published', true)->orderBy('order')->get()->groupBy('category')
        ]);
    }

    public function contactPage()
        {
            return view('pages.contact');
        }

        public function donatePage()
        {
            $page = \App\Models\Page::where('slug', 'donate')->firstOrFail();
            return view('pages.donate', compact('page'));
        }

        public function donateThankYou($reference)
        {
            $donation = \App\Models\Donation::where('reference', $reference)->firstOrFail();
            return view('pages.donate-thankyou', compact('donation'));
        }


}
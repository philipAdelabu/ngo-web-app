<?php
namespace App\Http\Controllers;

use App\Models\{Application, ContactMessage, Donation};
use Illuminate\Http\Request;

class FormController extends Controller
{
    // --- APPLICATIONS ---
    public function showApplicationForm($slug)
    {
        $page = \App\Models\Page::where('slug', $slug)->firstOrFail();
        $type = match($slug) {
            'apply-mentorship' => 'mentee',
            'become-mentor' => 'mentor',
            'corporate-partnership' => 'corporate_partner',
            'youth-partnership' => 'youth_partner',
            'join-commitment' => 'commitment',
        };
        return view('pages.application-form', compact('page', 'type'));
    }

    public function submitApplication(Request $request, $slug)
    {
        $type = match($slug) { /* same as above */ };
        
        $data = $request->validate([
            'first_name' => 'required|string',
            'last_name'  => 'required|string',
            'email'      => 'required|email',
            'motivation' => 'required|string|min:20',
            'resume'     => 'nullable|file|mimes:pdf,doc,docx|max:5120'
        ]);

        if ($request->hasFile('resume')) {
            $data['resume_path'] = $request->file('resume')->store('resumes', 'public');
        }

        Application::create($data + ['type' => $type]);

        return back()->with('success', 'Application received! We will contact you soon.');
    }

    // --- CONTACT ---
    public function submitContact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'message' => 'required|string|min:10',
        ]);

        ContactMessage::create($data);
        return back()->with('success', 'Thank you! We\'ll be in touch.');
    }

    // --- DONATIONS ---
    public function submitDonation(Request $request)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
            'currency' => 'required',
            'frequency' => 'required',
        ]);

        $donation = Donation::create($data + [
            'reference' => 'DON-' . strtoupper(uniqid()),
            'status' => 'pending'
        ]);

        return redirect()->route('donate.thank-you', $donation->reference);
    }
}
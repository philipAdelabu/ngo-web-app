<?php
namespace App\Http\Controllers;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller {
    public function index() { return view('pages.contact'); }

    public function store(Request $request) {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:10',
        ]);
        ContactMessage::create($data);
        return back()->with('success', 'Thank you! We\'ll be in touch shortly.');
    }

    public function show(ContactMessage $message) {
    $message->update(['is_read' => true]);
    return view('admin.messages.show', compact('message'));
   }
   
}
<?php
namespace App\Http\Controllers;

use App\Models\{Page, PageSection, ContactMessage, Application, User};
use Illuminate\Http\Request;

class AdminSystemController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'stats' => [
                'Programs' => \App\Models\Program::count(),
                'Applications' => Application::count(),
                'Messages' => ContactMessage::where('is_read', false)->count(),
            ],
            'recentApps' => Application::latest()->take(5)->get(),
        ]);
    }

    // --- PAGES BUILDER ---
    public function pages()
    {
        return view('admin.pages.index', ['pages' => Page::all()]);
    }

    public function editPage(Page $page)
    {
        return view('admin.pages.edit', [
            'page' => $page,
            'sections' => $page->sections
        ]);
    }

    public function updatePage(Request $request, Page $page)
    {
        $page->update($request->except('_token', '_method'));
        return back()->with('success', 'Page updated.');
    }

    public function storePageSection(Request $request, Page $page)
    {
        $page->sections()->create($request->all());
        return back()->with('success', 'Section added.');
    }

    public function destroyPageSection(Page $page, PageSection $section)
    {
        $section->delete();
        return back()->with('success', 'Section removed.');
    }

    // --- MESSAGES & APPLICATIONS ---
    public function messages()
    {
        return view('admin.messages.index', ['messages' => ContactMessage::latest()->paginate(20)]);
    }

    public function applications(Request $request)
    {
        $query = Application::query();
        if ($request->filled('status')) $query->where('status', $request->status);
        return view('admin.applications.index', ['applications' => $query->latest()->paginate(20)]);
    }

    public function updateApplicationStatus(Request $request, Application $application)
    {
        $application->update(['status' => $request->status, 'is_reviewed' => true]);
        return back()->with('success', 'Application status updated.');
    }
}
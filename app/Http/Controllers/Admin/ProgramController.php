<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;

class ProgramController extends Controller {
    public function index() {
        return view('admin.programs.index', ['programs' => Program::orderBy('order')->paginate(15)]);
    }
    public function create() { return view('admin.programs.form', ['program' => new Program()]); }

    public function store(Request $request) {
        $data = $this->validateData($request);
        if ($request->hasFile('image')) $data['image'] = $this->uploadImage($request->file('image'));
        $data['slug'] = Str::slug($data['title']);
        Program::create($data);
        return redirect()->route('admin.programs.index')->with('success', 'Program created.');
    }

    public function edit(Program $program) { return view('admin.programs.form', compact('program')); }

    public function update(Request $request, Program $program) {
        $data = $this->validateData($request);
        if ($request->hasFile('image')) {
            if ($program->image) Storage::disk('public')->delete($program->image);
            $data['image'] = $this->uploadImage($request->file('image'));
        }
        $data['slug'] = Str::slug($data['title']);
        $program->update($data);
        return redirect()->route('admin.programs.index')->with('success', 'Program updated.');
    }

    public function destroy(Program $program) {
        if ($program->image) Storage::disk('public')->delete($program->image);
        $program->delete();
        return back()->with('success', 'Program deleted.');
    }

    protected function validateData(Request $r): array {
        return $r->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'excerpt' => 'nullable|string|max:500',
            'description' => 'required|string',
            'is_active' => 'nullable|boolean',
            'order' => 'nullable|integer',
        ]) + ['is_active' => $r->boolean('is_active'), 'order' => $r->input('order', 0)];
    }

    protected function uploadImage($file): string {
        $name = uniqid().'.'.$file->getClientOriginalExtension();
        $img = Image::make($file)->resize(1600, null, fn($c) => $c->aspectRatio()->upsize());
        $img->save(storage_path('app/public/programs/'.$name));
        return 'programs/'.$name;
    }
}